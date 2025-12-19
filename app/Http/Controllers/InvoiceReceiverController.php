<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\InvoiceRecipient;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class InvoiceReceiverController extends Controller
{
    public function index()
    {
        $recipients = InvoiceRecipient::get();
        return view('invoice-receivers.index', compact('recipients'));
    }

    public function create()
    {
        $users = User::orderBy('name')->get(['id', 'name']);
        $departments = Department::orderBy('department_name')->get(['department_id', 'department_name']);
        return view('invoice-receivers.create', compact('users', 'departments'));
    }

    public function store(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'user_id' => 'required',
            'department_id' => 'required'
        ]);
        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $user_id = intval($request->get('user_id'));
            $department_id = intval($request->get('department_id'));
            InvoiceRecipient::create(['department_id' => $department_id, 'user_id' => $user_id]);
            Session::flash('ok_message','Recipient added successfully');
            return redirect()->route('invoice-receivers.index');
        } catch (\Throwable $exception) {
            //Do Nothing
            return redirect()->back();
        }

    }

    public function destroy($id)
    {
        InvoiceRecipient::find($id)->delete();
        Session::flash('ok_message','Recipient removed successfully');
        return redirect()->route('invoice-receivers.index');
    }
}
