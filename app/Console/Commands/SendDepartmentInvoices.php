<?php

namespace App\Console\Commands;

use App\Http\Controllers\SharedPhonebillApi;
use App\Jobs\JobSendPhonebillEmail;
use App\Mail\PhonebillMailTemplate;
use App\Models\Department;
use App\Models\InvoiceRecipient;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SendDepartmentInvoices extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'deptinvoices:send';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send bills with monthly phone expenditures to managers as specified in the Department Invoice Recipients';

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
        Log::info("=====================START SENDING DEPARTMENT INVOICES=================================");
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

        //Get Department Records for the period
        $deprecords = SharedPhonebillApi::getMonthlyDepartmentInvoices($period_start,$period_end);
        Log::info(count($deprecords)." Department Records found");
        $path = storage_path('phonebill');
        $dept_position = 0;
        foreach ($deprecords as $deprecord) {
            ++$dept_position;
            $departmentid = intval($deprecord->phonebill_log_departmet);
            $department_invoice = floatval($deprecord->department_amount);
            $department = Department::find($departmentid);
            $departmentRank ="Position ".$dept_position." Out Of ".count($deprecords);
            //Recipients/Managers in the department
            $recipients_ids = InvoiceRecipient::where('department_id',$departmentid)->pluck('user_id')->toArray();
            $managers_emails = User::whereIn('id',$recipients_ids)->where('is_active',true)
                ->pluck('email')->toArray();

            if(count($managers_emails) > 0){
                // Log::info($managers);
                $email_subject = "Department Telephone Bill ". $period;
                $red_email_title = "$department->department_name Telephone Bill ". $period;
                $feedback_email = env('SUPPORT_EMAIL','support@strathmore.edu');
                $email_signature = "Best Regards,<br>ICT Services Support";
                $IP_TELEPHONE_GUIDE_URL = env('IP_TELEPHONE_GUIDE_URL','https://sagana.strathmore.edu/intranet/index.php?page=ip-telephony-guide');
                $PHONEBILL_URL = env('PHONEBILL_URL','https://chaka.strathmore.edu/phonebill/');
                $message =  SharedPhonebillApi::buildMonthlyDepartmentInvoiceEmail($departmentRank,
                    $department->department_name,$department_invoice,$period,$feedback_email,
                    $email_signature,$IP_TELEPHONE_GUIDE_URL,$PHONEBILL_URL);

                //Create and save attachment
                SharedPhonebillApi::getMonthlyDepartmentInvoiceAttachment($departmentid,$period_start,$period_end);
                $filename = $department->department_short_name." TELEPHONE BILL.xls";

                $full_path = storage_path('phonebill')."/".$filename;
                if(file_exists($full_path)){
                    dispatch(new JobSendPhonebillEmail(new PhonebillMailTemplate($message,$red_email_title,$email_subject,$managers_emails,array($full_path))));
                }

            }else{
                array_push($departments_missing_account_managers, $department->department_name);
            }

        }

        if(count($departments_missing_account_managers) > 0){
            $email_subject = "PHONEBILL SYSTEM: ACTION REQUIRED";
            $red_email_title = "DEPARTMENTS WITHOUT MANAGERS";
            $message = '<p>The following departments have incurred telephone costs for the period '.$period .', however, they have no Managers defined.</p>';
            $message .="<ol>";
            foreach ($departments_missing_account_managers as $department) {
                $message .="<li>".$department."</li>";
            }
            $message .="</ol>";
            $message .= '<p>Assign one person in the department to be the manager. They will be responsible for receiving departmental monthly bills.</p>';

            $admin_emails = SharedPhonebillApi::get_ict_admins_emails();
            foreach ($admin_emails as $admin_email) {
                dispatch(new JobSendPhonebillEmail(new PhonebillMailTemplate($message,$red_email_title,$email_subject,$admin_email,[])));
            }
        }

        Log::info("=====================END SENDING DEPARTMENT INVOICES=================================");
    }
}
