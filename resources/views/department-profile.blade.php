@extends('layouts.app')
@section('content')
<div class="content">
  <div  class="page-header">
    <div class="row">
      <div class="col-md-6">
        <h4 class="text-primary">{{$department->department_name}}
        </h4>
        <input type="hidden" name="selected_department_id" id="selected_department_id" value="{{$department->department_id}}">

      </div>
      <div class="col-md-6">
        <h4 class="text-danger"><span id="expeture_msg"></span> <br> <span id="expeture_amt"></span></h4>
      </div>
    </div>
    <div class="row">
      <div class="col-md-12">
        <form class="form form-inline form-daterangepicker">
          <div class="input-group">
            <span class="input-group-addon"><i class="glyphicon glyphicon-calendar"></i></span>
            <input id="profile_daterange" type="text" class="form-control" name="profile_daterange" placeholder="Select Date Range">
          </div>
          <button class="btn btn-primary">Get Records</button>
          <a href="{{url('dlogs')}}" class="btn btn-default"><span class="fa fa-refresh"></span> Refresh</a>
        </form>

      </div>
    </div>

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
    <table id="dept-calllogs-table" class="display" style="width: 100%;">
      <thead>
        <tr>
          <th>Staff</th>
          <th>Call Time</th>
          <th>Source</th>
          <th>Destination</th>
          <th>Duration(mins)</th>
          <th>Cost(Ksh.)</th>
        </tr>
      </thead>
    </table></div>
  </div>

  @endsection
