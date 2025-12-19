<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Phonebill') }}</title>

    <!-- Styles -->
    <link href="{{ asset('plugins/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('plugins/datatables/datatables.min.css') }}" rel="stylesheet">
    <link href="{{ asset('plugins/Font-Awesome-master/css/font-awesome.min.css') }}" rel="stylesheet">
    <link href="{{ asset('plugins/bootstrap-toggle-master/css/bootstrap-toggle.min.css') }}" rel="stylesheet">
    <link href="{{ asset('plugins/select2/css/select2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('plugins/bootstrap-daterangepicker-master/daterangepicker.css') }}" rel="stylesheet">
    <style type="text/css">
    .bg-blue{
      padding: 8px;
      background-color: #354E9D;
      border-right: thick solid #CD202C;
      border-left: thick solid #354E9D;
  }
  .bg-blue-recs{
      padding: 8px;
      background-color: #354E9D;
      border-right: thick solid #EAAB00;
      border-left: thick solid #354E9D;
      padding-bottom: 100%;
      margin-bottom: -100%;
  }
</style>
</head>
<body>
   <div class="container-fluid">
    <div class="row" >
        <div class="col-md-12">
            <div class="row">
                <div class="col-md-2 bg-blue">
                    <img class="img img-responsive" src="{{asset('img/logo.png')}}">
                </div>
                <div class="col-md-10">
                    <h3>Telephone Directory </h3>
                {{--    <div class="row">
                      <div class="col-md-2">
                        <a href="{{ route('directory.show',['id'=>'download']) }}" target="_blank" class="btn btn-warning">
                            <span class="glyphicon glyphicon-download"></span> Download Directory</a>
                        </div>
                    </div>--}}
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-xs-2 bg-blue-recs">
            <img class="img img-responsive phoneimg" src="{{asset('img/phone.png')}}">
        </div>
        <div class="col-md-10 container-fluid cool">
            <div class="table-responsive">
                <table id="public-extension-table" class="display" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Extension</th>
                            <th>Department</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($extensions as $key=>$extension)
                    <tr>
                        <td>{{$extension->directory_name}}</td>
                        <td>{{$extension->directory_extension}}</td>
                        <td>{{$extension->department->department_name}}</td>
                    </tr>
                        @endforeach
                    </tbody>
                </table></div>
            </div>
        </div>
    </div>
    <!-- Scripts -->
    <script type="text/javascript" src="{{ asset('plugins/jquery-3.2.1.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('plugins/bootstrap/js/bootstrap.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('plugins/datatables/datatables.min.js')}}"></script>
   <script>
       $(function () {
           $('#public-extension-table').DataTable();
       });
   </script>
</body>
</html>
