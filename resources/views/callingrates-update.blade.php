@extends('layouts.app')

@section('content')
<div class="content">
    <div class="page-header">
    <h3><span class="fa fa-money"></span> Update Calling Rates</h3>
    <a href="{{ url('callingrates')}}" class="btn btn-primary btn-sm pull-right"><span class="fa fa-list"></span> All Calling Rates</a>
    </div>
    @if(Session::has('ok_message'))
    <div class="alert alert-success">
      <button class="close" data-close="alert"></button>
      <span>
        {!!  Session::get('ok_message')!!}</span>
    </div>
    @endif
    @if (count($errors) > 0)
          <div class="alert alert-danger">
              <button class="close" data-close="alert"></button>
              <ul>
                  @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                  @endforeach
              </ul>
          </div>
          @endif
    <div class="row">
        <div class="col-md-3"></div>
        <div class="col-md-6">
             <form class="form" role="form" method="POST" action="{{url('callingrates')}}/{{$callingrate->calling_rate_id}}">
            {{ csrf_field() }}
           {{ method_field('PUT') }}
           <div class="form-group">
                <label for="calling_rate_provider_key">Service Provider<span class="text-danger">*</span></label>
                <select id="calling_rate_provider_key" class="form-control select2" name="calling_rate_provider_key">
                        @foreach($providers as $provider)
                        <option value="{{$provider->service_provider_id}}"  @if($provider->service_provider_id == $callingrate->calling_rate_provider_key) selected="selected" @endif>{{$provider->service_provider_name}}</option>
                        @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="calling_rate_country_key">Country<span class="text-danger">*</span></label>
                <select id="calling_rate_country_key" class="form-control select2" name="calling_rate_country_key">
                        @foreach($countries as $country)
                        <option value="{{$country->country_id}}"  @if($country->country_id == $callingrate->calling_rate_country_key) selected="selected" @endif>{{$country->country_name}}</option>
                        @endforeach
                </select>
            </div>


                <div class="form-group">
                    <label for="calling_rate_peak">PEAK Amount</label>
                    <input type="number" value="{{$callingrate->calling_rate_peak}}" class="form-control"
                    name="calling_rate_peak" min="1" step="0.01">
                </div>

            <div class="form-group">
                    <label for="calling_rate_offpeak">OFF-PEAK Amount</label>
                    <input type="number" value="{{$callingrate->calling_rate_offpeak}}" class="form-control"
                    name="calling_rate_offpeak" min="1" step="0.01">
                </div>


            <div class="row">
                <div class="col-md-6"><a href="{{url('callingrates')}}" class="btn btn-block btn-default"> Cancel</a></div>
                <div class="col-md-6"><button type="submit" class="btn btn-block btn-primary"> Update Calling Rate</button></div>
            </div>
        </form>
        </div>
        <div class="col-md-3"></div>
    </div>
</div>
@endsection
