@extends('layouts.app')

@section('content')
<div class="content">
    <div class="page-header">
    <h3><span class="fa fa-money"></span> Calling Rates</h3>
    <a href="{{ url('callingrates/create')}}" class="btn btn-primary btn-sm pull-right"  style="position: absolute; right:15px; top: 40px;"><span class="fa fa-plus"></span> Add Rate</a>
    </div>
    @if(Session::has('ok_message'))
    <div class="alert alert-success">
      <button class="close" data-close="alert"></button>
      <span>
        {!!  Session::get('ok_message')!!}</span>
    </div>
    @endif
    <div class="table-responsive">
    <table id="callingrates-table" class="display"  style="width: 100%;">
        <thead>
            <tr>
                <th>Country</th>
                <th>Provider</th>
                <th>Peak Rate (KSH)</th>
                <th>Off-Peak Rate (KSH)</th>
                <th>Action</th>
            </tr>
        </thead>
    </table></div>
</div>
@endsection
