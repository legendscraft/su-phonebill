@extends('layouts.app')

@section('content')
<div class="content">
    <div class="page-header">
        <h3><span class="fa fa-phone"></span> Delete Telephone Directory Entry</h3>
    </div>
    
    <div class="row">
        <div class="col-sm-1"></div>
        <div class="col-sm-10">
            <form class="form" role="form" method="POST" action="{{ url('extensions') }}/{{$directory->directory_id}}">
                {{ method_field('DELETE') }}
                {{ csrf_field() }}
                <div class="alert alert-danger">
                  <span>
                    Are you sure you want to delete the directory entry <strong>{{ $directory->directory_extension}}</strong> assigned to <strong>{{ $directory->directory_name}}</strong>?</span>
                </div> 
                <div class="row">
                    <div class="col-md-3"></div>
                    <div class="col-md-3"><a href="{{ url('extensions')}}" class="btn btn-primary btn-sm btn-block">NO</a></div>
                    <div class="col-md-3"><button type="submit" class="btn btn-sm btn-block btn-danger">Yes</button></div>
                    <div class="col-md-3"></div>
                </div>

            </form>
        </div>
        <div class="col-sm-1"></div>
    </div>

</div>
@endsection