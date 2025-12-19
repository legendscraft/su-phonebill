<?php

namespace App\Http\Controllers;

use App\Models\Country;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class CountriesController extends Controller
{
    public function index()
    {
        return view('countries');
    }

    public function list_countries_api()
    {
        $countries = Country::query();
        return  Datatables::of($countries)
            ->addColumn('flag', function(Country $country) {
                return $country->country_flag;
            })
            ->addColumn('action', function ($country) {
                return view('dt-actions/countries', compact('country'))->render();
            })
            ->escapeColumns(['country_flag'])
            ->make(true);
    }

    public function create()
    {
        return view("countries-create");
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'country_name' => 'required',
            'country_abbr' => 'required|unique:countries|max:2',
            'country_tel_code'=>'required|unique:countries',
            'su_tel_prefix'=>'required'
        ]);
        if ($validator->fails()) {
            return  back()
                ->withErrors($validator)
                ->withInput();
        }

        $country_name = $request->get('country_name');
        $country_abbr = $request->get('country_abbr');
        $su_tel_prefix = $request->get('su_tel_prefix');
        $country_tel_code = $request->get('country_tel_code');
        $country_flag = strtolower('<img src="flags/'.$country_abbr.'.png" />');
        Country::create([
            'country_name'=>$country_name,
            'country_abbr'=>$country_abbr,
            'su_tel_prefix'=>$su_tel_prefix,
            'country_tel_code'=>$country_tel_code,
            'country_flag'=>$country_flag]);
        Session::flash('ok_message','User details updated successfully');
        return redirect('countries');
    }

    public function edit($id)
    {
        $country = Country::find($id);
        if($country == null){
            return back();
        }
        return view("countries-update",compact("country"));
    }

    public function update(Request $request, $id)
    {
        $country = Country::find($id);
        if($country == null){
            return back();
        }

        $validator = Validator::make($request->all(), [
            'country_name' => 'required',
            'country_abbr' => 'required|max:2|unique:countries,country_abbr,'.$id.',country_id',
            'country_tel_code'=>'required|numeric|unique:countries,country_tel_code,'.$id.',country_id',
            'su_tel_prefix'=>'required|unique:countries,su_tel_prefix,'.$id.',country_id',
        ]);
        if ($validator->fails()) {
            return  back()
                ->withErrors($validator)
                ->withInput();
        }
        $country_abbr =  trim($request->get('country_abbr'));
        $country->country_name = trim($request->get('country_name'));
        $country->country_tel_code = trim($request->get('country_tel_code'));
        $country->su_tel_prefix = trim($request->get('su_tel_prefix'));
        $country->country_abbr = $country_abbr;
        $country->country_flag = strtolower('<img src="flags/'.$country_abbr.'.png" />');
        $country->save();
        Session::flash('ok_message','Country Code updated successfully');
        return redirect('countries');
    }
}
