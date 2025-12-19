<?php

namespace App\Http\Controllers;

use App\Models\CallingRate;
use App\Models\Country;
use App\Models\ServiceProvider;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class CallingRateController extends Controller
{
    public function index()
   {
    return view('callingrates');
   }

    public function list_callingrates_api()
    {
        $callingrates = CallingRate::with('country')->with('service_provider')->select('calling_rates.*');
        return  Datatables::eloquent($callingrates)
            ->addColumn('action', function ($rate) {
                return '<a href="callingrates/'.$rate->calling_rate_id.'/edit" class="btn btn-xs btn-primary"><i class="glyphicon glyphicon-edit"></i> Update</a>';
            })->make(true);
    }

    public function create()
    {
        $countries = Country::where('country_id','<>',1)->get(['country_id','country_name']);
        $providers = ServiceProvider::where('service_provider_id','<>',1)->get(['service_provider_id','service_provider_name']);

        return view('callingrates-create',compact('countries','providers'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'calling_rate_provider_key' => 'required',
            'calling_rate_country_key' => 'required',
            'calling_rate_peak' => 'required | min:1',
            'calling_rate_offpeak' => 'required | min:1',
        ]);
        if ($validator->fails()) {
            return  back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            CallingRate::create([
                'calling_rate_country_key'=>intval($request->get('calling_rate_country_key')),
                'calling_rate_provider_key'=>intval($request->get('calling_rate_provider_key')),
                'calling_rate_peak'=>doubleval($request->get('calling_rate_peak')),
                'calling_rate_offpeak'=>doubleval($request->get('calling_rate_offpeak'))
            ]);

            Session::flash('ok_message','Calling Rate added successfully');
            return redirect('callingrates');
        } catch (Exception $e) {
            return back()->withErrors(["calling rates already exist"]);
        }

    }

    public function edit($id)
    {
        if(null == $callingrate = CallingRate::find($id)){
            return back();
        }
        $countries = Country::where('country_id','<>',1)->get(['country_id','country_name']);
        $providers = ServiceProvider::where('service_provider_id','<>',1)->get(['service_provider_id','service_provider_name']);
        return view('callingrates-update',compact('countries','providers','callingrate'));
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'calling_rate_provider_key' => 'required',
            'calling_rate_country_key' => 'required',
            'calling_rate_peak' => 'required | min:1',
            'calling_rate_offpeak' => 'required | min:1',
        ]);
        if ($validator->fails()) {
            return  back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $callingrate = CallingRate::find($id);
            $callingrate->calling_rate_provider_key = intval($request->get('calling_rate_provider_key'));
            $callingrate->calling_rate_country_key = intval($request->get('calling_rate_country_key'));
            $callingrate->calling_rate_peak = doubleval($request->get('calling_rate_peak'));
            $callingrate->calling_rate_offpeak = doubleval($request->get('calling_rate_offpeak'));
            $callingrate->save();

            Session::flash('ok_message','Calling Rate updated successfully');
            return redirect('callingrates');
        } catch (Exception $e) {
            return back()->withErrors(["calling rates already exist"]);
        }
    }

}
