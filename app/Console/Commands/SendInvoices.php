<?php

namespace App\Console\Commands;

use App\Http\Controllers\SharedPhonebillApi;
use App\Jobs\JobSendPhonebillEmail;
use App\Mail\PhonebillMailTemplate;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SendInvoices extends Command
{

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'invoices:send';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send bills with monthly phone expenditures. For managers, separately Attach department invoice';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {

        Log::info("======================================================");
        $period_start = Carbon::now()->startOfMonth();
        $period_end = Carbon::now()->endOfMonth();
        $departments_missing_account_managers = array();

        $send_invoice_for_past_month = env('SEND_INVOICE_PAST_MONTH',false);
        if($send_invoice_for_past_month){
          $a_date_in_previous_month = env('SEND_INVOICE_ANY_DATE_IN_PAST_MONTH',$period_start);
          $period_start = Carbon::parse($a_date_in_previous_month)->startOfMonth();
          $period_end = Carbon::parse($a_date_in_previous_month)->endOfMonth();
        }

        $period = date_format(date_create($period_start."-01"),'F Y');
        Log::info("Sending monthly bills for period : $period_start TO $period_end");

        //Get all User Bills for the period
        $records = SharedPhonebillApi::getMonthlyUserInvoices($period_start,$period_end);
        Log::info(count($records). " User Records found");
        foreach ($records as $record) {
            $user = User::where('is_active',true)->find(intval($record->phonebill_log_user));
           if($user){
             $email = trim($user->email);
            $fname = trim($user->fname);
            if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                   $email_subject = "Telephone Bill ". $period;
                   $red_email_title = "Telephone Bill ". $period;
                   $feedback_email = env('SUPPORT_EMAIL','support@strathmore.edu');
                   $email_signature = "Best Regards,<br>ICT Services Support";
                   $IP_TELEPHONE_GUIDE_URL = env('IP_TELEPHONE_GUIDE_URL','https://sagana.strathmore.edu/intranet/index.php?page=ip-telephony-guide');
                   $PHONEBILL_URL = env('PHONEBILL_URL','https://chaka.strathmore.edu/phonebill/');
                   $message =  SharedPhonebillApi::buildMonthlyUserInvoiceEmail($fname,$record,$period,$feedback_email,$email_signature,$IP_TELEPHONE_GUIDE_URL,$PHONEBILL_URL);
                   dispatch(new JobSendPhonebillEmail(new PhonebillMailTemplate($message,$red_email_title,$email_subject,$email,[])));
            }else{
                Log::info("The email address [$email] for  [$user->name] is Invalid");
            }
           }
        }

        Log::info("======================================================");
    }
}

