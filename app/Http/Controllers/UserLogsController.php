<?php

namespace App\Http\Controllers;

use App\Models\PhonebillLog;
use App\Models\StaffPin;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;


class UserLogsController extends Controller
{
    private $sharedPhonebillApi;

    public function __construct(SharedPhonebillApi $sharedPhonebillApi)
    {
        $this->sharedPhonebillApi = $sharedPhonebillApi;
    }

    public function index(Request $request)
    {
        $user = Auth::user();

        // Determine the current path from the request
        $path = $request->route()->getName();

        switch ($path) {
            case 'logs':
                // Fetch the active pin for the user
                $pin = $user->staffpin->where('staff_pin_active', true)->first();
                $staff_pin = $pin ? $pin->staff_pin : "NO PIN SET";
                return view('users-profile', compact('user', 'staff_pin'));

            case 'dlogs':
                // Fetch the user's department
                $department = $user->department;
                return view('department-profile', compact('department'));

            default:
                // Handle undefined paths
                abort(404);
        }
    }

    public function show($id)
    {
        // Fetch the user and their active pin
        $user = User::findOrFail($id);
        $pin = $user->staffpin->where('staff_pin_active', true)->first();
        $staff_pin = $pin ? $pin->staff_pin : "NO PIN SET";

        return view('users-profile', compact('user', 'staff_pin'));
    }

    public function update(Request $request, $id)
    {
        // Handle PIN operations
        if ($request->has('PIN_OPERATION')) {
            $user = User::find($id);

            if ($user == null) {
                return back();
            }

            // Validate the user's email
            if (!filter_var($user->email, FILTER_VALIDATE_EMAIL)) {
                return back()->withErrors(["The Email address $user->email is invalid"]);
            }

            // Fetch the active pin for the user
            $active_pin = StaffPin::where('staff_key', $id)->where('staff_pin_active', true)->first();
            if ($active_pin == null) {
                return back()->withErrors(["$user->name has no active PIN"]);
            }

            $staff_pin = $active_pin->staff_pin;
            $pin_operation = $request->get('PIN_OPERATION');

            if ($pin_operation === 'RESEND') {
                // Flash message and resend PIN email
                Session::flash('ok_message', 'The PIN has been submitted for resend');
                $this->resendPinEmail($user, $staff_pin);
            }
        }

        return redirect()->back();
    }

    private function resendPinEmail($user, $staff_pin)
    {
        // Prepare email parameters
        $email_recipient = $user->email;
        $email_subject = "Telephone PIN";
        $red_email_title = "Telephone PIN";
        $feedback_email = env('SUPPORT_EMAIL', 'support@strathmore.edu');
        $email_signature = "Best Regards,<br>ICT Services Support";
        $IP_TELEPHONE_GUIDE_URL = env('IP_TELEPHONE_GUIDE_URL', 'https://sagana.strathmore.edu/intranet/index.php?page=ip-telephony-guide');
        $PHONEBILL_URL = env('PHONEBILL_URL', 'https://chaka.strathmore.edu/phonebill/');

        // Call the shared API to resend the PIN
        $this->sharedPhonebillApi->resendPin(
            $user->fname,
            $staff_pin,
            $feedback_email,
            $email_signature,
            $IP_TELEPHONE_GUIDE_URL,
            $PHONEBILL_URL,
            $red_email_title,
            $email_subject,
            $email_recipient,
            []
        );
    }
}
