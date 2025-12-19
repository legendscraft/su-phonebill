<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- CSRF Token -->
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <title>{{ config('app.name', 'Phonebill') }}</title>

  <!-- Styles -->
  <link href="{{ asset('plugins/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('plugins/datatables/datatables.min.css') }}" rel="stylesheet">
  <link href="{{ asset('plugins/Font-Awesome-master/css/font-awesome.min.css') }}" rel="stylesheet">
  <link href="{{ asset('plugins/bootstrap-toggle-master/css/bootstrap-toggle.min.css') }}" rel="stylesheet">
  <link href="{{ asset('plugins/select2/css/select2.min.css') }}" rel="stylesheet">
  <link href="{{ asset('plugins/bootstrap-daterangepicker-master/daterangepicker.css') }}" rel="stylesheet">
  <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
 <div class="container-fluid">
   <div class="row">
     <div class="col-md-3">
       <div class="row">
        <a href="{{url('/')}}">
         <div class="col-md-12 well blue-bg">
          <img src="{{asset('img/ict-logo-small.png')}}" class="img-responsive">
          <h3 class="text-center text-white">Phonebill System</h3>
        </div>
      </a>
    </div>
    <div class="row">
     <div class="col-md-12 well">
        <input type="hidden" name="user_api_token" id="user_api_token" value="{{Auth::user()->api_token}}">
        <input type="hidden" name="APP_URL" id="APP_URL" value="{{env('APP_URL')}}">
       <h4>{{Auth::user()->name}}<br><small>{{Auth::user()->staff_number}}</small><br><small>{{Auth::user()->department->department_name}}</small></h4>
       <div class="dropdown">
        <button class="btn btn-default dropdown-toggle" type="button" id="dropdownMenu1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
          <i class="fa fa-lock" aria-hidden="true"></i> Your PIN
          <span class="caret"></span>
        </button>
        <ul class="dropdown-menu" aria-labelledby="dropdownMenu1">
          @foreach(Auth::user()->find(Auth::user()->id)->staffpin as $pin)
          @if($pin->staff_pin_active)
          <li class="list-group-item-success pin-list">{{$pin->staff_pin}} <span class="glyphicon glyphicon-ok"></span></li>
          @else
          <li class="disabled list-group-item-danger pin-list"><del>{{$pin->staff_pin}}</del></li>
          @endif
          @endforeach

        </ul>
        <a  href="{{ url('logout') }}" class="btn btn-danger"><i class="fa fa-sign-out" aria-hidden="true"></i> Log Out</a>
      </div>
    </div>
  </div>
  <div class="row">
   <div class="col-md-12">
    <ul class="nav nav-pills nav-stacked">
      <li role="presentation" @if(in_array(Request::path(),['/'])) class="active" @endif><a href="{{url('/')}}" ><span class="glyphicon glyphicon-home"></span> Home</a></li>
      @if(Auth::user()->hasRole(['USER','MANAGER']))
      <li role="presentation" @if(in_array(Request::path(),['logs'])) class="active" @endif><a href="{{url('/logs')}}" ><span class="fa fa-address-book"></span> Call Logs</a></li>
      <li role="presentation" @if(in_array(Request::path(),['uinvoices'])) class="active" @endif><a href="{{url('/uinvoices')}}" ><span class="fa fa-clipboard"></span> Invoices</a></li>
      @endif
      @if(Auth::user()->hasRole('MANAGER'))
      <hr>
      <li role="presentation" @if(in_array(Request::path(),['dlogs']) || preg_match("/^slogs\/[0-9]*\/edit$/", Request::path())) class="active" @endif><a href="{{url('dlogs')}}" ><span class="fa fa-address-book"></span> Staff Call Logs</a></li>
      <li role="presentation" @if(in_array(Request::path(),['dsinvoices']) || preg_match("/^invoices\/[0-9]*\/edit$/", Request::path())) class="active" @endif><a href="{{url('dsinvoices')}}" ><span class="fa fa-clipboard"></span> Staff Invoices</a></li>
      <li role="presentation" @if(in_array(Request::path(),['ddinvoices']) || preg_match("/^invoices\/[0-9]*\/edit$/", Request::path())) class="active" @endif><a href="{{url('ddinvoices')}}" ><span class="glyphicon glyphicon-briefcase"></span> Department Invoices</a></li>
      @endif

      <!-- Administrator Menu -->
      @if(Auth::user()->hasRole('ADMIN'))
      <li role="presentation" @if(in_array(Request::path(),['users'])) class="active" @endif><a href="{{url('/users')}}" ><span class="fa fa-users"></span> Users</a></li>
      <li role="presentation" @if(in_array(Request::path(),['extensions'])) class="active" @endif><a href="{{url('extensions')}}" ><i class="fa fa-phone" aria-hidden="true"></i> Telephone Extensions</a></li>
      <li role="presentation" @if(in_array(Request::path(),['departments']) || preg_match("/^departments\/[0-9]*\/edit$/", Request::path())) class="active" @endif><a href="{{url('departments')}}" ><span class="glyphicon glyphicon-th-large"></span> Departments</a></li>
      <hr>
      <li role="presentation" @if(in_array(Request::path(),['sinvoices']) || preg_match("/^invoices\/[0-9]*\/edit$/", Request::path())) class="active" @endif><a href="{{url('sinvoices')}}" ><span class="glyphicon glyphicon-briefcase"></span> User Invoices</a></li>
      <li role="presentation" @if(in_array(Request::path(),['dinvoices']) || preg_match("/^invoices\/[0-9]*\/edit$/", Request::path())) class="active" @endif><a href="{{url('dinvoices')}}" ><span class="glyphicon glyphicon-briefcase"></span> Department Invoices</a></li>
            <li role="presentation" @if(in_array(Request::path(),['invoice-receivers'])) class="active" @endif><a href="{{route('invoice-receivers.index')}}" >
                    <i class="fa fa-superpowers" aria-hidden="true"></i> Invoice Recipients</a></li>
            <hr>
      <li role="presentation" @if(in_array(Request::path(),['countries']) || preg_match("/^countries\/[0-9]*\/edit$/", Request::path())) class="active" @endif><a href="{{url('countries')}}" ><span class="glyphicon glyphicon-globe"></span> Country Codes</a></li>

      <li role="presentation" @if(in_array(Request::path(),['callingrates']) || preg_match("/^callingrates\/[0-9]*\/edit$/", Request::path())) class="active" @endif><a href="{{url('callingrates')}}" ><span class="glyphicon glyphicon-scale"></span> Calling Rates</a></li>

      <li role="presentation" @if(in_array(Request::path(),['service-providers']) || preg_match("/^service-providers\/[0-9]*\/edit$/", Request::path())) class="active" @endif><a href="{{route('service-providers.index')}}" ><span class="glyphicon glyphicon-tower"></span>
      Service Providers</a></li>

      @endif
    </ul>
  </div>
</div>
</div>
<div class="col-md-9">@yield('content')</div>
</div>

</div>
<!-- Scripts -->
<script type="text/javascript" src="{{ asset('plugins/jquery-3.2.1.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('plugins/bootstrap/js/bootstrap.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('plugins/datatables/datatables.min.js')}}"></script>
<script type="text/javascript" src="{{ asset('plugins/bootstrap-toggle-master/js/bootstrap-toggle.min.js')}}"></script>
<script type="text/javascript" src="{{ asset('plugins/select2/js/select2.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('plugins/bootstrap-daterangepicker-master/moment.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('plugins/bootstrap-daterangepicker-master/daterangepicker.js') }}"></script>
<script type="text/javascript" src="{{ asset('plugins/Chart.bundle.js') }}"></script>
<script type="text/javascript" src="{{ asset('js/app.js') }}"></script>
@stack('scripts')
</body>
</html>
