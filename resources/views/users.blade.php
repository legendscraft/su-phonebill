@extends('layouts.app')

@section('content')
<div class="content">
    <div class="page-header">
    <h3><span class="fa fa-users"></span> Users</h3>
        <a href="{{ url('users/create')}}" class="btn btn-primary btn-sm" style="position: absolute; right:15px; top: 40px;"><span class="fa fa-plus"></span> Add User</a>
    </div>
{{--    @if(Session::has('ok_message'))--}}
{{--    <div class="alert alert-success">--}}
{{--      <button class="close" data-close="alert"></button>--}}
{{--      <span>--}}
{{--        {!!  Session::get('ok_message')!!}</span>--}}
{{--    </div>--}}
{{--    @endif--}}
    <div class="table-responsive">
    <table id="users-table" class="display" style="width: 100%;">
        <thead>
            <tr>
                <th>#</th>
                <th>Staff No.</th>
                <th>Name</th>
                <th>Department</th>
                <th>Profile</th>
            </tr>
        </thead>
    </table></div>
</div>
@endsection
