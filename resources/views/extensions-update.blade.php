@extends('layouts.app')

@section('content')
<div class="content">
    <div class="page-header">
    <h3><span class="fa fa-phone"></span> Update Telephone Directory Entry</h3>
    <a href="{{ url('extensions')}}" class="btn btn-primary btn-sm pull-right"><span class="fa fa-list"></span> Extensions</a>
    </div>
    @if(Session::has('ok_message'))
    <div class="alert alert-success">
      <button class="close" data-close="alert"></button>
      <span>
        {!!  Session::get('ok_message')!!}</span>
    </div>    
    @endif

     <div class="row">
    <div class="col-sm-1"></div>
    <div class="col-sm-10">
      <form class="form" role="form" method="POST" action="{{ url('extensions') }}/{{$directory->directory_id}}">
          {{ csrf_field() }}
          {{ method_field('PUT') }}
          <div class="row">
              <div class="col-md-9">
                <div class="form-group">
                  <label for="directory_name">Directory Name</label>
                  <input type="text" class="form-control"
                  name="directory_name" value="{{ $directory->directory_name }}"  required>
              </div>
          </div>
          
  </div>
  <div class="row">  
      <div class="col-md-4">
        <div class="form-group">
          <label for="extension">Extension</label>
          <input type="text" class="form-control" name="extension" value="{{ $directory->directory_extension }}"   required>
      </div>
  </div>                              
  <div class="col-md-5">
    <div class="form-group">
      <label for="department_key">Department</label>
      <select class="form-control select2" name="department_key" style="width: 100%;">
         @foreach($departments as $department)
         <option value="{{$department->department_id}}" @if($directory->directory_department_key == $department->department_id ) selected="selected"@endif>{{$department->department_name}}</option>
         @endforeach
     </select>
 </div> 
</div>
</div>
<div class="row">
    <div class="col-md-9">
      <button type="submit" class="btn btn-sm btn-block btn-primary">Update Extension</button>
  </div>
</div>

</form>
</div>
<div class="col-sm-1"></div>
</div>

</div>
@endsection