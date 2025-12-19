@extends('layouts.app')

@section('content')
<div class="content">
    <div class="page-header">
        <h3>Departments</h3>
         <a href="{{ url('departments/create')}}" class="btn btn-primary btn-sm" style="position: absolute; right:15px; top: 40px;"><span class="fa fa-plus"></span> Add Department</a>
    </div>
{{--    @if(Session::has('ok_message'))--}}
{{--    <div class="alert alert-success">--}}
{{--      <button class="close" data-close="alert"></button>--}}
{{--      <span>--}}
{{--        {!!  Session::get('ok_message')!!}</span>--}}
{{--    </div>--}}
{{--    @endif--}}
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
    <table id="departments-table" class="display" style="width: 100%;">
        <thead>
            <tr>
                <th>#</th>
                <th>Short Name</th>
                <th>Department Name</th>
                <th>Chart Of Account Code</th>
                <th>Account</th>
                <th>Object Code</th>
                <th>Action</th>
            </tr>
        </thead>
    </table>
    </div>
</div>
@endsection
