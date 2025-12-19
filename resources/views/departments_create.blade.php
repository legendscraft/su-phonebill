@extends('layouts.app')

@section('content')
<div class="content">
    <div class="page-header">
        <h3>Add Departments</h3>
    </div>
    <div class="row">
        <div class="col-md-3"></div>
        <div class="col-md-6">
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
          <form class="form" role="form" method="POST" action="{{url('departments')}}">
            {{ csrf_field() }}
            <div class="form-group">
                <label for="department_name">Department Name<span class="text-danger">*</span></label>
                <select id="department_name" class="form-control select2" name="department_name">
                    @foreach($departments as $department)
                         <option value="{{json_encode($department)}}">{{$department['name']}} ({{$department['shortName']}})</option>
                         @endforeach

                </select>
            </div>

            <div class="form-group">
                <label for="department_kuali_chart_account_code">Chart Of Account<span class="text-danger">*</span></label>
                <select id="department_kuali_chart_account_code" class="form-control select2" name="department_kuali_chart_account_code">
                      @foreach($allcharts as $chart)
                        <option value="{{$chart['chartCode']}}">{{$chart['chartCode']}} ({{$chart['description']}})</option>
                        @endforeach

                </select>
            </div>
            <div class="form-group">
                <label for="department_kuali_account">Account<span class="text-danger">*</span></label>
                <select id="department_kuali_account" class="form-control select2" name="department_kuali_account">
                <option value="">-- SELECT --</option>
            </select>
            </div>
            <div class="form-group">
                <label for="department_kuali_object_code">Object Code<span class="text-danger">*</span></label>
                <select id="department_kuali_object_code" class="form-control select2" name="department_kuali_object_code">
                <option value="">-- SELECT --</option>
            </select>
            </div>
            <div class="row">
                <div class="col-md-6"><a href="{{url('departments')}}" class="btn btn-block btn-default"> Cancel</a></div>
                <div class="col-md-6"><button type="submit" class="btn btn-block btn-primary"> Add Department</button></div>
            </div>
        </form>
    </div>
    <div class="col-md-3"></div>
</div>

</div>
@endsection
