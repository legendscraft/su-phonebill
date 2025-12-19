@extends('layouts.app')
@section('content')
    <div class="content">
        <div  @if($user->is_active) class="jumbotron" @else class="jumbotron disabled_account_bg" @endif >
            <div class="row">
                @if(Auth::user()->id === $user->id || Auth::user()->hasRole('ADMIN'))
                    <div class="col-md-2"><input type="checkbox" data-toggle="toggle" data-on="{{$staff_pin}}" data-off="View PIN"></div>
                @endif
                @if(Auth::user()->can(['edit-user']))
                    <div class="col-md-2"><a href="{{url('/users')}}/{{$user->id}}/edit" class="btn btn-primary  btn-sm btn-block"><span class="fa fa-edit"></span> Edit</a></div>
                @endif

                @if(Auth::user()->id === $user->id || Auth::user()->hasRole('ADMIN') )
                    <div class="col-md-2"><button data-toggle="modal" data-target="#modal-resendpin" class="btn btn-warning btn-sm  btn-block"><span class="fa fa-send"></span> Resend PIN</button></div>
                @endif

                @if(Auth::user()->can('reset-pin'))
                    <div class="col-md-2"><button data-toggle="modal" data-target="#modal-resetpin" class="btn btn-info btn-sm btn-block"><span class="fa fa-refresh"></span> Reset PIN</button></div>
                @endif
                @if(Auth::user()->can('reset-pin'))
                    <div class="col-md-2"><button data-toggle="modal" data-target="#modal-disable-account" class="btn btn-danger btn-sm btn-block"><span class="fa fa-remove"></span> Disable Account</button> </div>
                @endif
            </div>
            <div class="row">
                <div class="col-md-6">
                    <h4 class="text-primary">{{$user->name}} <br>
                        <small>{{$user->department->department_name}}</small><br>
                        <small>{{$user->staff_number}}</small>
                    </h4>
                    <input type="hidden" name="selected_user_id" id="selected_user_id" value="{{$user->id}}">

                </div>
                <div class="col-md-6">
                    <h4 class="text-danger"><span id="expeture_msg"></span> <br> <span id="expeture_amt"></span></h4>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <form class="form form-inline form-daterangepicker">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="glyphicon glyphicon-calendar"></i></span>
                            <input id="profile_daterange" type="text" class="form-control" name="profile_daterange" placeholder="Select Date Range">
                        </div>
                        <button class="btn btn-primary">Get Records</button>
                        @if(Auth::user()->hasRole('ADMIN'))
                            <a href="{{$user->id}}" class="btn btn-default"><span class="fa fa-refresh"></span> Refresh</a>
                        @else
                            <a href="{{url('logs')}}" class="btn btn-default"><span class="fa fa-refresh"></span> Refresh</a>
                        @endif
                    </form>

                </div>
            </div>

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
        <div class="table-responsive">
            <table id="calllogs-table" class="display" cellspacing="0" width="100%">
                <thead>
                <tr>
                    <th>#</th>
                    <th>Call Time</th>
                    <th>Source</th>
                    <th>Destination</th>
                    <th>Type</th>
                    <th>Duration(mins)</th>
                    <th>Cost(Ksh.)</th>
                    <th>Provider</th>

                </tr>
                </thead>
            </table></div>
    </div>

    <div class="modal fade" id="modal-resendpin" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span>
                    </button>
                    <h4 class="modal-title"><i class="fa fa-send" aria-hidden="true"></i> Resend PIN</h4>
                </div>
                @if( strpos(Request::path(), 'users') !== false)
                    <form method="POST" action="{{url('/users')}}/{{$user->id}}" >
                        @endif
                        @if(strpos(Request::path(), 'logs') !== false)
                            <form method="POST" action="{{url('/logs')}}/{{$user->id}}" >
                                @endif
                                {{ csrf_field() }}
                                {{ method_field('PUT') }}
                                <div class="modal-body">
                                    <p>The PIN will be sent to <strong>{{$user->email}}</strong></p>
                                </div>
                                <input type="hidden" name="PIN_OPERATION" value="RESEND" />
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-primary">Resend PIN</button>

                                </div>
                            </form>
            </div></div></div>

    <div class="modal fade" id="modal-resetpin" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span>
                    </button>
                    <h4 class="modal-title"><i class="fa fa-refresh" aria-hidden="true"></i> Reset PIN</h4>
                </div>
                <form method="POST" action="{{url('/users')}}/{{$user->id}}" >
                    {{ csrf_field() }}
                    {{ method_field('PUT') }}
                    <div class="modal-body">
                        <p>A new PIN will be generated for <strong>{{$user->name}}</strong> and they will be notified via <strong>{{$user->email}}</strong></p>
                    </div>
                    <input type="hidden" name="PIN_OPERATION" value="RESET" />
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Reset PIN</button>

                    </div>
                </form>
            </div></div></div>



    <div class="modal fade" id="modal-disable-account" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span>
                    </button>
                    <h4 class="modal-title"><i class="fa fa-close" aria-hidden="true"></i> Disable Account</h4>
                </div>
                <form method="POST" action="{{url('/users')}}/{{$user->id}}" >
                    {{ csrf_field() }}
                    {{ method_field('PUT') }}
                    <div class="modal-body">
                        <p>The Phonebill Account for <strong>{{$user->name}}</strong>  and all their PINs will be disbled.</p>
                        <p  class="text-danger text-center">Remember to remove all Disabled PINs from Asterisk</p>
                    </div>
                    <input type="hidden" name="PIN_OPERATION" value="DISABLE_ACCOUNT" />
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Disable Account</button>

                    </div>
                </form>
            </div></div></div>
@endsection
