<?php

namespace App\Http\Controllers;

use App\Jobs\JobSendPhonebillEmail;
use App\Mail\PhonebillMailTemplate;
use App\Models\Department;
use App\Models\InvoiceRecipient;
use App\Models\PhonebillLog;
use App\Models\StaffPin;
use App\Models\User;
use App\Models\UserRoleMap;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Role;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    private $sharedPhonebillApi;
    public function __construct(SharedPhonebillApi $sharedPhonebillApi){
        $this->sharedPhonebillApi =$sharedPhonebillApi;
    }

    public function index()
    {
        return view('users');
    }

    public function list_users_api()
    {    return  Datatables::of(User::where('is_active',true)->with('department')->orderBy('name','DESC')->get())
        ->addColumn('action', function ($user) {
            return '<a href="users/'.$user->id.'" class="btn btn-xs btn-primary"><i class="glyphicon glyphicon-user"></i> Profile</a>';
        })
        ->make(true);
    }

    public function create()
    {
        $allstaff = $this->sharedPhonebillApi->get_all_staff_from_ws();
        $departments = Department::where('department_id','<>',1)->get();
        return view('users-create',compact('allstaff','departments'));
    }

    public function store(Request $request)
    {
        if($request->has('ADD_USER_METHOD')){
            $ADD_USER_METHOD =  $request->get('ADD_USER_METHOD');
            switch ($ADD_USER_METHOD) {
                case 'WS':
                    if(!$request->has('staff')){
                        return back()->withErrors(["No user was selected"]);
                    }
                    $staff = json_decode($request->get('staff'));
                    if(!$staff->email){
                        return back()->withErrors(["Selected user has no email address"]);
                    }
                    if(!$staff->username){
                        return back()->withErrors(["Selected user has no username"]);
                    }

                    $department_id = $this->sharedPhonebillApi->getDepartmentIDByShortName(trim($staff->department_short_name));
                    $password = Hash::make($staff->email);
                    DB::beginTransaction();
                    try {
                        // Create User
                        $user = User::create([
                            'name'=>$staff->name,
                            'email'=>$staff->email,
                            'username'=>$staff->username,
                            'password'=>$password,
                            'staff_number'=>$staff->staff_number,
                            'fname'=>$staff->fname,
                            'other_names'=>$staff->other_names,
                            'surname'=>$staff->surname,
                            'department_key'=>$department_id
                        ]);

                        $this->sharedPhonebillApi->makePasswordFromId($user->id);
                        // Assign default Role: 4=User
                        $user->roles()->attach(3);

                        // Assign PIN
                        $pin = $this->sharedPhonebillApi->assign_pin_to_user($user);

                        // Send email
                        $this->sharedPhonebillApi->send_user_pin_email($user, $pin);
                        Session::flash('ok_message', $staff->fname . ' has been added and notified successfully');
                        DB::commit();
                        return redirect('users/' . $user->id);
                    } catch (Exception $e) {
                        DB::rollBack();
                        // Log the detailed error for debugging purposes
                        Log::error("Failed to add user {$staff->name}: " . $e->getMessage());
                        // Display a user-friendly error message
                        return back()->withErrors(["Failed to add user {$staff->name}. The user might already exist in the system."]);
                    }
                    break;

                case 'MN':
                    $validator = Validator::make($request->all(), [
                        'fname' => 'required',
                        'sname' => 'required',
                        'username' => 'required',
                        'email' => 'email|required',
                        'dept' => 'required'
                    ]);
                    if ($validator->fails()) {
                        return back()->withErrors($validator)->withInput();
                    }

                    $email = trim($request->get('email'));
                    $name = $request->get('fname') . " " . $request->get('sname');
                    $password = Hash::make($email);
                    $pin_uid = $this->sharedPhonebillApi->generatePIN();
                    DB::beginTransaction();
                    try {
                        $user = User::create([
                            'name' => $name,
                            'email' => $email,
                            'username' => trim($request->get('username')),
                            'password' => $password,
                            'staff_number' => trim("MN" . $pin_uid),
                            'fname' => $request->get('fname'),
                            'other_names' => $request->get('mname'),
                            'surname' => $request->get('sname'),
                            'department_key' => $request->get('dept')
                        ]);
                        $this->sharedPhonebillApi->makePasswordFromId($user->id);
                        // Assign default Role: 4=User
                        $user->roles()->attach(3);

                        // Assign PIN
                        $pin = $this->sharedPhonebillApi->assign_pin_to_user($user);

                        // Send email
                        $this->sharedPhonebillApi->send_user_pin_email($user, $pin);
                        Session::flash('ok_message', $user->fname . ' has been added and notified successfully');
                        DB::commit();
                        return redirect('users/' . $user->id);
                    } catch (Exception $e) {
                        DB::rollBack();
                        // Log the detailed error
                        Log::error("Failed to add user {$name}: " . $e->getMessage());
                        // User-friendly error message
                        return back()->withErrors(["Failed to add user {$name}. The user might already exist in the system."]);
                    }
                    break;
            }
        }
    }


    public function show($id)
    {
        if(!$user = User::find($id)){
            return back();
        }
        $pin = $user->staffpin->where('staff_pin_active',true)->first();
        if(!$pin){
            $staff_pin = "NO PIN SET";
        }else{
            $staff_pin = $pin->staff_pin;
        }
        return view('users-profile',compact('user','staff_pin'));
    }

    public function edit($id)
    {
        if(!$user = User::find($id)){
            return back();
        }

        $user_role = UserRoleMap::where('user_id',$id)->first();
        $roles = Role::all();
        $departments = Department::where('department_id','<>',1)->orderBy('department_name')->select('department_id','department_name')->get();
        return view('users-update',compact('user','departments','roles','user_role'));

    }

    public function update(Request $request, $id)
    {

        if($request->has('PIN_OPERATION')){
            $user = User::find($id);
            if($user == null){
                return back();
            }

            if (!filter_var($user->email, FILTER_VALIDATE_EMAIL)) {
                return back()->withErrors(["The Email address {$user->email} is invalid"]);
            }

            $active_pin = StaffPin::where('staff_key',$id)->where('staff_pin_active',true)->first();
            if($active_pin == null){
                return back()->withErrors(["{$user->name} has no active PIN"]);
            }
            $staff_pin = $active_pin->staff_pin;
            $pin_operation = $request->get('PIN_OPERATION');
            switch ($pin_operation) {
                case 'RESEND':
                    Session::flash('ok_message','The PIN has been submitted for resend');

                    $email_recipient = $user->email;
                    $email_subject = "Telephone PIN";
                    $red_email_title = "Telephone PIN";
                    $feedback_email = env('SUPPORT_EMAIL','support@strathmore.edu');
                    $email_signature = "Best Regards,<br>ICT Services Support";
                    $IP_TELEPHONE_GUIDE_URL = env('IP_TELEPHONE_GUIDE_URL','https://sagana.strathmore.edu/intranet/index.php?page=ip-telephony-guide');
                    $PHONEBILL_URL = env('PHONEBILL_URL','https://chaka.strathmore.edu/phonebill/');
                    $this->sharedPhonebillApi->resendPin($user->fname,$staff_pin,$feedback_email,$email_signature,$IP_TELEPHONE_GUIDE_URL,$PHONEBILL_URL,
                        $red_email_title,$email_subject,$email_recipient,[]);
                    return redirect("users/{$user->id}");
                    break;

                case 'DISABLE_ACCOUNT':
                    DB::beginTransaction();
                    try {
                        //Disable PIN
                        StaffPin::where('staff_key',$id)->update(['staff_pin_active'=>false]);
                        $pins = StaffPin::where('staff_key',$id)->pluck('staff_pin')->toArray();

                        //Delete from Recipients
                        InvoiceRecipient::where('user_id',$id)->delete();

                        //Try to delete from extension

                        $user->is_active=false;
                        $user->save();
                        Session::flash('ok_message','The Account for <strong>'.$user->name.'</strong> has been disbled successfully. Ensure the following pins are deleted from asterisk.:<strong>'.implode(",",$pins).'</strong>');
                        DB::commit();
                        return redirect("users/{$user->id}");
                    } catch (Exception $e) {
                        DB::rollBack();
                        return back()->withErrors(["An error occured when Disabling Account"]);
                    }
                    break;

                case 'RESET':
                    DB::beginTransaction();
                    try {
                        StaffPin::where('staff_key',$id)->update(['staff_pin_active'=>false]);
                        $staff_pin = $this->sharedPhonebillApi->generatePIN();
                        StaffPin::create(['staff_key'=>$id,'staff_pin'=>$staff_pin]);
                        Session::flash('ok_message','The PIN has been reset and submitted for resend');
                        DB::commit();
                        $email_recipient = $user->email;
                        $email_subject = "Telephone PIN";
                        $red_email_title = "Telephone PIN";
                        $feedback_email = env('SUPPORT_EMAIL','support@strathmore.edu');
                        $email_signature = "Best Regards,<br>ICT Services Support";
                        $IP_TELEPHONE_GUIDE_URL = env('IP_TELEPHONE_GUIDE_URL','https://sagana.strathmore.edu/intranet/index.php?page=ip-telephony-guide');
                        $PHONEBILL_URL = env('PHONEBILL_URL','https://chaka.strathmore.edu/phonebill/');
                        $message =  $this->sharedPhonebillApi->buildResendPinEmail($user->fname,$staff_pin,$feedback_email,$email_signature,$IP_TELEPHONE_GUIDE_URL,$PHONEBILL_URL);
                        dispatch(new JobSendPhonebillEmail(new PhonebillMailTemplate($message,$red_email_title,$email_subject,$email_recipient,[])));

                        return redirect("users/{$user->id}");
                    } catch (Exception $e) {
                        DB::rollBack();
                        return back()->withErrors(["An error occured when resetting PIN"]);
                    }
                    break;
            }


        }else{
            $validator = Validator::make($request->all(), [
                'fname' => 'required',
                'sname' => 'required',
                'staff_number'=>'required',
                'username'=>'required',
                'email'=>'email|required',
                'role'=>'required',
                'dept'=>'required'
            ]);
            if ($validator->fails()) {
                return  back()
                    ->withErrors($validator)
                    ->withInput();
            }
            $email = $request->get('email');
            $name = $request->get('fname')." ".$request->get('sname');
            $password = Hash::make($email);
            $department_key = intval($request->get('dept'));
            try {
                User::where('id',$id)->update([
                    'name'=>$name,
                    'email'=>$email,
                    'username'=>$request->get('username'),
                    'password'=>$password,
                    'staff_number'=>$request->get('staff_number'),
                    'fname'=>$request->get('fname'),
                    'other_names'=>$request->get('mname'),
                    'surname'=>$request->get('sname'),
                    'department_key'=>$department_key,
                ]);


                //Change Phonebillogs user department to the newly set department
                PhonebillLog::where('phonebill_log_user',$id)->update(['phonebill_log_departmet'=>$department_key]);

                $user = User::find($id);
                $user->detachRoles($user->roles);
                $role = intval($request->get('role'));
                $user->roles()->attach($role);
                Session::flash('ok_message','User details updated successfully');
            } catch (Exception) {

            }

        }


        return back();
    }
}
