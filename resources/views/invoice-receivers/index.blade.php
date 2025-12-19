@extends('layouts.app')

@section('content')
<div class="content">
    <div class="page-header">
    <h3><span class="fa fa-globe"></span> Department Invoice Recipients
        <a href="{{ route('invoice-receivers.create')}}" class="btn btn-primary btn-sm pull-right">
            <span class="fa fa-plus"></span> Add Recipient</a>
    </h3>

    </div>
{{--    @if(Session::has('ok_message'))--}}
{{--    <div class="alert alert-success">--}}
{{--      <button class="close" data-close="alert"></button>--}}
{{--      <span>--}}
{{--        {!!  Session::get('ok_message')!!}</span>--}}
{{--    </div>--}}
{{--    @endif--}}
    <div class="table-responsive">
        <table id="tbl-invoice-receivers" class="table table-condensed table-striped" style="width: 100%;">
        <thead>
            <tr>
                <th>#</th>
                <th>Department Name</th>
                <th>Recipient</th>
                <th>Email Address</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        @foreach($recipients as $key=>$recipient)
        <tr>
            <td>{{ ++$key }}</td>
            <td>{{ $recipient->department->department_name }}</td>
            <td>{{ $recipient->user->name }}</td>
            <td>{{ $recipient->user->email }}</td>
            <td>
                <form method="POST" action="{{ route('invoice-receivers.destroy', ['invoice_receiver' => $recipient->id]) }}">
                    {{ method_field('DELETE') }}
                    {{ csrf_field() }}
                    <button type="submit" class="btn btn-sm btn-danger">Remove</button>
                </form>
            </td>
        </tr>
            @endforeach
        </tbody>
    </table></div>
</div>
@endsection
