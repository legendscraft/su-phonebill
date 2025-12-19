@extends('layouts.app')

@section('content')
<div class="content">
    <div class="page-header">
        <h4> <span class="fa fa-plus"></span> Add User
        </h4>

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
<ul class="nav nav-tabs">
  <li class="active"><a href="#webservice"  data-toggle="tab"><span class="fa fa-globe"></span> From HR Database</a></li>
  <li><a href="#manual"  data-toggle="tab"><span class="fa fa-plus"></span> Add Manually</a></li>
</ul>
<div class="tab-content clearfix">
  <div class="tab-pane active" id="webservice">
      <div class="container">
          <div class="row">
              <div class="col-md-2"></div>
              <div class="col-md-8">
              <form class="form form-inline" role="form" method="POST" action="{{ url('users') }}">
              {{ csrf_field() }}
                     <div class="form-group">
                        <label for="staff">Search & Select Staff<span class="text-danger">*</span></label>
                        <select name="staff"  class="form-control select2" style="width: 100%;">
                         @foreach($allstaff as $staff)
                         <option value="{{json_encode($staff)}}">{{$staff['name']}} ({{$staff['department_short_name']}})</option>
                         @endforeach
                      </select>
                  </div>
               <div class="form-group">   
               <input type="hidden" name="ADD_USER_METHOD" value="WS" >       
               <label></label>
                  <button type="submit" class="btn btn-block btn-info btn-sm">Add Staff</button>
              </div>
          </form>
          <div class="form-group">   
          <label class="text-danger">A telephone PIN will be generated and the user notified via their email address</label>
          </div>
      </div>
      <div class="col-md-2"></div>
  </div>

</div>
</div>
<div class="tab-pane" id="manual">
    <div class="row">
      <div class="col-md-12">
          <form method="POST" action="{{url('users')}}">
        {{ csrf_field() }}    
        <input type="hidden" name="ADD_USER_METHOD" value="MN" >        
        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <label for="fname">First Name<span class="text-danger">*</span></label>
                    <input type="text" class="form-control"
                    name="fname" value="{{old('fname')}}" required>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="mname">Middle Name</label>
                    <input type="text" value="{{old('other_names')}}" class="form-control"
                    name="mname">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="surname">Surname<span class="text-danger">*</span></label>
                    <input type="text" class="form-control"
                    name="sname" value="{{old('surname')}}"  required>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <label for="username">Username<span class="text-danger">*</span></label>
                    <input type="text" class="form-control"
                    name="username"  value="{{old('username')}}" required>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="email">Email Address<span class="text-danger">*</span></label>
                    <input type="email" class="form-control"
                    name="email"  value="{{old('email')}}" required>
                </div>
            </div>

        </div>
        <div class="row">
            <div class="col-md-8">
                <div class="form-group">
                    <label for="dept">Department<span class="text-danger">*</span></label>
                    <select class="form-control select2" style="width: 100%;" name="dept" required>
                        @foreach($departments as $department)                           
                        <option  @if($department->department_id == old('department_key')) selected="selected" @endif value="{{$department->department_id}}">{{$department->department_name}}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6"><a href="{{ url('users')}}" class="btn btn-sm btn-block  btn-danger">Cancel</a></div>
            <div class="col-md-6"><button type="submit" class="btn btn-sm btn-block  btn-info">Add User</button></div>

        </div>

    </form>
      </div>
    </div>    
</div>

</div>
</div>
@endsection




