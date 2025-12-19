<?php

namespace App\Http\Controllers;

use App\Exports\dinvoices;
use App\Models\Department;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use App\Exports\sinvoices;
use Maatwebsite\Excel\Facades\Excel;

class InvoiceController extends Controller
{
    private $sharedPhonebillApi;
    private $currentPath;

    public function __construct(SharedPhonebillApi $sharedPhonebillApi){
        $this->sharedPhonebillApi =$sharedPhonebillApi;
        $this->currentPath= Route::getFacadeRoot()->current()->uri();
    }

    public function index()
    {
        switch ($this->currentPath) {
            case 'sinvoices':
                $users = $this->sharedPhonebillApi->populate_user_combo($deptid = null);
                $userid = Auth::user()->id;

                $start_date = Carbon::now()->startOfYear();
                $end_date = Carbon::now();
                $sinvoices = $this->sharedPhonebillApi->getDetailedUserInvoice($userid, $start_date, $end_date);

                $text_start_date = date_format(date_create($start_date), 'jS F Y');
                $text_end_date = date_format(date_create($end_date), 'jS F Y');

                $invoices = $sinvoices['invoices'];
                $sumtotal = $sinvoices['sum_total'];
                $name = Auth::user()->name;
                $ok_message = "<strong class='text-danger'>Ksh. $sumtotal </strong> Invoice for <strong>$name</strong> for the period <strong>$text_start_date</strong> to <strong>$text_end_date</strong> &nbsp;<a href='" . url()->current() . "/download/$userid/$start_date/$end_date' class='btn btn-xs btn-danger'><span class='fa fa-download'></span> Download</a>";

                if ($this->currentPath === 'sinvoices') {
                    session()->flash('ok_message' ,  $ok_message);
                } else {
                    // Remove the message from the session if not on the specific pages
                    session()->forget('ok_message');
                }
//               dd($this->currentPath);

                return view('sinvoices', compact('invoices', 'users'));
                break;
            case 'dinvoices':
                $departments = $this->sharedPhonebillApi->populate_department_combo();
                $departmentId = Auth::user()->department->department_id;
                $department = Department::findOrFail($departmentId);
                $start_date = Carbon::now()->startOfYear();
                $end_date = Carbon::now();
                $dinvoices = $this->sharedPhonebillApi->getDetailedDepartmentInvoice($departmentId, $start_date, $end_date);
                Log::info("Fetching invoices for Department ID: $departmentId, Start Date: $start_date, End Date: $end_date");

                $sumtotal = $dinvoices['sum_total'];
                $invoices = $dinvoices['invoices'];
                $text_start_date = date_format(date_create($start_date), 'jS F Y');
                $text_end_date = date_format(date_create($end_date), 'jS F Y');
                $ok_message = "<strong class='text-danger'>Ksh. $sumtotal </strong> Invoice for <strong>$department->department_name</strong> for the period <strong>$text_start_date</strong> to <strong>$text_end_date</strong> &nbsp;<a href='" . url()->current() . "/download/$departmentId/$start_date/$end_date' class='btn btn-xs btn-danger'><span class='fa fa-download'></span> Download</a>";

                if ($this->currentPath === 'dinvoices') {
                    session()->flash('ok_message' ,  $ok_message);
                } else {
                    session()->forget('ok_message');
                }

                return view('dinvoices', compact('departments', 'invoices'));
                break;
            case 'uinvoices':
                $userid = Auth::user()->id;
                $sinvoices = $this->sharedPhonebillApi->getDetailedUserInvoice($userid,'2017-01-01',date('Y-m-d'));
                $invoices = $sinvoices['invoices'];
                $sumtotal = $sinvoices['sum_total'];

                $users = $this->sharedPhonebillApi->populate_user_combo($deptid = null);

                return view('userinvoice',compact('invoices','sumtotal','users'));
                break;

            case 'dsinvoices':
                $department = Auth::user()->department;
                $users = $this->sharedPhonebillApi->populate_user_combo(intval($department->department_id));
                $userid = Auth::user()->id;
                $start_date = Carbon::now()->startOfYear();
                $end_date = Carbon::now();
                $sinvoices = $this->sharedPhonebillApi->getDetailedUserInvoice($userid,$start_date,$end_date);

                $text_start_date = date_format(date_create($start_date),'jS F Y');
                $text_end_date = date_format(date_create($end_date),'jS F Y');

                $invoices = $sinvoices['invoices'];
                $sumtotal = $sinvoices['sum_total'];
                $name =Auth::user()->name;
                $ok_message = "<strong class='text-danger'>Ksh. $sumtotal </strong> Invoice for <strong>$name</strong> for the period <strong>$text_start_date</strong> to <strong>$text_end_date</strong> &nbsp;<a href='".url()->current()."/download/$userid/$start_date/$end_date' class='btn btn-xs btn-danger'><span class='fa fa-download'></span> Download</a>";

                if ($this->currentPath === 'dsinvoices') {
                    session()->flash('ok_message' ,  $ok_message);
                } else {
                    session()->forget('ok_message');
                }

                return view('sinvoices',compact('invoices','users'));
                break;

            case 'ddinvoices':
                $departmentId = intval(Auth::user()->department->department_id);
                $departments = Department::where('department_id',$departmentId)->get();
                $department = Department::findOrFail($departmentId);
                $start_date = Carbon::now()->startOfYear();
                $end_date = Carbon::now();
                $dinvoices = $this->sharedPhonebillApi->getDetailedDepartmentInvoice($departmentId,$start_date,$end_date);
                $sumtotal = $dinvoices['sum_total'];
                $invoices = $dinvoices['invoices'];
                $text_start_date = date_format(date_create($start_date),'jS F Y');
                $text_end_date = date_format(date_create($end_date),'jS F Y');
                $ok_message = "<strong class='text-danger'>Ksh. $sumtotal </strong> Invoice for <strong>$department->department_name</strong> for the period <strong>$text_start_date</strong> to <strong>$text_end_date</strong> &nbsp;<a href='".url()->current()."/download/$departmentId/$start_date/$end_date' class='btn btn-xs btn-danger'><span class='fa fa-download'></span> Download</a>";

                if ($this->currentPath === 'ddinvoices') {
                    session()->flash('ok_message' ,  $ok_message);
                } else {
                    session()->forget('ok_message');
                }
                return view('dinvoices',compact('invoices','sumtotal','departments'));
                break;
        }

    }

