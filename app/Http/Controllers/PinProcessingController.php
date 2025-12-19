<?php

namespace App\Http\Controllers;

use App\Jobs\JobSendPhonebillEmail;
use App\Mail\PhonebillMailTemplate;
use App\Models\StaffPin;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class PinProcessingController extends Controller
{
    public function update(Request $request, $id)
    {
        if(!$request->has('PIN_OPERATION')){
            return back()->withErrors(["The PIN operation was not set. Try again"]);
        }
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
                $message =  self::buildResendPinEmail($user->fname,$staff_pin,$feedback_email,$email_signature,$IP_TELEPHONE_GUIDE_URL,$PHONEBILL_URL);
                dispatch(new JobSendPhonebillEmail(new PhonebillMailTemplate($message,$red_email_title,$email_subject,$email_recipient,[])));

                return redirect("users/{$user->id}");
                break;

            case 'DISABLE_ACCOUNT':
                DB::beginTransaction();
                try {
                    StaffPin::where('staff_key',$id)->update(['staff_pin_active'=>false]);
                    $pins = StaffPin::where('staff_key',$id)->pluck('staff_pin')->toArray();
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
                    $staff_pin = self::generatePIN();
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
                    $message =  self::buildResendPinEmail($user->fname,$staff_pin,$feedback_email,$email_signature,$IP_TELEPHONE_GUIDE_URL,$PHONEBILL_URL);
                    JobSendPhonebillEmail::dispatch(new PhonebillMailTemplate($message,$red_email_title,$email_subject,$email_recipient,[]));

                    return redirect("users/{$user->id}");
                } catch (Exception $e) {
                    DB::rollBack();
                    return back()->withErrors(["An error occured when resetting PIN"]);
                }
                break;
        }
    }

    public static function buildResendPinEmail($fname,$staff_pin,$feedback_email,$email_signature,$IP_TELEPHONE_GUIDE_URL,$PHONEBILL_URL)
    {
        $message = "Dear ".$fname.",<br>";
        $message .= "<p>Your telephone PIN is <strong>".$staff_pin."</strong></p>";
        $message .= "<p>Visit the <a href='$IP_TELEPHONE_GUIDE_URL' target='_blank'>IP Telephone Guide</a> to learn how to use the university IP phones.</p>";
        $message .= "<p>Visit the <a href='$PHONEBILL_URL' target='_blank'> Phonebill System</a> to check your telephone usage bill.</p>";
        $message .= "<p>For help, do contact us at <strong>".$feedback_email."</strong></p>";

        $message .= "<p>".$email_signature."</p>";

        return $message;

    }

    function generatePIN() {
        $min = 20000;
        $max = 99999;
        $generatedpin = rand($min, $max);
        $pincount = StaffPin::where('staff_pin',$generatedpin)->count();
        if ($pincount === 0) {
            return $generatedpin;
        } else {
            self::generatePIN();
        }
    }
}
