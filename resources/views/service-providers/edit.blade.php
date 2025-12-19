@extends('layouts.app')

@section('content')
<div class="content">
    <div class="page-header">
    <h3><span class="fa fa-wifi"></span> Update Service Provider</h3>
    <a href="{{ route('service-providers.index')}}" class="btn btn-primary btn-sm pull-right"  style="position: absolute; right:15px; top: 40px;"><span class="fa fa-list"></span> All Service Providers</a>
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
             <form class="form" method="POST" role="form" action="{{ route('service-providers.update',['service_provider'=>$provider->service_provider_id]) }}">
            {{ csrf_field() }}
           {{ method_field('PUT') }}

                <div class="form-group">
                    <label for="service_provider_name">Name</label>
                    <input type="text"  class="form-control" placeholder="Safaricom"  name="service_provider_name" value="{{ $provider->service_provider_name}}" required>
                </div>
                <div class="form-group">
                    <label for="peak_period">Peak Period</label>
                    <input type="text"  class="form-control"  name="peak_period"
                    placeholder="08:00:00 - 20:59:59" value="{{ $provider->service_provider_peak_start }} - {{ $provider->service_provider_peak_end }}" required>
                </div>
                <div class="form-group">
                    <label for="offpeak_period">Off-Peak Period</label>
                    <input type="text"  class="form-control"  name="offpeak_period"
                    placeholder="21:00:00 - 07:59:59" value="{{ $provider->service_provider_offpeak_start }} - {{ $provider->service_provider_offpeak_end }}" required>
                </div>
                <div class="form-group">
                    <label for="service_provider_vat">VAT %</label>
                    <input type="number"  class="form-control"  name="service_provider_vat"
                    placeholder="16" value="{{ $provider->service_provider_vat }}" required>
                </div>
                <div class="form-group">
                    <label for="service_provider_excise">Excise Duty %</label>
                    <input type="number"  class="form-control"  name="service_provider_excise"
                    placeholder="10" value="{{ $provider->service_provider_excise }}" required>
                </div>
            <div class="row">
                <div class="col-md-6"><a href="{{route('service-providers.index')}}" class="btn btn-block btn-default"> Cancel</a></div>
                <div class="col-md-6"><button type="submit" class="btn btn-block btn-primary"> Update Service Provider</button></div>
            </div>
        </form>
        </div>
        <div class="col-md-3"></div>
    </div>
</div>
@endsection
