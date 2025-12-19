<?php

namespace App\Http\Controllers;

use App\Exports\MonthlyDepartmentInvoiceExport;
use App\Jobs\JobSendPhonebillEmail;
use App\Mail\PhonebillMailTemplate;
use App\Models\CallingRate;
use App\Models\Country;
use App\Models\Department;
use App\Models\PhonebillLog;
use App\Models\ServiceProvider;
use App\Models\StaffPin;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class SharedPhonebillApi extends Controller
{
    public static function getMonthlyDepartmentInvoiceAttachment($departmentId, $start_date, $todate)
    {
        $end_date = self::plusOneDay($todate);
        $records = PhonebillLog::where('phonebill_log_departmet', $departmentId)
            ->whereBetween('phonebill_log_calldate', [$start_date, $end_date])
            ->selectRaw('phonebill_log_user, SUM(phonebill_log_cost) as user_amount, COUNT(*) as user_call_count, SUM(phonebill_log_duration) as user_call_duration')
            ->groupBy('phonebill_log_user')
            ->orderBy('user_amount', 'DESC')
            ->get();

        $sum_total = 0;
        $invoices = [];
        foreach ($records as $record) {
            $name = User::findOrFail($record->phonebill_log_user)->name;
            $sum_total += $record->user_amount;
            $invoices[] = [
                "name" => $name,
                "user_call_count" => number_format($record->user_call_count, 2),
                "user_call_duration" => number_format($record->user_call_duration, 2),
                'user_amount' => number_format($record->user_amount, 2)
            ];
        }

        $department = Department::findOrFail($departmentId);
        $report_title = $department->department_short_name . " TELEPHONE BILL";
        $text_start_date = date_format(date_create($start_date), 'jS F Y');
        $text_end_date = date_format(date_create($end_date), 'jS F Y');
        $report_period = "From " . $text_start_date . " To " . $text_end_date;
        $headers = ["#", "NAME", "CALLS MADE", "TOTAL DURATION (mins)", "INVOICE AMOUNT (Ksh.)"];
        $titles = [$report_title, $report_period];

        $export = new MonthlyDepartmentInvoiceExport($invoices, $sum_total, $titles, $headers);

        // Save the file to storage
        Excel::store($export, 'phonebill/' . $report_title . '.xls', 'local');

        // return ["invoices" => $invoices, "sum_total" => number_format($sum_total, 2)];
    }

    public static function getMonthlyDepartmentInvoices($startDate,$todate){
        $endDate = self::plusOneDay($todate);
        return  PhonebillLog::whereBetween('phonebill_log_calldate',array($startDate,$endDate))
            ->selectRaw("phonebill_log_departmet,SUM(`phonebill_log_cost`) as department_amount")
            ->groupBy('phonebill_log_departmet')
            ->orderBy('department_amount','DESC')
            ->get();
    }

    public function  get_department_rank ($departmentId){
        $today = Carbon::today();
        $thirty_days_ago = Carbon::today()->subDays(30);
        $depts_records = $this::getMonthlyDepartmentInvoices($thirty_days_ago,$today);
        $departmentRankMessage = "";
        $departmentRank = 0;
        foreach ($depts_records as $dept_record) {
            ++$departmentRank;
            if($departmentId == $dept_record->phonebill_log_departmet ){
                $dept = Department::findOrFail($departmentId);
                $departmentRankMessage = $dept->department_short_name." is ranked Position <strong>".$departmentRank."</strong> out of <strong>".count($depts_records)."</strong> with <strong>Ksh. ".number_format( $dept_record->department_amount,2)."</strong>";
                break;
            }
        }

        return $departmentRankMessage;
    }

    public static function getMonthlyUserInvoices($startDate,$todate){
        $endDate = self::plusOneDay($todate);
        return  PhonebillLog::whereBetween('phonebill_log_calldate',array($startDate,$endDate))
            ->selectRaw("phonebill_log_user,SUM(`phonebill_log_cost`) as user_amount,COUNT(*) as user_call_count,SUM(phonebill_log_duration) as user_call_duration")
            ->groupBy('phonebill_log_user')
            ->get();
    }

    public function getDetailedUserInvoice($userid,$startDate,$todate){
        $endDate = self::plusOneDay($todate);
        $invoices =array();
        $records = PhonebillLog::where('phonebill_log_user',$userid)
            ->whereBetween('phonebill_log_calldate',array($startDate,$endDate))
            ->selectRaw("DATE_FORMAT(`phonebill_log_calldate`,'%Y-%m') as period,SUM(`phonebill_log_cost`) as user_amount,COUNT(*) as user_call_count,SUM(phonebill_log_duration) as user_call_duration")
            ->groupBy(DB::raw("DATE_FORMAT(`phonebill_log_calldate`,'%Y-%m')"))
            ->get();
        $sum_total = 0;
        foreach ($records as $record) {
            $period = date_format(date_create($record->period."-01"),'F Y');
            $invoices[] = array('user_amount' => number_format($record->user_amount, 2),
                "period" => $period,
                "user_call_count" => $record->user_call_count,
                "user_call_duration" => number_format($record->user_call_duration, 2)
            );
            $sum_total = $sum_total += $record->user_amount;
        }
        return array("invoices"=>$invoices,"sum_total"=>number_format($sum_total,2));
    }

    public static function plusOneDay($todate)
    {
        $date = new \DateTime($todate);
        $date->modify('+1 day');
        return $date->format('Y-m-d');
    }

    public function getDetailedDepartmentInvoice($departmentId,$start_date,$todate)
    {
        $end_date = self::plusOneDay($todate);
        $records = PhonebillLog::where('phonebill_log_departmet',$departmentId)
            ->whereBetween('phonebill_log_calldate',array($start_date,$end_date))
            ->selectRaw('phonebill_log_user,SUM(phonebill_log_cost) as user_amount,COUNT(*) as user_call_count,SUM(phonebill_log_duration) as user_call_duration')
            ->groupBy('phonebill_log_user')
            ->orderBy('user_amount','DESC')
            ->get();

        $sum_total = 0;
        $invoices = array();
        foreach ($records as $record) {
            $name = User::findOrFail($record->phonebill_log_user)->name;
            $sum_total = $sum_total += $record->user_amount;
            $invoices[] = array(
                "name" => $name,
                "user_call_count" => $record->user_call_count,
                "user_call_duration" => number_format($record->user_call_duration, 2),
                'user_amount' => number_format($record->user_amount, 2));
        }

        return array("invoices"=>$invoices,"sum_total"=>number_format($sum_total,2));

    }

    public function resendPin($fname,$staff_pin,$feedback_email,$email_signature,$IP_TELEPHONE_GUIDE_URL,
                              $PHONEBILL_URL,$red_email_title,$email_subject,$email_recipient,$email_attachments){
        $message =  $this->buildResendPinEmail($fname,$staff_pin,$feedback_email,$email_signature,$IP_TELEPHONE_GUIDE_URL,$PHONEBILL_URL);

        dispatch(new JobSendPhonebillEmail(new PhonebillMailTemplate($message,$red_email_title,$email_subject,$email_recipient,$email_attachments)));

    }

    public function generateApiToken($userId){
        $api_token = str::random(60);
        $user = User::findOrFail($userId);
        $user->api_token = $api_token;
        $user->save();
    }

    public function makePasswordFromId($userid)
    {
        $user = User::findOrFail($userid);
        $password = Hash::make($userid);
        $user->password = $password;
        $user->save();
    }

    public static function generatePIN()
    {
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

    public static function get_all_staff_from_ws()
    {
        $wsurl = 'https://juba.strathmore.edu/dataservice';
        $allstaff = json_decode(file_get_contents($wsurl.'/staff/getAllStaff'), true);
        $allstaffObj = array();
        if($allstaff){
            foreach($allstaff as $astaff){
                $astaffObj['staff_number'] = $astaff['employeeNo'];
                $astaffObj['username'] = $astaff['username'];
                $astaffObj['fname'] =$astaff['firstName'];
                $astaffObj['surname']=$astaff['lastName'];
                $astaffObj['other_names']=$astaff['middleName'];
                $astaffObj['name']=$astaff['names'];
                $astaffObj['email']=$astaff['email'];
                $astaffObj['department_short_name'] =$astaff['departmentShortName'];
                array_push($allstaffObj, $astaffObj);
                unset($astaffObj);
            }
        }else{
            Session::flash('ok_message','I could not reach the Webservice for getAllStaff');
        }

        return $allstaffObj;

    }

    public function getDepartmentIDByShortName($shortname)
    {
        if(null == $shortname){
            return 1;
        }

        $department = Department::getDepartmentByShortName(trim($shortname));
        if($department){
            return $department->department_id;
        }else{
            return 1;
        }
    }

    public function populate_user_combo($dept_id=null)
    {
        if($dept_id){
            return User::where('is_active',true)->where('department_key',$dept_id)->orderBy('name')->get(['id','name','username']);
        }else{
            return User::where('is_active',true)->orderBy('name')->get(['id','name','username']);
        }

    }

    public function populate_department_combo(){
        return Department::orderBy('department_name')->get(['department_id','department_name','department_short_name']);
    }

    public function get_annual_provider_share()
    {
        $curr_year = date('Y');
        $start_format = $curr_year. "-01-01 0";
        $end_format = $curr_year+1 ."-01-01 0";

        $start_date =  Carbon::createFromFormat('Y-m-d H', $start_format)->toDateTimeString();
        $end_date = Carbon::createFromFormat('Y-m-d H', $end_format)->toDateTimeString();


        return PhonebillLog::with('serviceprovider')->whereBetween('phonebill_log_calldate',array($start_date,$end_date))
            ->selectRaw('count(*) as provider_share, phonebill_log_provider')
            ->groupBy('phonebill_log_provider')
            ->get();
    }

    public function getDepartmentInvoice($departmentId,$startDate=null,$endDate=null){
        $first_day_of_month = Carbon::now()->startOfYear();
        $end_day_of_month = Carbon::now()->endOfYear()->addDays(1);
        $invoices =array();

        $records = PhonebillLog::where('phonebill_log_departmet',$departmentId)
            ->when($startDate && $endDate,function ($query) use ($startDate,$endDate) {
                return $query->whereBetween('phonebill_log_calldate',array($startDate,$endDate));
            },function ($query) use ($first_day_of_month,$end_day_of_month) {
                return $query->whereBetween('phonebill_log_calldate',array($first_day_of_month,$end_day_of_month));
            })
            ->selectRaw('SUM(phonebill_log_cost) as department_amount,phonebill_log_departmet, MONTH(phonebill_log_calldate) as phonebill_log_month,YEAR(phonebill_log_calldate) as phonebill_log_year')
            ->groupBy('phonebill_log_departmet','phonebill_log_month','phonebill_log_year')
            ->get();
        $sum_total = 0;

        foreach ($records as $record) {
            $name = Department::findOrFail($record->phonebill_log_departmet)->department_name;
            $period = Carbon::create($record->phonebill_log_year, $record->phonebill_log_month, 1, 0, 0, 0)->format('F Y');
            $sum_total = $sum_total += $record->department_amount;
            array_push($invoices,array('department_amount'=>$record->department_amount,'period'=>$period, "name"=>$name));
        }

        return array("invoices"=>$invoices,"sum_total"=>$sum_total);

    }

    public function getUserInvoice($userid,$startDate=null,$endDate=null){
        $first_day_of_month = Carbon::now()->startOfYear();
        $end_day_of_month = Carbon::now()->endOfYear()->addDays(1);
        $invoices =array();


        $records = PhonebillLog::where('phonebill_log_user',$userid)
            ->when($startDate && $endDate,function ($query) use ($startDate,$endDate) {
                return $query->whereBetween('phonebill_log_calldate',array($startDate,$endDate));
            },function ($query) use ($first_day_of_month,$end_day_of_month) {
                return $query->whereBetween('phonebill_log_calldate',array($first_day_of_month,$end_day_of_month));
            })
            ->selectRaw('SUM(phonebill_log_cost) as user_amount,phonebill_log_user, MONTH(phonebill_log_calldate) as phonebill_log_month,YEAR(phonebill_log_calldate) as phonebill_log_year')
            ->groupBy('phonebill_log_user','phonebill_log_month','phonebill_log_year')
            ->get();
        $sum_total = 0;

        foreach ($records as $record) {
            $name = User::findOrFail($record->phonebill_log_user)->name;
            $period = Carbon::create($record->phonebill_log_year, $record->phonebill_log_month, 1, 0, 0, 0)->format('F Y');
            $sum_total = $sum_total += $record->user_amount;
            $invoices[] = array('user_amount' => $record->user_amount, 'period' => $period, "name" => $name);
        }

        return array("invoices"=>$invoices,"sum_total"=>$sum_total);

    }

    public function split_and_rearrange_dates($dateValue)
    {
        $splitDate = explode("-",$dateValue);
        $dateA = trim($splitDate[0]);
        $dateB = trim($splitDate[1]);

        $first_day = Carbon::createFromFormat('d/m/Y', $dateA);
        $last_day = Carbon::createFromFormat('d/m/Y', $dateB);
        return array($first_day->toDateString(),$last_day->toDateString());
    }

    public function get_monthly_department_trend($department_id)
    {
        $records = PhonebillLog::where('phonebill_log_departmet',$department_id)
            ->selectRaw('DATE_FORMAT(`phonebill_log_calldate`,"%Y-%m") as period,SUM(phonebill_log_cost) as callcost')
            ->groupBy(DB::raw("DATE_FORMAT(`phonebill_log_calldate`,'%Y-%m')"))
            ->get();
        $trends = array();
        $callcosts=array();
        $labels = array();
        foreach ($records as $record) {
            $callcosts[] = $record->callcost;
            $labels[] = date_format(date_create($record->period . "-01"), 'M Y');
        }
        $trends[] = array("label" => "BILL AMOUNT", "data" => $callcosts, "borderColor" => "#FF0000");
        return array("data"=>$trends,"labels"=>$labels);
    }

    public function get_monthly_user_trend($userid)
    {
        $records = PhonebillLog::where('phonebill_log_user',$userid)
            ->selectRaw('DATE_FORMAT(`phonebill_log_calldate`,"%Y-%m") as period,COUNT(*) as callcount,SUM(phonebill_log_cost) as callcost')
            ->groupBy(DB::raw("DATE_FORMAT(`phonebill_log_calldate`,'%Y-%m')"))
            ->get();
        $trends = array();
        $callcounts=array();
        $callcosts=array();
        $labels = array();
        foreach ($records as $record) {
            $callcounts[] = $record->callcount;
            $callcosts[] = $record->callcost;
            $labels[] = date_format(date_create($record->period . "-01"), 'M Y');
        }

        $trends[] = array("label" => "CALL COUNT", "data" => $callcounts, "borderColor" => "#009900");
        $trends[] = array("label" => "BILL AMOUNT", "data" => $callcosts, "borderColor" => "#FF0000");
        return array("data"=>$trends,"labels"=>$labels);
    }

    public function get_monthly_provider_trend()
    {
        $curr_year = date('Y');
        $start_format = $curr_year. "-01-01 0";
        $end_format = $curr_year+1 ."-01-01 0";

        $start_date =  Carbon::createFromFormat('Y-m-d H', $start_format)->toDateTimeString();
        $end_date = Carbon::createFromFormat('Y-m-d H', $end_format)->toDateTimeString();
        $records = PhonebillLog::with('serviceprovider')->whereBetween('phonebill_log_calldate',array($start_date,$end_date))
            ->selectRaw('COUNT(*) as provider_share, MONTH(phonebill_log_calldate) as phonebill_log_month, phonebill_log_provider')
            ->groupBy('phonebill_log_provider','phonebill_log_month')
            ->get();


        $trends = array();
        $safaricom_year=[0,0,0,0,0,0,0,0,0,0,0,0];
        $airtel_year=[0,0,0,0,0,0,0,0,0,0,0,0];
        $strathmore_year=[0,0,0,0,0,0,0,0,0,0,0,0];

        foreach ($records as $record) {
            switch ($record->phonebill_log_provider) {
                case 1:
                    $strathmore_year[--$record->phonebill_log_month] = $record->provider_share;
                    break;
                case 2:
                    $safaricom_year[--$record->phonebill_log_month] = $record->provider_share;
                    break;
                case 3:
                    $airtel_year[--$record->phonebill_log_month] = $record->provider_share;
                    break;
            }
        }
        $trends[] = array("label" => "SAFARICOM", "data" => $safaricom_year, "borderColor" => "#009900");
        $trends[] = array("label" => "AIRTEL", "data" => $airtel_year, "borderColor" => "#FF0000");
        $trends[] = array("label" => "STRATHMORE", "data" => $strathmore_year, "borderColor" => "#001299");


        return $trends;

    }

    public function get_top_ten_departments()
    {
        $today = Carbon::today();
        $thirty_days_ago = Carbon::today()->subDays(30);
        return PhonebillLog::with('department')->whereBetween('phonebill_log_calldate',array($thirty_days_ago->toDateTimeString(),$today->toDateTimeString()))
            ->selectRaw('sum(phonebill_log_cost) as phonebill_log_cost, phonebill_log_departmet')

            ->groupBy('phonebill_log_departmet')
            ->take(10)
            ->orderBy('phonebill_log_cost','DESC')
            ->get();
    }

    public function get_top_ten_users($deptid)
    {
        $today = Carbon::today();
        $thirty_days_ago = Carbon::today()->subDays(30);
        if(intval($deptid) > 0){
            return PhonebillLog::with('user')->whereBetween('phonebill_log_calldate',array($thirty_days_ago->toDateTimeString(),$today->toDateTimeString()))
                ->where('phonebill_log_departmet',intval($deptid))
                ->selectRaw('sum(phonebill_log_cost) as phonebill_log_cost, phonebill_log_user')
                ->groupBy('phonebill_log_user')
                ->orderBy('phonebill_log_cost','DESC')
                ->get();
        }else{
            return PhonebillLog::with('user')->whereBetween('phonebill_log_calldate',array($thirty_days_ago->toDateTimeString(),$today->toDateTimeString()))
                ->selectRaw('sum(phonebill_log_cost) as phonebill_log_cost, phonebill_log_user')
                ->groupBy('phonebill_log_user')
                ->take(10)
                ->orderBy('phonebill_log_cost','DESC')
                ->get();
        }
        /*return PhonebillLog::with('user')->whereBetween('phonebill_log_calldate',array($thirty_days_ago->toDateTimeString(),$today->toDateTimeString()))
        ->selectRaw('sum(phonebill_log_cost) as phonebill_log_cost, phonebill_log_user')
        ->groupBy('phonebill_log_user')
        ->take(10)
        ->orderBy('phonebill_log_cost','DESC')
        ->get();*/
    }

    public function getDepartmentLogs($dept_id,$startDate,$todate){
        $endDate = self::plusOneDay($todate);
        return  PhonebillLog::where('phonebill_log_departmet',$dept_id)
            ->when($startDate && $endDate,function ($query) use ($startDate,$endDate) {
                return $query->whereBetween('phonebill_log_calldate',array($startDate,$endDate));
            })
            ->orderBy('phonebill_log_calldate','DESC')->with('user')->select('phonebill_logs.*');
    }

    public function getUserLogs($user_id,$startDate,$todate)
    {

        $endDate = self::plusOneDay($todate);
        return  PhonebillLog::where('phonebill_log_user',$user_id)
            ->when($startDate && $endDate,function ($query) use ($startDate,$endDate) {
                return $query->whereBetween('phonebill_log_calldate',array($startDate,$endDate));
            })
            ->orderBy('phonebill_log_calldate','DESC')->with('user')->with('serviceprovider')->get();
    }

    public function getUserExpenditure($user_id,$startDate,$todate)
    {
        $endDate = self::plusOneDay($todate);
        return  PhonebillLog::where('phonebill_log_user',$user_id)
            ->when($startDate && $endDate,function ($query) use ($startDate,$endDate) {
                return $query->whereBetween('phonebill_log_calldate',array($startDate,$endDate));
            })
            ->sum('phonebill_log_cost');
    }

    public function getDepartmentExpenditure($dept_id,$startDate,$todate)
    {
        $endDate = self::plusOneDay($todate);
        return  PhonebillLog::where('phonebill_log_departmet',$dept_id)
            ->when($startDate && $endDate,function ($query) use ($startDate,$endDate) {
                return $query->whereBetween('phonebill_log_calldate',array($startDate,$endDate));
            })
            ->sum('phonebill_log_cost');
    }

    public static function assign_pin_to_user($user)
    {

        $pin = self::generatePIN();
        StaffPin::create(['staff_key'=>$user->id,'staff_pin'=>$pin]);
        return $pin;
    }

    public static function send_user_pin_email($user,$pin)
    {
        $message = self::buildPinEmail($user->fname,$pin);
        $email_recipient = $user->email;
        $email_subject = "Telephone PIN";
        $red_email_title = "Telephone PIN";
        dispatch(new JobSendPhonebillEmail(new PhonebillMailTemplate($message,$red_email_title,$email_subject,$user->email,[])));
    }

    public static function getChannel($channel)
    {
        $channel_id = 2;//Safaricom
        $providers = ServiceProvider::select('service_provider_id','service_provider_channel')->get();
        foreach ($providers as $provider) {
            if(strpos($channel, $provider->service_provider_channel) > 1){
                $channel_id = $provider->service_provider_id;
                break;
            }
        }


        return $channel_id;
    }

    public static function getDestination($dst)
    {
        if(strlen($dst) == 4){
            return "INTERNAL";
        }

        $intl = "INTERNATIONAL";
        $INTL_CALL_OUT_PREXFIXES = env("INTL_CALL_OUT_PREXFIXES","9000,8000,7000");
        $intl_prefixes = explode(",", $INTL_CALL_OUT_PREXFIXES);
        foreach ($intl_prefixes as $intl_prefix) {
            $intl_prefix_length = strlen($intl_prefix);
            if(in_array(substr($dst, 0,$intl_prefix_length), $intl_prefixes)){
                return $intl;
            }
        }


        $local = "LOCAL";
        $LOCAL_CALL_OUT_PREXFIXES = env("LOCAL_CALL_OUT_PREXFIXES","90,80,70");
        $local_prefixes = explode(",", $LOCAL_CALL_OUT_PREXFIXES);
        foreach ($local_prefixes as $local_prefix) {
            $local_prefix_length = strlen($local_prefix);
            if(in_array(substr($dst, 0,$local_prefix_length), $local_prefixes)){
                return $local;
            }
        }

    }

    public static function getCountry($dst)
    {
        $countries = Country::whereNotNull('su_tel_prefix')->get();
        $destinantion_country_id =  env("KENYA_ID_IN_TBL_COUNTRIES",116);
        foreach ($countries as $country) {
            $contry_found = false;
            $country_prefixes = explode(",", $country->su_tel_prefix);
            foreach ($country_prefixes as $country_prefix) {
                $country_prefix_length = strlen($country_prefix);
                if(in_array(substr($dst, 0,$country_prefix_length), $country_prefixes)){
                    $contry_found = true;
                    $destinantion_country_id = $country->country_id;
                    break;
                }
            }

            if($contry_found){
                break;
            }

        }
        return $destinantion_country_id;

    }

    public static function calculateCallCost($call_duration,$calling_rate){
        $cost =  $call_duration * $calling_rate;
        return round($cost,2);
    }

    public static function calculate_final_charges($calling_rate, $vat, $excise)
    {
        $call_amount = $calling_rate;
        $excise_amount = $call_amount  * ($excise/100.0);
        $vat_amout = ($call_amount + $excise_amount) * ($vat/100.0);
        $final_rate = $call_amount + $vat_amout + $excise_amount;
        return doubleval($final_rate);
    }

    public static function get_calling_rate($peak_or_offpeak,$country_id,$service_provider_id){
        //Prepare Defaults
        $vat = doubleval(env("VAT_PERCENT",16));
        $excise = doubleval(env("EXCISE_PERCENT",10));
        $calling_rate = env('DEFAULT_CALLING_RATE',31.75);

        $rate = CallingRate::where('calling_rate_provider_key',$service_provider_id)->where('calling_rate_country_key',$country_id)->first();

        $serviceprovider = ServiceProvider::findOrFail($service_provider_id);
        if(doubleval($serviceprovider->service_provider_vat) > 0){
            $vat = doubleval($serviceprovider->service_provider_vat);
        }

        if(doubleval($serviceprovider->service_provider_excise) > 0){
            $excise = doubleval($serviceprovider->service_provider_excise);
        }

        if(null === $rate){
            return self::calculate_final_charges($calling_rate, $vat, $excise);
        }

        switch ($peak_or_offpeak) {
            case 'PEAK':
                $calling_rate = $rate->calling_rate_peak;
                break;
            case 'OFF_PEAK':
                $calling_rate = $rate->calling_rate_offpeak;
                break;
            default:
                $calling_rate = env('DEFAULT_CALLING_RATE',31.75);
                break;
        }

        return self::calculate_final_charges($calling_rate, $vat, $excise);
    }

    public static function get_peak_or_offpeak($calldate,$service_provider_id)
    {
        $call_time = date("H:i:s",strtotime($calldate));

        $peaks = ServiceProvider::find($service_provider_id);

        $peak_start = trim($peaks->service_provider_peak_start);
        $peak_end = trim($peaks->service_provider_peak_end);

        $off_peak_start = trim($peaks->service_provider_offpeak_start);
        $off_peak_end = trim($peaks->service_provider_offpeak_end);


        $now = time();
        $tstamp_peak_start = strtotime( $peak_start, $now );
        $tstamp_peak_end = strtotime( $peak_end, $now );

        $tstamp_off_peak_start = strtotime( $off_peak_start, $now );
        $tstamp_off_peak_end = strtotime( $off_peak_end, $now );
        $tstamp_call_time = strtotime( $call_time, $now );

        $tstamp_midnight = strtotime( "00:00:00", $now );

        $a_peak = "PEAK";

        if( $tstamp_call_time >= $tstamp_peak_start && $tstamp_call_time <= $tstamp_peak_end ){
            // Log::info("Calltime ".$call_time." is within the PEAK range  ".$peak_start."-".$peak_end);
            $a_peak = "PEAK";
        } else if( $tstamp_call_time >= $tstamp_midnight && $tstamp_call_time <= $tstamp_off_peak_end ||
            $tstamp_call_time >= $tstamp_off_peak_start && $tstamp_call_time <= $tstamp_midnight  ){
            //Log::info("Calltime ".$call_time." is within the OFF PEAK range  ".$off_peak_start."-".$off_peak_end);
            $a_peak = "OFF_PEAK";
        }else{
            //Log::info("Calltime ".$call_time." is within the PEAK/OFF PEAK range  ".$off_peak_start."-".$off_peak_end);
        }

        return $a_peak;

    }

    public static function get_call_duration($billsec)
    {
        $mins = $billsec/60;
        return  number_format($mins,2);
    }

    public static function buildPinEmail($fname,$staff_pin)
    {

        $feedback_email = env('SUPPORT_EMAIL','support@strathmore.edu');
        $IP_TELEPHONE_GUIDE_URL = env('IP_TELEPHONE_GUIDE_URL','https://sagana.strathmore.edu/intranet/index.php?page=ip-telephony-guide');
        $PHONEBILL_URL = env('PHONEBILL_URL','https://chaka.strathmore.edu/phonebill/');
        $email_signature = "Best Regards,<br>ICT Services Support";

        $message = "Dear ".$fname.",<br>";
        $message .= "<p>Your telephone PIN is <strong>".$staff_pin."</strong></p>";
        $message .= "<p>Visit the <a href='$IP_TELEPHONE_GUIDE_URL' target='_blank'>IP Telephone Guide</a> to learn how to use the university IP phones.</p>";
        $message .= "<p>Visit the <a href='$PHONEBILL_URL' target='_blank'> Phonebill System</a> to check your telephone usage bill.</p>";
        $message .= "<p>For help, do contact us at <strong>".$feedback_email."</strong></p>";

        $message .= "<p>".$email_signature."</p>";

        return $message;

    }

    public function getAllCharts()
    {
        $wsurl = env('WEBSERVICE_BASEURL', null);
        return json_decode(file_get_contents($wsurl.'/finance/getAllCharts'), true);
    }

    public function getAllDepartments()
    {
        $wsurl = env('WEBSERVICE_BASEURL', null);
        return json_decode(file_get_contents($wsurl.'/department/getAllDepartments'), true);
    }

    public function getAllAccountsInChart($chartcode){
        $wsurl = env('WEBSERVICE_BASEURL', null);
        if($chartcode){
            return json_decode(file_get_contents($wsurl.'/finance/getAllAccounts'), true);
        }

    }

    public function getAllObjectCodesInChart($chartcode){
        $wsurl = env('WEBSERVICE_BASEURL', null);
        if($chartcode){
            return json_decode(file_get_contents($wsurl.'/finance/getAllObjectCodes'), true);
        }

    }

    public function buildResendPinEmail($fname,$staff_pin,$feedback_email,$email_signature,$IP_TELEPHONE_GUIDE_URL,$PHONEBILL_URL)
    {
        $message = "Dear ".$fname.",<br>";
        $message .= "<p>Your telephone PIN is <strong>".$staff_pin."</strong></p>";
        $message .= "<p>Visit the <a href='$IP_TELEPHONE_GUIDE_URL' target='_blank'>IP Telephone Guide</a> to learn how to use the university IP phones.</p>";
        $message .= "<p>Visit the <a href='$PHONEBILL_URL' target='_blank'> Phonebill System</a> to check your telephone usage bill.</p>";
        $message .= "<p>For help, do contact us at <strong>".$feedback_email."</strong></p>";

        $message .= "<p>".$email_signature."</p>";

        return $message;

    }

    public static function buildMonthlyUserInvoiceEmail($fname,$record,$period,$feedback_email,$email_signature,$IP_TELEPHONE_GUIDE_URL,$PHONEBILL_URL)
    {
        $message = "Dear ".$fname.",<br>";
        $message .= "<p>Your telephone usage and bill for the period ended <strong>$period</strong> is as follows:</p>";
        $message .= "<table>";
        $message .= "<tr>";
        $message .= "<td>";
        $message .= "<div style='padding: 8px;border-left: thick solid #CD202C; margin-top:5px;'>";
        $message .= "<h3 style='font-weight: 900;color:#CD202C'><small>Expenditure</small><br>Ksh. ".number_format($record->user_amount,2)."</h3>";
        $message .= "</div>";
        $message .= "</td>";

        $message .= "<td>";
        $message .= "<div style='padding: 8px;border-left: thick solid #354E9D; margin-top:5px;'>";
        $message .= "<h3 style='font-weight: 900;color:#354E9D'><small>Total Calls Made</small><br>$record->user_call_count Calls</h3>";
        $message .= "</div>";
        $message .= "</td>";

        $message .= "<td>";
        $message .= "<div style='padding: 8px;border-left: thick solid #EAAB00; margin-top:5px;'>";
        $message .= "<h3 style='font-weight: 900;color:#EAAB00'><small>Total Time</small><br>".number_format($record->user_call_duration)." Minutes</h3>";
        $message .= "</div>";
        $message .= "</td>";

        $message .= "</tr>";
        $message .= "</table>";


        $message .= "<p>Visit the <a href='$PHONEBILL_URL' target='_blank'> Phonebill System</a> to check your telephone usage and bill.</p>";
        $message .= "<p>Visit the <a href='$IP_TELEPHONE_GUIDE_URL' target='_blank'>IP Telephone Guide</a> to learn how to use the university IP phones.</p>";
        $message .= "<p>For help, do contact us at <strong>$feedback_email</strong></p>";
        $message .= "<p>$email_signature</p>";
        return $message;

    }

    public static function buildMonthlyDepartmentInvoiceEmail($departmentRank,$department_name,$department_invoice,$period,$feedback_email,$email_signature,$IP_TELEPHONE_GUIDE_URL,$PHONEBILL_URL){
        $message = "Good morning,<br>";
        $message .= "<p>The telephone usage and bill for <strong>$department_name</strong> for the period ended <strong>$period</strong> is as follows:</p>";
        $message .= "<table>";
        $message .= "<tr>";
        $message .= "<td>";
        $message .= "<div style='padding: 8px;border-left: thick solid #CD202C; margin-top:5px;'>";
        $message .= "<h3 style='font-weight: 900;color:#CD202C'><small>Department Expenditure</small><br>Ksh. ".number_format($department_invoice,2)."</h3>";
        $message .= "</div>";
        $message .= "</td>";

        $message .= "<td>";
        $message .= "<div style='padding: 8px;border-left: thick solid #354E9D; margin-top:5px;'>";
        $message .= "<h3 style='font-weight: 900;color:#354E9D'><small>Department Usage Ranking</small><br>".$departmentRank."</h3> <br><h6>Ranking is from highest to lowest expenditure</h6>";

        $message .= "</div>";
        $message .= "</td>";

        $message .= "</tr>";
        $message .= "</table>";

        $message .= "<p>Do find attached the detailed invoice.</p>";

        $message .= "<p>Visit the <a href='$PHONEBILL_URL' target='_blank'> Phonebill System</a> to check your telephone usage and bill.</p>";
        $message .= "<p>Visit the <a href='$IP_TELEPHONE_GUIDE_URL' target='_blank'>IP Telephone Guide</a> to learn how to use the university IP phones.</p>";
        $message .= "<p>For help, do contact us at <strong>$feedback_email</strong></p>";
        $message .= "<p>$email_signature</p>";
        return $message;
    }

    public static function delete_files($target) {
        if(is_dir($target)){
            $files = glob( $target . '*', GLOB_MARK ); //GLOB_MARK adds a slash to directories returned

            foreach( $files as $file )
            {
                self::delete_files( $file );
            }

            //rmdir( $target );
        } elseif(is_file($target)) {
            unlink( $target );
        }
    }

    public static function get_ict_admins_emails(){
        $admin_emails = array();
        $department_id = 23; //ICTD
        $admins = User::where('department_key',$department_id)->where('is_active',true)->get();
        foreach ($admins as $admin) {
            if($admin->hasRole('ADMIN')){
                if($admin->email){
                    array_push($admin_emails, $admin->email);
                }
            }
        }

        return $admin_emails;
    }
}