    public function download_user_invoice($userid,$start_date,$end_date)
    {
        $user = User::findOrFail($userid);
        $sinvoices = $this->sharedPhonebillApi->getDetailedUserInvoice($userid,$start_date,$end_date);
        $invoices = $sinvoices['invoices'];
        $sumtotal = $sinvoices['sum_total'];

        $report_title = "TELEPHONE BILL FOR ".$user->name;
        $text_start_date = date_format(date_create($start_date),'jS F Y');
        $text_end_date = date_format(date_create($end_date),'jS F Y');
        $report_period = "From ".$text_start_date." To ".$text_end_date;
        $headers = array("#","PERIOD","CALLS MADE","TOTAL DURATION (mins)","INVOICE AMOUNT (Ksh.)");
        $titles = array($report_title,$report_period);

        return Excel::download(new sinvoices($invoices, $sumtotal, $titles, $headers), $report_title . '.xlsx');
    }

    public function download_department_invoice($departmentId,$start_date,$end_date)
    {
        $department = Department::findOrFail($departmentId);
        $dinvoices = $this->sharedPhonebillApi->getDetailedDepartmentInvoice($departmentId,$start_date,$end_date);
        $invoices = $dinvoices['invoices'];
        $sumtotal = $dinvoices['sum_total'];

        $report_title = $department->department_short_name." TELEPHONE BILL";
        $text_start_date = date_format(date_create($start_date),'jS F Y');
        $text_end_date = date_format(date_create($end_date),'jS F Y');
        $report_period = "From ".$text_start_date." To ".$text_end_date;
        $headers = array("#","NAME","CALLS MADE","TOTAL DURATION (mins)","INVOICE AMOUNT (Ksh.)");
        $titles = array($report_title,$report_period);

        return Excel::download(new dinvoices($invoices, $sumtotal, $titles, $headers), $report_title . '.xlsx');

    }

    public function api_get_userinvoice($userid)
    {
        $sinvoices = $this->sharedPhonebillApi->getUserInvoice($userid,null,null);
        $invoices = $sinvoices['invoices'];
        $sumtotal = $sinvoices['sum_total'];
        return array('invoices'=>$invoices,'sum_total'=>number_format($sumtotal,2));
    }

    public function api_get_deptinvoice($departmentId)
    {
        $dinvoices = $this->sharedPhonebillApi->getDepartmentInvoice($departmentId,null,null);
        $invoices = $dinvoices['invoices'];
        $sumtotal = $dinvoices['sum_total'];
        return array('invoices'=>$invoices,'sum_total'=>number_format($sumtotal,2));
    }

