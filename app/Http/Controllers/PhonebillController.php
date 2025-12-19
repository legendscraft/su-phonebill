<?php

namespace App\Http\Controllers;
use App\Models\StaffPin;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Subfission\Cas\Facades\Cas;

class PhonebillController extends Controller
{

    private $sharedPhonebillApi;
    public function __construct(SharedPhonebillApi $sharedPhonebillApi){
        $this->sharedPhonebillApi =$sharedPhonebillApi;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Foundation\Application
     */

    public function index()
    {
        if(!file_exists(storage_path("kuali"))){
            Storage::makeDirectory(storage_path("kuali"));
        }

        $username = strtolower(Cas::user());
        $user = User::getUserByUsername($username);
        if($user){
            $userId = intval($user->id);
            $this->sharedPhonebillApi->makePasswordFromId($userId);
            $this->sharedPhonebillApi->generateApiToken($userId);
            if(Auth::attempt(['email' => $user->email, 'password'=>$userId],false)) {

                if(Auth::user()->hasRole('ADMIN')){
                    $top_ten_depts = $this->sharedPhonebillApi->get_top_ten_departments();
                    $top_ten_users = $this->sharedPhonebillApi->get_top_ten_users("ALL");
                    $provider_shares = $this->sharedPhonebillApi->get_annual_provider_share();
                    $provider_trends = $this->sharedPhonebillApi->get_monthly_provider_trend();
                    return view('home',compact('top_ten_depts','top_ten_users','provider_shares','provider_trends'));
                }
                if(Auth::user()->hasRole('USER')){
                    $user_trends = $this->sharedPhonebillApi->get_monthly_user_trend(Auth::user()->id);
                    return view('home',compact('user_trends'));
                }

                if(Auth::user()->hasRole('MANAGER')){
                    $top_ten_depts = $this->sharedPhonebillApi->get_top_ten_departments();
                    $user_trends = $this->sharedPhonebillApi->get_monthly_user_trend(Auth::user()->id);
                    $top_ten_users = $this->sharedPhonebillApi->get_top_ten_users(Auth::user()->department_key);
                    $department_trends = $this->sharedPhonebillApi->get_monthly_department_trend(Auth::user()->department_key);
                    $departmentRank = $this->sharedPhonebillApi->get_department_rank(Auth::user()->department_key);
                    return view('home',compact('user_trends','top_ten_users','top_ten_depts','department_trends','departmentRank'));
                }


                return abort(404);
            }else{
                Log::info($username ." failed to authenticate");
                Session::flush();
                Auth::logout();
                Cas::logout();
            }
        }else{
            Log::info($username ." failed to authenticate");
            Session::flush();
            Auth::logout();
            Cas::logout();
        }


    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function logout()
    {
        Session::flush();
        Auth::logout();
        Cas::logout();
    }

    public function disablePinlessAccounts()
    {
        $users = User::pluck('id')->toArray();
        foreach($users as $userid){
            $pins = StaffPin::where('staff_key',$userid)->pluck('staff_pin_active')->toArray();
            $spins = implode(" ", $pins);
            if(strpos($spins, "1") === false ){
                User::where('id',$userid)->update(['is_active'=>false]);
            }
        }
    }

}
