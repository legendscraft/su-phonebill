@extends('layouts.app')

@section('content')
<div class="content">
    <div class="page-header">
        <h4> <span class="fa fa-edit"></span> Edit User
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
    <form method="POST" action="{{url('users')}}/{{$user->id}}">
        {{ csrf_field() }}  
        <input type="hidden" name="_method" value="PUT">          
        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <label for="fname">First Name</label>
                    <input type="text" class="form-control"
                    name="fname" value="{!! $user->fname !!}" required>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="mname">Middle Name</label>
                    <input type="text" value="{!! $user->other_names !!}" class="form-control"
                    name="mname">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="surname">Surname</label>
                    <input type="text" class="form-control"
                    name="sname" value="{!! $user->surname !!}"  required>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <label for="staff_number">Emp Code</label>
                    <input type="text" class="form-control"
                    name="staff_number" value="{!! $user->staff_number !!}"  required>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" class="form-control"
                    name="username"  value="{!! $user->username !!}" required>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" class="form-control"
                    name="email"  value="{!! $user->email !!}" required>
                </div>
            </div>

        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <label for="role">Role</label>
                    <select class="form-control" name="role">
                        @foreach($roles as $role)                           
                        <option value="{{$role->id}}"  @if($role->id == $user_role->role_id) selected="selected" @endif>{{$role->name}}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-8">
                <div class="form-group">
                    <label for="dept">Department</label>
                    <select class="form-control" name="dept">
                        @foreach($departments as $department)                           
                        <option  @if($department->department_id == $user->department_key) selected="selected" @endif value="{{$department->department_id}}">{{$department->department_name}}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4"><a href="{{ url('users')}}" class="btn btn-sm btn-block  btn-danger">Cancel</a></div>
            <div class="col-md-4"><button type="submit" class="btn btn-sm btn-block  btn-info">Update Staff Details</button></div>

        </div>

    </form>

</div>
@endsection




