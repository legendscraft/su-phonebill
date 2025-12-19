<?php

namespace App\Console\Commands;

use App\Models\CallingRate;
use App\Models\Country;
use App\Models\PhonebillLog;
use App\Models\ServiceProvider;
use App\Models\StaffPin;
use Illuminate\Console\Command;
use App\Mail\PhonebillMailTemplate;
use App\Jobs\JobSendPhonebillEmail;
use App\Http\Controllers\SharedPhonebillApi;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PopulateCallLogsFromAsteriskDB extends Command
{


    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'calllogs:getlogs';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Populate phonebill call logs from Astrisk database cdr table';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    protected $populatecmd;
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
        Log::info("===START::Getting phone logs from Asterisk:>HOST:".env('DB_HOSTB','')." PORT:".env('DB_PORTB','') .' DATABASE:'.env('DB_DATABASEB','').' USER:'.env('DB_USERNAMEB',''));
        $use_date_range = env('SYNCH_FOR_DATE_RANGE',false);
        $logs = array();
        if($use_date_range){
            $start_date = env('SYNCH_LOGS_START_DATE',null);
            $end_date = env('SYNCH_LOGS_END_DATE',null);
            Log::info("Getting Records of between $start_date and $end_date ....");
            $logs = DB::connection('mysqlb')->table('cdr')->select('calldate','src','dst','dstchannel','billsec','disposition','accountcode','uniqueid')
            ->whereBetween(DB::Raw('DATE(calldate)'), [$start_date, $end_date])
            ->where('billsec','>',0)
            ->whereRaw('accountcode <> ""')->get();

        }else{
            $yesterday = Carbon::yesterday();
            $existing_uniqueid = PhonebillLog::where(DB::Raw('DATE(phonebill_log_calldate)'), '>=',$yesterday)->pluck('phonebill_log_unique_id')->toArray();
            $logs = DB::connection('mysqlb')->table('cdr')->select('calldate','src','dst','dstchannel','billsec','disposition','accountcode','uniqueid')
            ->where(DB::Raw('DATE(calldate)'), '>=',$yesterday)
            ->where('billsec','>',0)
            ->whereNotIn('uniqueid', $existing_uniqueid)
            ->whereRaw('accountcode <> ""')->get();
            Log::info("Getting Records from day > $yesterday....");
        }


        Log::info("Found ".count($logs)." Records");
        Log::info("Saving records ......");

        $missing_pin = array();
        $failed_to_decode = array();
        $missing_calling_rates = array();
        //$missing_dst_channels = array();
        foreach ($logs as $log) {
            $calldate = trim($log->calldate);
            $src = trim($log->src);
            $dst = trim($log->dst);
            $dstchannel = trim($log->dstchannel);
            $billsec = trim($log->billsec);
            $disposition = trim($log->disposition);
            $accountcode = trim($log->accountcode);
            $uniqueid = trim($log->uniqueid);

            //Find User based on account code
            $pin = StaffPin::where('staff_pin',$accountcode)->first();
            if($pin){
             if($dstchannel){
               $user = $pin->user;
               $service_provider_id = SharedPhonebillApi::getChannel($dstchannel);
               $local_or_intl = SharedPhonebillApi::getDestination($dst);

               if($local_or_intl == null){
                array_push($failed_to_decode, $uniqueid);
                $local_or_intl ="CANNOT_DECODE";
            }
                //Time in minutes
            $call_duration = SharedPhonebillApi::get_call_duration($billsec);

                //Get Country
            $country_id = env("KENYA_ID_IN_TBL_COUNTRIES",116);
            if($local_or_intl === "INTERNATIONAL"){
                $country_id = SharedPhonebillApi::getCountry($dst);
            }

            $peak_or_offpeak = SharedPhonebillApi::get_peak_or_offpeak($calldate,$service_provider_id);


            $provider = ServiceProvider::findOrFail($service_provider_id);
            $country = Country::findOrFail($country_id);
            $rate = CallingRate::where('calling_rate_provider_key',$service_provider_id)->where('calling_rate_country_key',$country_id)->first();
            if(null ==$rate){
                array_push($missing_calling_rates, array($provider->service_provider_name,$country->country_name,$peak_or_offpeak));
            }

            $calling_rate = SharedPhonebillApi::get_calling_rate($peak_or_offpeak,$country_id,$service_provider_id);

                //Calculate Price,
            $call_cost = SharedPhonebillApi::calculateCallCost($call_duration,$calling_rate);
            PhonebillLog::updateOrCreate([
                "phonebill_log_unique_id"=>$uniqueid],[
                    "phonebill_log_user"=>intval($user->id),
                    "phonebill_log_calldate"=>$calldate,
                    "phonebill_log_src"=>$src,
                    "phonebill_log_dst"=>$dst,
                    "phonebill_log_provider"=>$service_provider_id,
                    "phonebill_log_duration"=>$call_duration,
                    "phonebill_log_cost"=>$call_cost,
                    "phonebill_log_account"=>$accountcode,
                    "phonebill_log_country"=>$country_id,
                    "phonebill_log_departmet"=>$user->department_key,
                    "phonebill_log_local_or_intl"=>$local_or_intl
                ]);
        }else{
            Log::info("$uniqueid : MISSING DESTINATION CHANNEL");
            //array_push($missing_dst_channels, $uniqueid);
        }

    }else{
                //Probably send email to admin
               //Log::info("The PIN ".$accountcode." has been used however it is not assigned to anyone on phonebill");
     array_push($missing_pin, $accountcode);
 }
}

        //Send Notifications
if(count($missing_pin) > 0 || count($missing_calling_rates) > 0 ){
    $email_subject = "PHONEBILL SYSTEM: ACTION REQUIRED";
    $red_email_title = "PHONEBILL SYNCH NOTIFICATION";
    $message = '';
    $missing_pins = array_unique($missing_pin);
    if(count($missing_pins) > 0){
        $message .= "<p>The following PIN(s) were used but are not registered on Phonebill:</p>";
        $message .="<ol>";
        foreach ($missing_pins as $pin) {
            $message .="<li>".$pin."</li>";
        }
        $message .="</ol>";
        $message .= "<p>Either disable them on Asterisk or Ensure they are assigned to a user on Phonebill</p>";
    }
    if(count($missing_calling_rates) > 0){
        $message .= "<p>The System is missing calling rates for the following:</p>";
        $message .="<table style='width: 100%;border: 1px solid black;'>";
        $message .="<tr><th>PROVIDER</th><th>COUNTRY</th><th>PERIOD</th></tr>";
        foreach ($missing_calling_rates as $calling_rate) {
            $message .="<tr><td>".$calling_rate[0]."</td><td>".$calling_rate[1]."</td><td>".$calling_rate[2]."</td></tr>";
        }
        $message .="</table>";
        $message .= "<p>A default calling rate of Ksh.".env('DEFAULT_CALLING_RATE',31.75)." has been applied.</p>";
    }

   /*  if(count($missing_dst_channels) > 0){
        $message .= "<p>The following Unique IDs have no destination channels. Therefore, the affected records have been skipped:</p>";
        $message .="<ol>";
        foreach ($missing_dst_channels as $uniqueid) {
            $message .="<li>".$uniqueid."</li>";
        }
        $message .="</ol>";
        $message .= "<p>Search the Unique IDs on Asterisk for further Investigation</p>";
    }*/


    //Get Administrators from ICT
$admin_emails = SharedPhonebillApi::get_ict_admins_emails();
foreach ($admin_emails as $admin_email) {
    dispatch(new JobSendPhonebillEmail(new PhonebillMailTemplate($message,$red_email_title,$email_subject,$admin_email,[])));
}
Log::info("PINS USED BUT MISSING IN PHONEBILL: ".implode(",",array_unique($missing_pin)));
}



Log::info("FAILED TO DECODE IF LOCAL OR INTERNATIONAL: ".implode(",",array_unique($failed_to_decode)));
Log::info("===END::Getting phone logs from Asterisk===");

}
}

