@extends('layouts.app')

@section('content')
<div class="content">
	@if(Auth::user()->hasRole('ADMIN'))
	<div class="row">
		<div class="col-md-12">
			<div class="page-header">
				<h3>Service Provider <small>{{date('Y')}} Call Share & Trend</small></h3>
			</div>
			<div class="row">
				<div class="col-md-5">
					<input type="hidden" name="provider_shares" value="{{json_encode($provider_shares)}}">
					<canvas id="providerShareChart" width="300" height="250"></canvas>
				</div>

				<div class="col-md-7">

					<input type="hidden" name="provider_trends" value="{{json_encode($provider_trends)}}">
					<canvas id="providerTrendChart" width="500" height="250"></canvas>
				</div>
			</div>
		</div>
		<div class="col-md-12">
			<div class="page-header">
				<h3>Top 10 Departments <small>Last 30 Days</small> <a href="" class="btn btn-sm btn-warning"><span class="glyphicon glyphicon-search"></span> View Details</a></h3>
			</div>
			<div class="row">
				<div class="col-md-6">
					<input type="hidden" name="top_ten_depts" value="{{json_encode($top_ten_depts)}}">
					<canvas id="topTenDeptsChart" width="400" height="250"></canvas>
				</div>
                <div class="row">
				<div class="col-md-6">
					<ul class="list-group">
						@foreach($top_ten_depts as $key=>$top_ten_dept)
						<li class="list-group-item">{{++$key}}. {{$top_ten_dept->department->department_name}}  <span class="badge">Ksh. {{ number_format($top_ten_dept->phonebill_log_cost,'2','.',',') }}</span></li>
						@endforeach
					</ul>
				</div>
			</div>
		</div>
	</div>

	<div class="row">
		<div class="col-md-12">
			<div class="page-header">
				<h3>Top 10 Users <small>Last 30 Days</small> <a href="" class="btn btn-sm btn-warning"><span class="glyphicon glyphicon-search"></span> View Details</a></h3>
			</div>
			<div class="row">
				<div class="col-md-6">
					<ul class="list-group">
						@foreach($top_ten_users as $key=>$top_ten_user)
						<li class="list-group-item">{{++$key}}. {{$top_ten_user->user->name}} ({{$top_ten_user->user->department->department_short_name}})  <span class="badge">Ksh. {{ number_format($top_ten_user->phonebill_log_cost,'2','.',',') }}</span></li>
						@endforeach
					</ul>
				</div>
				<div class="col-md-6">
					<input type="hidden" name="top_ten_users" value="{{json_encode($top_ten_users)}}">
					<canvas id="topTenUsersChart" width="400" height="250"></canvas>
				</div>
			</div>
		</div>
	</div>

</div>
@endif
@if(Auth::user()->hasRole('USER'))
<div class="row">
	<div class="col-md-12">
		<div class="page-header">
			<h3>{{Auth::user()->name}} <small>{{Auth::user()->email}}</small></h3>
		</div>
		<input type="hidden" name="user_trends" value="{{json_encode($user_trends)}}">
		<canvas id="userTrendChart" width="500" height="250"></canvas>
	</div>
</div>
@endif


@if(Auth::user()->hasRole('MANAGER'))
<div class="row">
	<div class="col-md-6">
		<div class="page-header">
			<h4>{{Auth::user()->department->department_name}}<br><small>Top Callers last 30 Days</small></h4>
		</div>
		<ul class="list-group">
			@foreach($top_ten_users as $key=>$top_ten_user)
			<li class="list-group-item">{{++$key}}. {{$top_ten_user->user->name}} ({{$top_ten_user->user->department->department_short_name}})  <span class="badge">Ksh. {{ number_format($top_ten_user->phonebill_log_cost,'2','.',',') }}</span></li>
			@endforeach
		</ul>

	</div>
    <div class="row">
    <div class="col-md-6">
		<div class="page-header">
			<h3>Top 10 Departments <small>Last 30 Days</small></h3>
			<h5 class="text-danger">{!!$departmentRank!!}</h5>
		</div>
		<ul class="list-group">
			@foreach($top_ten_depts as $key=>$top_ten_dept)
			<li class="list-group-item">{{++$key}}. {{$top_ten_dept->department->department_name}}  <span class="badge">Ksh. {{ number_format($top_ten_dept->phonebill_log_cost,'2','.',',') }}</span></li>
			@endforeach
		</ul></div>


	</div>
	<div class="row">
		<div class="col-md-12">
			<div class="page-header">
				<h3>{{Auth::user()->department->department_name}}</h3>
			</div>
			<input type="hidden" name="department_trends" value="{{json_encode($department_trends)}}">
			<canvas id="departmentTrendChart" width="500" height="250"></canvas>

		</div>
		<div class="col-md-12">
			<div class="page-header">
				<h3>{{Auth::user()->name}} <small>{{Auth::user()->email}}</small></h3>
			</div>
			<input type="hidden" name="user_trends" value="{{json_encode($user_trends)}}">
			<canvas id="userTrendChart" width="500" height="250"></canvas>
		</div>
	</div>
	@endif
</div>
@endsection
