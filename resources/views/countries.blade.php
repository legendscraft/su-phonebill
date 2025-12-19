@extends('layouts.app')

@section('content')
    <div class="content">
        <div class="page-header">
            <h3><span class="fa fa-globe"></span> Country Codes</h3>
            <a href="{{ url('countries/create')}}" class="btn btn-primary btn-sm pull-right"  style="position: absolute; right:15px; top: 40px;"><span class="fa fa-plus"></span> Add Country Code</a>
        </div>
        @if(Session::has('ok_message'))
            <div class="alert alert-success">
                <button class="close" data-close="alert"></button>
                <span>
        {!!  Session::get('ok_message')!!}</span>
            </div>
        @endif
        <div class="table-responsive">
            <table id="country-table" class="display"  style="width: 100%;">
                <thead>
                <tr>
                    <th>#</th>
                    <th>Country Name</th>
                    <th>ISO Code</th>
                    <th>Tel Code</th>
                    <th>SU Prefixes</th>
                    <th>Flag</th>
                    <th>Action</th>
                </tr>
                </thead>
            </table></div>
    </div>
@endsection
