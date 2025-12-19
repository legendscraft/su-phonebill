<?php

namespace App\Http\Controllers;

use App\Models\ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class ServiceProviderController extends Controller
{
    public function index()
    {
        $service_providers = ServiceProvider::skip(1)->take(2)->get();
        return view('service-providers.index',compact('service_providers'));
    }

    public function edit($id)
    {
        $provider = ServiceProvider::findOrFail($id);
        return view('service-providers.edit',compact('provider'));
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'service_provider_name' => 'required',
            'offpeak_period' => 'required',
            'peak_period'=>'required',
            'service_provider_vat'=>'required',
            'service_provider_excise'=>'required'
        ]);
        if ($validator->fails()) {
            return  back()
                ->withErrors($validator)
                ->withInput();
        }

        $provider = ServiceProvider::findOrFail($id);
        $service_provider_name = trim($request->get('service_provider_name'));
        $offpeak_period = trim($request->get('offpeak_period'));
        $peak_period = trim($request->get('peak_period'));
        $service_provider_vat = trim($request->get('service_provider_vat'));
        $service_provider_excise = trim($request->get('service_provider_excise'));

        $peak_periods= explode(" - ", $peak_period);
        $offpeak_periods= explode(" - ", $offpeak_period);
        if(count($peak_periods) !==2 || count($offpeak_periods) !==2 ){
            return  back()
                ->withErrors(["Invalid Peak or Off-Peak times"])
                ->withInput();
        }

        $peak_period_start = $peak_periods[0];
        $peak_period_end= $peak_periods[1];

        $offpeak_period_start= $offpeak_periods[0];
        $offpeak_period_end= $offpeak_periods[1];


        $provider->service_provider_name = $service_provider_name;
        $provider->service_provider_vat = $service_provider_vat;
        $provider->service_provider_excise = $service_provider_excise;
        $provider->service_provider_peak_start = $peak_period_start;
        $provider->service_provider_peak_end = $peak_period_end;
        $provider->service_provider_offpeak_start = $offpeak_period_start;
        $provider->service_provider_offpeak_end = $offpeak_period_end;
        $provider->save();
        Session::flash('ok_message','Service Provider details updated successfully');
        return redirect()->route("service-providers.index");

    }


}
