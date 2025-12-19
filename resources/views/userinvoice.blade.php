@extends('layouts.app')

@section('content')
<div class="content">
  <div class="page-header">
    <h4 class="text-primary">User Invoices : {{ Auth::user()->name}}</h4>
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

    @if(session('ok_message'))
        <div class="alert alert-success">
            <button class="close" data-close="alert"></button>
            <span>{!! session('ok_message') !!}</span>
        </div>
    @endif

     <div class="table-responsive">
      <table class="table table-striped table-condensed">
        <thead>
          <tr>
            <th>#</th>
            <th>Period</th>
            <th>Call Count</th>
            <th>Call Duration (Min)</th>
            <th>Amount(Ksh.)</th>
          </tr>
        </thead>
        <tbody>
          @foreach($invoices as $key=>$invoice)
            <tr>
              <td>{{++$key}}</td>
              <td>{{$invoice['period']}}</td>
              <td>{{$invoice['user_call_count']}}</td>
              <td>{{$invoice['user_call_duration']}}</td>
              <td>{{$invoice['user_amount']}}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
  @endsection
