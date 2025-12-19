@extends('layouts.app')

@section('content')
<div class="content">
  <div class="page-header">
    <h4 class="text-primary">User Invoices</h4>
    @if(Auth::user()->hasRole(['ADMIN','MANAGER']) && count($users) > 0)
    <div class="row">
      @if( strpos(Request::path(), 'dsinvoices') !== false)
          <form method="POST"  action="{{ url('dsinvoices') }}">
      @elseif( strpos(Request::path(), 'sinvoices') !== false)
          <form method="POST" action="{{ url('sinvoices') }}">
      @endif
     {{ csrf_field() }}
              <div class="col-md-5">
                  <div class="form-group">
                      <label for="sinvoice_user_id">Select User<span class="text-danger">*</span></label>
                      <div class="input-group">
                          <span class="input-group-addon"><i class="glyphicon glyphicon-tower"></i></span>
                          <select id="sinvoice_user_id" class="form-control select2" name="sinvoice_user_id">
                              @foreach($users as $user)
                                  <option value="{{ $user->id }}"
                                          @if(old('sinvoice_user_id') == $user->id || request('sinvoice_user_id') == $user->id) selected="selected" @endif>
                                      {{$user->name}} ({{$user->username}})
                                  </option>
                              @endforeach
                          </select>
                      </div>
                  </div>
              </div>

              <div class="col-md-4">
                  <div class="form-group">
                      <label for="sinvoice_daterange">Period<span class="text-danger">*</span></label>
                      <div class="input-group">
                          <span class="input-group-addon"><i class="glyphicon glyphicon-calendar"></i></span>
                          <input id="sinvoice_daterange" type="text" class="form-control" name="sinvoice_daterange"
                                 value="{{ old('sinvoice_daterange', request('sinvoice_daterange')) }}"
                                 placeholder="Select Date Range">
                      </div>
                  </div>
              </div>

              <div class="col-md-3">
        <button type="submit" class="btn btn-primary" style="position: absolute; right:15px; top: 25px;">Get Records</button>
      </div>
    </form>

  @endif

</div>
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

                  @if(Session::has('ok_message'))
                      <div class="alert alert-success">
                          <button class="close" data-close="alert"></button>
                          <span>
                  {!!  Session::get('ok_message')!!}</span>
                      </div>
                  @endif

          <div class="table-responsive">
  <table class="table table-striped table-condensed">
    <thead>
      <tr>
        <th>#</th>
        <th>Period</th>
        <th>Call Count</th>
        <th>Call Duration (Min)</th>
        <th>Amount(Ksh.)</th>
      </tr>
    </thead>
    <tbody>
      @foreach($invoices as $key=>$invoice)
      <tr>
        <td>{{++$key}}</td>
        <td>{{$invoice['period']}}</td>
        <td>{{$invoice['user_call_count']}}</td>
        <td>{{$invoice['user_call_duration']}}</td>
        <td>{{$invoice['user_amount']}}</td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>
</div>
@endsection
