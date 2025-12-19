<?php

namespace App\Http\Controllers;

use App\Models\Directory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Yajra\DataTables\Facades\DataTables;

class TelephoneExtensionsController extends Controller
{
    private $sharedPhonebillApi;
    public function __construct(SharedPhonebillApi $sharedPhonebillApi){
        $this->sharedPhonebillApi =$sharedPhonebillApi;
    }

    public function index()
    {
        return view("extensions");
    }

    public function list_directory_api()
    {    return  Datatables::of(Directory::with('department')->get())
        ->addColumn('action', function ($directory) {
            return '<a href="extensions/'.$directory->directory_id.'/edit" class="btn btn-xs btn-primary">
            <i class="glyphicon glyphicon-edit"></i> Edit</a>&nbsp;<a href="extensions/'.$directory->directory_id.'" class="btn btn-xs btn-danger">
            <i class="glyphicon glyphicon-remove"></i> Delete</a>';
        })
        ->make(true);
    }

    public function create()
    {
        $departments = $this->sharedPhonebillApi->populate_department_combo();
        $allstaff = $this->sharedPhonebillApi->get_all_staff_from_ws();
        return view("extensions-create",compact('departments','allstaff'));
    }

    public function store(Request $request)
    {
        if($request->has('ADD_EXTENSION_METHOD')){
            $ADD_EXTENSION_METHOD =  $request->get('ADD_EXTENSION_METHOD');
            switch ($ADD_EXTENSION_METHOD) {
                case 'WS':
                    if(!$request->has('staff')){
                        return back()->withErrors(["No user was selected"]);
                    }
                    if(!$request->has('extension')){
                        return back()->withErrors(["Extension not specified"]);
                    }
                    $staff = json_decode($request->get('staff'));
                    $extension = $request->get('extension');
                    $department_id = $this->sharedPhonebillApi->getDepartmentIDByShortName(trim($staff->department_short_name));
                    Directory::create([
                        'directory_name'=>trim($staff->name),
                        'directory_department_key'=>intval($department_id),
                        'directory_extension'=>trim($extension)]);
                    Session::flash('ok_message','Extension has been added successfully');
                    return redirect('extensions');

                    break;
                case 'MANUAL':
                    if(!$request->has('extension')){
                        return back()->withErrors(["Extension not specified"]);
                    }

                    if(!$request->has('directory_name')){
                        return back()->withErrors(["Directory name not specified"]);
                    }

                    if(!$request->has('department_key')){
                        return back()->withErrors(["Department not specified"]);
                    }
                    Directory::create([
                        'directory_name'=>trim($request->get('directory_name')),
                        'directory_department_key'=>intval($request->get('department_key')),
                        'directory_extension'=>trim($request->get('extension'))]);
                    Session::flash('ok_message','Extension has been added successfully');
                    return redirect('extensions');

                    break;
                default:
                    return back();
                    break;
            }
        }
    }

    public function show($id)
    {
        $directory = Directory::findOrFail($id);
        return view('extensions-delete',compact('directory'));
    }

    public function edit($id)
    {
        $directory = Directory::findOrFail($id);
        $departments = $this->sharedPhonebillApi->populate_department_combo();
        return view("extensions-update",compact('departments','directory'));
    }

    public function update(Request $request, $id)
    {
        $directory = Directory::findOrFail($id);
        $directory->directory_name = trim($request->get('directory_name'));
        $directory->directory_department_key = intval($request->get('department_key'));
        $directory->directory_extension = trim($request->get('extension'));
        $directory->save();
        Session::flash('ok_message','Extension has been updated successfully');
        return redirect('extensions');
    }

    public function destroy($id)
    {
        $directory = Directory::findOrFail($id);
        $directory->delete();
        Session::flash('ok_message','Extension has been deleted successfully');
        return redirect('extensions');
    }
}
