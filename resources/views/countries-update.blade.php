@extends('layouts.app')

@section('content')
<div class="content">
    <div class="page-header">
        <h3><span class="fa fa-globe"></span> Update Country Codes</h3>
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

<form method="POST" action="{{url('countries')}}/{{$country->country_id}}">
    {{ csrf_field() }}
    {{ method_field('PUT') }}
    <div class="row">

        <div class="col-md-6">
            <div class="form-group">
                <label for="country_name">Country Name<span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="country_name" placeholder="Kenya" value="{{$country->country_name}}" required>
            </div>
            <div class="form-group">
                <label for="country_abbr">Two-Letter Country Abbreviation<span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="country_abbr" placeholder="KE" value="{{$country->country_abbr}}" required>
            </div>
             <div class="form-group">
                <label for="country_tel_code">Country Telephone Code<span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="country_tel_code" placeholder="+254" value="{{$country->country_tel_code}}" required>
            </div>
             <div class="form-group">
                <label for="su_tel_prefix">SU Prefix<span class="text-danger">*</span><small>Comma Separated if many</small></label>
                <input type="text" class="form-control" name="su_tel_prefix" placeholder="9000255,8000255" value="{{$country->su_tel_prefix}}" required>
            </div>
            <label></label>
                  <button type="submit" class="btn btn-block btn-primary btn-sm">Update Code</button>
              </div>
        </div>
</form>

</div>
@endsection