    public function store(Request $request)
    {


        switch ($this->currentPath) {
            case 'sinvoices':
                $validator = Validator::make($request->all(), [
                    'sinvoice_daterange' => 'required',
                    'sinvoice_user_id' => 'required'
                ]);

                if ($validator->fails()) {
                    return  back()
                        ->withErrors($validator)
                        ->withInput();
                }


                $users = $this->sharedPhonebillApi->populate_user_combo($deptid=null);
                $mDates = $this->sharedPhonebillApi->split_and_rearrange_dates(trim($request->get('sinvoice_daterange')));
                $userid = intval($request->get('sinvoice_user_id'));
                $user = User::findOrFail($userid);
                $start_date = $mDates[0];
                $end_date = $mDates[1];
                $sinvoices = $this->sharedPhonebillApi->getDetailedUserInvoice($userid,$start_date,$end_date);
                $text_start_date = date_format(date_create($start_date),'jS F Y');
                $text_end_date = date_format(date_create($end_date),'jS F Y');

                $invoices = $sinvoices['invoices'];
                $sumtotal = $sinvoices['sum_total'];
                $name =$user->name;

                Session::flash("ok_message","<strong class='text-danger'>Ksh. $sumtotal </strong> Invoice for <strong>$name</strong> for the period <strong>$text_start_date</strong> to <strong>$text_end_date</strong> &nbsp;<a href='".url()->current()."/download/$userid/$start_date/$end_date' class='btn btn-xs btn-danger'><span class='fa fa-download'></span> Download</a>");

                return view('sinvoices',compact('invoices','sumtotal','users'));
                break;
            case 'dinvoices':
                $validator = Validator::make($request->all(), [
                    'dinvoice_daterange' => 'required',
                    'dinvoice_dept_id' => 'required'
                ]);

                if ($validator->fails()) {
                    return  back()
                        ->withErrors($validator)
                        ->withInput();
                }

                $departmentId = intval($request->get('dinvoice_dept_id'));
                $department = Department::findOrFail($departmentId);
                $departments = $this->sharedPhonebillApi->populate_department_combo();
                $mDates = $this->sharedPhonebillApi->split_and_rearrange_dates(trim($request->get('dinvoice_daterange')));
                $start_date = $mDates[0];
                $end_date = $mDates[1];

                $text_start_date = date_format(date_create($start_date),'jS F Y');
                $text_end_date = date_format(date_create($end_date),'jS F Y');
                $dinvoices = $this->sharedPhonebillApi->getDetailedDepartmentInvoice($departmentId,$start_date,$end_date);

                $sumtotal = $dinvoices['sum_total'];
                $invoices = $dinvoices['invoices'];
                Session::flash("ok_message","<strong class='text-danger'>Ksh. $sumtotal </strong> Invoice for <strong>$department->department_name</strong> for the period <strong>$text_start_date</strong> to <strong>$text_end_date</strong> &nbsp;<a href='".url()->current()."/download/$departmentId/$start_date/$end_date' class='btn btn-xs btn-danger'><span class='fa fa-download'></span> Download</a>");

                return view('dinvoices',compact('departments','invoices'))->withInput('dinvoice_daterange','dinvoice_dept_id');

                break;

            case 'dsinvoices':
                $validator = Validator::make($request->all(), [
                    'sinvoice_daterange' => 'required',
                    'sinvoice_user_id' => 'required'
                ]);

                if ($validator->fails()) {
                    return  back()
                        ->withErrors($validator)
                        ->withInput();
                }

                $department = Auth::user()->department;
                $users = $this->sharedPhonebillApi->populate_user_combo(intval($department->department_id));
                $mDates = $this->sharedPhonebillApi->split_and_rearrange_dates(trim($request->get('sinvoice_daterange')));
                $userid = intval($request->get('sinvoice_user_id'));
                $user = User::findOrFail($userid);
                $start_date = $mDates[0];
                $end_date = $mDates[1];
                $sinvoices = $this->sharedPhonebillApi->getDetailedUserInvoice($userid,$start_date,$end_date);
                $text_start_date = date_format(date_create($start_date),'jS F Y');
                $text_end_date = date_format(date_create($end_date),'jS F Y');

                $invoices = $sinvoices['invoices'];
                $sumtotal = $sinvoices['sum_total'];
                $name =$user->name;

                Session::flash("ok_message","<strong class='text-danger'>Ksh. $sumtotal </strong> Invoice for <strong>$name</strong> for the period <strong>$text_start_date</strong> to <strong>$text_end_date</strong> &nbsp;<a href='".url()->current()."/download/$userid/$start_date/$end_date' class='btn btn-xs btn-danger'><span class='fa fa-download'></span> Download</a>");

                return view('sinvoices',compact('invoices','sumtotal','users'));
                break;
            case 'ddinvoices':
                $validator = Validator::make($request->all(), [
                    'dinvoice_daterange' => 'required',
                    'dinvoice_dept_id' => 'required'
                ]);

                if ($validator->fails()) {
                    return  back()
                        ->withErrors($validator)
                        ->withInput();
                }

                $departmentId = intval(Auth::user()->department->department_id);
                $departments = Department::where('department_id',$departmentId)->get();
                $department = Department::findOrFail($departmentId);

                $mDates = $this->sharedPhonebillApi->split_and_rearrange_dates(trim($request->get('dinvoice_daterange')));
                $start_date = $mDates[0];
                $end_date = $mDates[1];
                $dinvoices = $this->sharedPhonebillApi->getDetailedDepartmentInvoice($departmentId,$start_date,$end_date);
                $sumtotal = $dinvoices['sum_total'];
                $invoices = $dinvoices['invoices'];
                $text_start_date = date_format(date_create($start_date),'jS F Y');
                $text_end_date = date_format(date_create($end_date),'jS F Y');
                Session::flash("ok_message","<strong class='text-danger'>Ksh. $sumtotal </strong> Invoice for <strong>$department->department_name</strong> for the period <strong>$text_start_date</strong> to <strong>$text_end_date</strong> &nbsp;<a href='".url()->current()."/download/$departmentId/$start_date/$end_date' class='btn btn-xs btn-danger'><span class='fa fa-download'></span> Download</a>");
                return view('dinvoices',compact('invoices','sumtotal','departments'));
                break;
        }
    }
}
