<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class DepartmentsController extends Controller
{
    private $sharedPhonebillApi;

    public function __construct(SharedPhonebillApi $sharedPhonebillApi){
        $this->sharedPhonebillApi =$sharedPhonebillApi;
    }

    public function index()
    {

        return view('departments');
    }

    public function list_departments_api()
    {
        $departments = Department::query();
        return  Datatables::eloquent($departments)
            ->addColumn('action', function ($department) {
                return '<a href="departments/'.$department->department_id.'/edit" class="btn btn-xs btn-primary"><i class="glyphicon glyphicon-edit"></i> Update</a>';
            })
            ->make(true);
    }

    public function create()
    {
        $departments = $this->sharedPhonebillApi->getAllDepartments();
        $allcharts = $this->sharedPhonebillApi->getAllCharts();
        if(count($allcharts) == 0 || count($departments) == 0){
            return  back()->withErrors(["Could not Access the webservice"]);
        }
        return view('departments_create',compact('departments','allcharts'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'department_name' => 'required',
            'department_kuali_chart_account_code' => 'required',
            'department_kuali_account' => 'required',
            'department_kuali_object_code' => 'required',

        ]);

        if ($validator->fails()) {
            return  back()
                ->withErrors($validator)
                ->withInput();
        }

        $selected_department = json_decode($request->get('department_name'));
        $selected_department = (array) $selected_department;

        $department_name = trim($selected_department['name']);
        $department_short_name = trim($selected_department['shortName']);
        $department_kuali_chart_account_code = trim($request->get('department_kuali_chart_account_code'));
        $department_kuali_account = trim($request->get('department_kuali_account'));
        $department_kuali_object_code = trim($request->get('department_kuali_object_code'));

        $dept = Department::getDepartmentByShortName($department_short_name);
        if($dept){
            return  back()
                ->withErrors(["Department $department_name already exists with Short Name $department_short_name"])
                ->withInput();
        }

        Department::create([
            'department_short_name'=>$department_short_name,
            'department_name'=>$department_name,
            'department_kuali_chart_account_code'=>$department_kuali_chart_account_code,
            'department_kuali_account'=>$department_kuali_account,
            'department_kuali_object_code'=>$department_kuali_object_code
        ]);
        Session::flash("ok_message","Department added Successfully");
        return redirect('departments');
    }

    public function edit($id)
    {
        $department = Department::findOrFail($id);
        $allcharts = $this->sharedPhonebillApi->getAllCharts();
        if(count($allcharts) == 0){
            return  back()->withErrors(["Could not Access the webservice"]);
        }
        return view('departments-update',compact('department','allcharts'));
    }

    public function get_all_accounts_in_chart($chartcode){
        return  $this->sharedPhonebillApi->getAllAccountsInChart(trim($chartcode));
    }

    public function get_all_object_codes_in_chart($chartcode){
        return  $this->sharedPhonebillApi->getAllObjectCodesInChart(trim($chartcode));
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'department_short_name' => 'required',
            'department_name' => 'required',
            'department_kuali_chart_account_code' => 'required',
            'department_kuali_account' => 'required',
            'department_kuali_object_code' => 'required',

        ]);

        if ($validator->fails()) {
            return  back()
                ->withErrors($validator)
                ->withInput();
        }

        Department::where('department_id',$id)->update([
            'department_short_name'=>trim($request->get('department_short_name')),
            'department_name'=>trim($request->get('department_name')),
            'department_kuali_chart_account_code'=>trim($request->get('department_kuali_chart_account_code')),
            'department_kuali_account'=>trim($request->get('department_kuali_account')),
            'department_kuali_object_code'=>trim($request->get('department_kuali_object_code')),
        ]);
        Session::flash("ok_message","Department Updated Successfully");
        return redirect('departments');

    }
}
