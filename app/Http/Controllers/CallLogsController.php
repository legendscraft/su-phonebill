<?php

namespace App\Http\Controllers;

use App\Models\PhonebillLog;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class CallLogsController extends Controller
{
    private $sharedPhonebillApi;

    public function __construct(SharedPhonebillApi $sharedPhonebillApi){
        $this->sharedPhonebillApi =$sharedPhonebillApi;
    }

    public function list_department_logs_api($dept_id,$startDate=null,$endDate=null)
    {
        $logs =  $this->sharedPhonebillApi->getDepartmentLogs($dept_id,$startDate,$endDate);

        return  Datatables::eloquent($logs)
            ->addColumn('name', function (PhonebillLog $log) {
                return $log->user->name;
            })
            ->make(true);
    }

    public function list_user_logs_api($user_id,$startDate=null,$endDate=null)
    {
        $logs =  $this->sharedPhonebillApi->getUserLogs($user_id,$startDate,$endDate);
        return  Datatables::of($logs)->addIndexColumn()->make(true);
    }

    public function get_department_expenditure($dept_id,$startDate=null,$endDate=null)
    {
        if(($startDate == $endDate &&  $endDate == date('Y-m-d')) || ($startDate ==null && $endDate==null)){
            $date1 = Carbon::now()->startOfMonth()->toDateString();
            $date2 = Carbon::now()->endOfMonth()->toDateString();
            $period = "Telephone Bill for ".date('F Y');
            $amt =  $this->sharedPhonebillApi->getDepartmentExpenditure($dept_id,$date1,$date2);
        } else{
            $period = "Telephone Bill for the period: ".Carbon::parse($startDate)->format('jS M Y')." TO ".Carbon::parse($endDate)->format('jS M Y');
            $amt =  $this->sharedPhonebillApi->getDepartmentExpenditure($dept_id,$startDate,$endDate);
        }

        return array("amt"=>"Ksh.".number_format($amt,2),"period"=>$period);
    }

    public function get_user_expenditure($user_id,$startDate=null,$endDate=null)
    {

        if(($startDate == $endDate &&  $endDate == date('Y-m-d')) || ($startDate ==null && $endDate==null)){
            $date1 = Carbon::now()->startOfMonth()->toDateString();
            $date2 = Carbon::now()->endOfMonth()->toDateString();
            $period = "Telephone Bill for ".date('F Y');
            $amt =  $this->sharedPhonebillApi->getUserExpenditure($user_id,$date1,$date2);
        } else{
            $period = "Telephone Bill for the period: ".Carbon::parse($startDate)->format('jS M Y')." TO ".Carbon::parse($endDate)->format('jS M Y');
            $amt =  $this->sharedPhonebillApi->getUserExpenditure($user_id,$startDate,$endDate);
        }



        return array("amt"=>"Ksh.".number_format($amt,2),"period"=>$period);

    }

    }
