@extends('layouts.app')

@section('content')
<div class="content">
    <div class="page-header">
    <h3><span class="fa fa-phone"></span> Telephone Directory</h3>
    <a href="{{ url('extensions/create')}}" class="btn btn-primary btn-sm" style="position: absolute; right:15px; top: 40px;"><span class="fa fa-plus"></span> Add Extension</a>
    </div>
{{--    @if(Session::has('ok_message'))--}}
{{--    <div class="alert alert-success">--}}
{{--      <button class="close" data-close="alert"></button>--}}
{{--      <span>--}}
{{--        {!!  Session::get('ok_message')!!}</span>--}}
{{--    </div>--}}
{{--    @endif--}}
    <div class="table-responsive">
    <table id="extension-table" class="display" style="width: 100%;">
        <thead>
            <tr>
                <th>ID</th>
                <th>Directory Name</th>
                <th>Department</th>
                <th>Extension</th>
                <th>Action</th>
            </tr>
        </thead>
    </table></div>
</div>
@endsection
