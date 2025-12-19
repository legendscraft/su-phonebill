@extends('layouts.app')

@section('content')
    <div class="content">
        <div class="page-header">
            <h4 class="text-primary">Department Invoices</h4>
            <div class="row">
                @if( strpos(Request::path(), 'ddinvoices') !== false)
                    <form method="POST" action="{{ url('ddinvoices') }}">
                        @elseif( strpos(Request::path(), 'dinvoices') !== false)
                            <form method="POST" action="{{ url('dinvoices') }}">
                                @endif

                                {{ csrf_field() }}
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label for="dinvoice_dept_id">Select Department<span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-addon"><i class="glyphicon glyphicon-tower"></i></span>
                                            <select id="dinvoice_dept_id" class="form-control select2" name="dinvoice_dept_id">
                                                @foreach($departments as $department)
                                                    <option value="{{ $department->department_id }}"
                                                            @if(old('dinvoice_dept_id', request('dinvoice_dept_id')) == $department->department_id) selected="selected" @endif>
                                                        {{ $department->department_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="dinvoice_daterange">Period<span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-addon"><i class="glyphicon glyphicon-calendar"></i></span>
                                            <input id="dinvoice_daterange" type="text" class="form-control" name="dinvoice_daterange"
                                                   value="{{ old('dinvoice_daterange', request('dinvoice_daterange')) }}"
                                                   placeholder="Select Date Range">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <button type="submit" class="btn btn-primary" style="position: absolute; right:15px; top: 25px;">Get Records</button>
                                </div>

             <div class="row">
            <div class="col-md-12">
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

                    <div class="table-responsive">
                    <table class="table table-striped table-condensed">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Calls</th>
                            <th>Duration (Mins)</th>
                            <th>Cost (Ksh.)</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($invoices as $key => $invoice)
                            <tr>
                                <td>{{++$key}}</td>
                                <td>{{$invoice['name']}}</td>
                                <td>{{$invoice['user_call_count']}}</td>
                                <td>{{$invoice['user_call_duration']}}</td>
                                <td>{{$invoice['user_amount']}}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
@endsection
