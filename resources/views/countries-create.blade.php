@extends('layouts.app')

@section('content')
<div class="content">
    <div class="page-header">
        <h3><span class="fa fa-globe"></span> Add Country Codes</h3>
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

<form method="POST" action="{{url('countries')}}">
    {{ csrf_field() }}
    <div class="row">
        <div class="col-md-4"></div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="country_name">Country Name<span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="country_name" placeholder="Kenya" value="{{ old('country_name')}}" required>
            </div>
            <div class="form-group">
                <label for="country_abbr">Two-Letter Country Abbreviation<span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="country_abbr" placeholder="KE" value="{{ old('country_abbr')}}" required>
            </div>
             <div class="form-group">
                <label for="country_tel_code">Country Telephone Code<span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="country_tel_code" placeholder="+254" value="{{ old('country_tel_code')}}" required>
            </div>
            <div class="form-group">
                <label for="su_tel_prefix">SU Prefix<span class="text-danger">*</span><small>Comma Separated if many</small></label>
                <input type="text" class="form-control" name="su_tel_prefix" placeholder="9000255,8000255" value="{{ old('su_tel_prefix')}}" required>
            </div>

            <label></label>
                  <button type="submit" class="btn btn-block btn-info btn-sm">Add Code</button>
              </div>
        </div>
        <div class="col-md-4"></div>

</form>
</div>
@endsection
