@extends('layouts.app')

@section('content')
<div class="content">
    <div class="page-header">
        <h3><span class="fa fa-phone"></span> Add Telephone Extension to Directory</h3>
        <a href="{{ url('extensions')}}"class="btn btn-primary btn-sm" style="position: absolute; right:15px; top: 50px;"><span class="fa fa-list"></span> All Extension</a>
    </div>
    @if(Session::has('ok_message'))
    <div class="alert alert-success">
      <button class="close" data-close="alert"></button>
      <span>
      {!!  Session::get('ok_message')!!}</span>
  </div>
  @endif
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

  <ul class="nav nav-tabs">
    <li class="active"><a data-toggle="tab" href="#addws"><span class="glyphicon glyphicon-globe"></span> Add Extension from WS</a></li>
    <li><a data-toggle="tab" href="#addmanual"><span class="glyphicon glyphicon-plus"></span> Add Extension Manually</a></li>
</ul>

<div class="tab-content">
    <div id="addws" class="tab-pane fade in active">
      <div class="row">

         <div class="col-md-6">
            <form class="form" role="form" method="POST" action="{{ url('extensions') }}">
              {{ csrf_field() }}
              <input type="hidden" name="ADD_EXTENSION_METHOD" value="WS" >
              <div class="form-group">
                  <label for="extension">Search & Select Staff</label>
                  <select name="staff"  class="form-control select2" style="width: 100%;">
                   @foreach($allstaff as $staff)
                   <option value="{{json_encode($staff)}}">{{$staff['name']}} ({{$staff['department_short_name']}})</option>
                   @endforeach
               </select>
           </div>
           <div class="form-group">
              <label for="extension">Extension</label>
              <input type="text" class="form-control"
              name="extension" placeholder="Enter Extension(s)"  required>
          </div>

          <div class="form-group">
              <button type="submit" class="btn btn-block btn-primary btn-sm">Add Extension</button>
          </div>
      </form></div>
      <div class="col-md-6"></div>

  </div>

</div>
<div id="addmanual" class="tab-pane fade">
 <div class="row">
    <div class="col-sm-1"></div>
    <div class="col-sm-10">
      <form class="form" role="form" method="POST" action="{{ url('extensions') }}">
          {{ csrf_field() }}
          <input type="hidden" name="ADD_EXTENSION_METHOD" value="MANUAL" >
          <div class="row">
              <div class="col-md-9">
                <div class="form-group">
                  <label for="directory_name">Directory Name</label>
                  <input type="text" class="form-control"
                  name="directory_name"  required>
              </div>
          </div>

  </div>
  <div class="row">
      <div class="col-md-4">
        <div class="form-group">
          <label for="extension">Extension</label>
          <input type="text" class="form-control" name="extension"  required>
      </div>
  </div>
  <div class="col-md-5">
    <div class="form-group">
      <label for="department_key">Department</label>
      <select class="form-control select2" name="department_key" style="width: 100%;">
         @foreach($departments as $department)
         <option value="{{$department->department_id}}">{{$department->department_name}}</option>
         @endforeach
     </select>
 </div>
</div>
</div>
<div class="row">
    <div class="col-md-9">
      <button type="submit" class="btn btn-sm btn-block btn-primary">Add Extension</button>
  </div>
</div>

</form>
</div>
<div class="col-sm-1"></div>
</div>
</div>
</div>



</div>
@endsection
