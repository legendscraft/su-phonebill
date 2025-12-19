@extends('layouts.app')

@section('content')
    <div class="content">
        <div class="page-header">
            <h3><span class="fa fa-globe"></span> Add Department Invoice Recipients <a href="{{ route('invoice-receivers.index')}}" class="btn btn-primary btn-sm pull-right"><span class="fa fa-plus"></span> All Recipients</a></h3>

        </div>
        @if(Session::has('ok_message'))
            <div class="alert alert-success">
                <button class="close" data-close="alert"></button>
                <span>
        {!!  Session::get('ok_message')!!}</span>
            </div>
        @endif

<form method="POST" action="{{route('invoice-receivers.store')}}">
    {{ csrf_field() }}
    <div class="row">
        <div class="col-md-4"></div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="user">Select Recipient<span class="text-danger">*</span></label>
                <select name="user_id"  class="form-control select2" style="width: 100%;">
                    @foreach($users as $user)
                        <option value="{{$user['id']}}">{{$user['name']}}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="department">Select Department<span class="text-danger">*</span></label>
                <select name="department_id"  class="form-control select2" style="width: 100%;">
                    @foreach($departments as $department)
                        <option value="{{$department['department_id']}}">{{$department['department_name']}}</option>
                    @endforeach
                </select>
            </div>

            <label></label>
                  <button type="submit" class="btn btn-block btn-info btn-sm">Add Recipient</button>
              </div>
        </div>
        <div class="col-md-4"></div>

</form>

</div>
@endsection
