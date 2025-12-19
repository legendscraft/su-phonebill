@extends('layouts.app')

@section('content')
<div class="content">
    <div class="page-header">
    <h3><span class="fa fa-wifi"></span> Service Providers</h3>
   <!--  <a href="{{ route('service-providers.create')}}" class="btn btn-primary btn-sm pull-right">
      <span class="fa fa-plus"></span> Add Service Provider</a> -->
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
       <div class="table-responsive">
    <table id="tbl_service_providers" class="table table-striped"  style="width: 100%;">
        <thead>
            <tr>
                <th>#</th>
                <th>Provider</th>
                <th>Channel</th>
                <th>Peak</th>
                <th>Off-Peak</th>
                <th>VAT (%)</th>
                <th>Excise Duty (%)</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
          @foreach($service_providers as $key=>$provider)
          <tr>
            <td>{{ ++$key }}</td>
            <td>{{ $provider->service_provider_name }}</td>
            <td>{{ $provider->service_provider_channel }}</td>
            <td>{{ $provider->service_provider_peak_start }} - {{ $provider->service_provider_peak_end }}</td>
            <td>{{ $provider->service_provider_offpeak_start }} - {{ $provider->service_provider_offpeak_end }}</td>
            <td>{{ $provider->service_provider_vat }}</td>
            <td>{{ $provider->service_provider_excise }}</td>
            <td><a href="{{ route('service-providers.edit', ['service_provider' => $provider->service_provider_id]) }}">Update</a>
            </td>
          </tr>
          @endforeach
        </tbody>
    </table>
  </div>
</div>
@stop
@push('scripts')
<script>
 $(function() {
    $('#tbl_service_providers').DataTable();
});
</script>
@endpush

