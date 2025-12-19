 $(function() {
    var user_api_token = $('#user_api_token').val();
    var APP_URL = $('#APP_URL').val();


    $( ".select2" ).select2();

    $('input[name="profile_daterange"]').daterangepicker({locale: {
        format: 'DD/MM/YYYY'
    }});

    $('input[name="sinvoice_daterange"]').daterangepicker({locale: {
        format: 'DD/MM/YYYY'
    }});

    $('input[name="dinvoice_daterange"]').daterangepicker({locale: {
        format: 'DD/MM/YYYY'
    }});



    function formatToMysqlDate(strDate){
    //YYYY-MM-DD
    var  arrstrDate = strDate.trim().split("/");
    var ymd =arrstrDate[2]+"-"+arrstrDate[1]+"-"+arrstrDate[0]
    return ymd;
}



$("#department_kuali_chart_account_code").change(function(){
    var chartCode = $(this).val();
    if(chartCode != undefined){
        $.get(APP_URL+"/api/accountsinchart/"+chartCode+"?api_token="+user_api_token, function( data ) {
           $.each(data, function(i, value) {
              $('#department_kuali_account').append($('<option>').text(value.accountNumber +" ("+value.accountName+")").attr('value', value.accountNumber));
          });
       });

        $.get(APP_URL+"/api/objectsinchart/"+chartCode+"?api_token="+user_api_token, function( data ) {
          $.each(data, function(i, value) {
           $('#department_kuali_object_code').append($('<option>').text(value.objectCode +" ("+value.objectCodeName+")").attr('value', value.objectCode));
       });
      });
    }
});
$('#tbl-invoice-receivers').DataTable();
$('#extension-table').DataTable({
    processing: true,
    serverSide: true,
    ajax: 'api/listdirectory?api_token='+user_api_token,
    columns: [
    {data:'directory_id',name:'directory_id'},
    {data:'directory_name',name:'directory_name'},
    {data:'department.department_name',name:'department.department_name'},
    {data:'directory_extension',name:'directory_extension'},
    {data: 'action', name: 'action', orderable: false, searchable: false}
    ]
});

$('#departments-table').DataTable({
    processing: true,
    serverSide: true,
    ajax: 'api/listdepartments?api_token='+user_api_token,
    columns: [
    {data:'department_id'},
    {data:'department_short_name'},
    {data:'department_name',name:'department_name'},
    {data:'department_kuali_chart_account_code'},
    {data:'department_kuali_account'},
    {data:'department_kuali_object_code'},
    {data: 'action', name: 'action', orderable: false, searchable: false}
    ]
});

$('#country-table').DataTable({
    processing: true,
    serverSide: true,
    ajax: 'api/listcountries?api_token='+user_api_token,
    columns: [
    {data:'country_id'},
    {data:'country_name'},
    {data:'country_abbr'},
    {data:'country_tel_code',name:"country_tel_code"},
    {data:'su_tel_prefix',name:"su_tel_prefix"},
    {data: 'flag', name: 'flag', orderable: false, searchable: false},
    {data: 'action', name: 'action', orderable: false, searchable: false}
    ]
});


$('#users-table').DataTable({
    processing: true,
    serverSide: true,
    ajax: "api/listusers?api_token="+user_api_token,
    columns: [
    {data:'id', name:'id'},
    {data:'staff_number',name:'staff_number'},
    {data:'name',name:'name'},
    {data:'department.department_name',name:'department.department_name'},
    {data: 'action', name: 'action', orderable: false, searchable: false}
    ]
});

/*Start Department logs*/

/*End Department logs*/


function getExpenditure(url){
    $.get(url+"?api_token="+user_api_token, function( data ) {
        $("#expeture_msg").text(data.period);
        $("#expeture_amt").text(data.amt);
    });
}

$('.form-daterangepicker').on('submit',function(event){
    event.preventDefault() ;
    var profile_daterange = $('#profile_daterange').val();
    var mdates = profile_daterange.split("-");
    if ($('#selected_user_id').length ){
     var user_id = $('#selected_user_id').val();
     var url = APP_URL+"/api/listuserlogs/"+user_id+"/"+formatToMysqlDate(mdates[0])+"/"+formatToMysqlDate(mdates[1])+"?api_token="+user_api_token;
     var table = $('#calllogs-table').DataTable();
     table.ajax.url(url).load();
     getExpenditure(APP_URL+"/api/api_user_expenditure/"+user_id+"/"+formatToMysqlDate(mdates[0])+"/"+formatToMysqlDate(mdates[1]));
 }


 if ($('#selected_department_id').length ){
     var dept_id = $('#selected_department_id').val();
     var url = APP_URL+"/api/listdeptlogs/"+dept_id+"/"+formatToMysqlDate(mdates[0])+"/"+formatToMysqlDate(mdates[1])+"?api_token="+user_api_token;
     var table = $('#dept-calllogs-table').DataTable();
     table.ajax.url(url).load();
     getExpenditure(APP_URL+"/api/api_dept_expenditure/"+dept_id+"/"+formatToMysqlDate(mdates[0])+"/"+formatToMysqlDate(mdates[1]));
 }



});

if ($('#selected_department_id').length ){
    var dept_id = $('#selected_department_id').val();
    populate_calllogs_table(APP_URL+"/api/listdeptlogs/"+dept_id);

    var profile_daterange = $('#profile_daterange').val();
    var mdates = profile_daterange.split("-");
    getExpenditure(APP_URL+"/api/api_dept_expenditure/"+dept_id+"/"+formatToMysqlDate(mdates[0])+"/"+formatToMysqlDate(mdates[1]));
}

if ($('#selected_user_id').length ){
    var user_id = $('#selected_user_id').val();
     populate_calllogs_table(APP_URL+"/api/listuserlogs/"+user_id);

    var profile_daterange = $('#profile_daterange').val();
    var mdates = profile_daterange.split("-");
    getExpenditure(APP_URL+"/api/api_user_expenditure/"+user_id+"/"+formatToMysqlDate(mdates[0])+"/"+formatToMysqlDate(mdates[1]));
}

function populate_calllogs_table(uri) {
    if ($('#selected_user_id').length ){
      $('#calllogs-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: uri+"?api_token="+user_api_token,
        columns: [
        {data:'DT_Row_Index', name:'DT_Row_Index', orderable: false, searchable: false},
        {data:'phonebill_log_calldate',name:'phonebill_log_calldate'},
        {data:'phonebill_log_src',name:'phonebill_log_src'},
        {data:'phonebill_log_dst',name:'phonebill_log_dst'},
        {data:'phonebill_log_local_or_intl',name:'phonebill_log_local_or_intl'},
        {data:'phonebill_log_duration',name:'phonebill_log_duration'},
        {data:'phonebill_log_cost',name:'phonebill_log_cost'},
        {data:'serviceprovider.service_provider_name',name:'serviceprovider.service_provider_name'},
        ]
    });
  }

  if ($('#selected_department_id').length ){
    $('#dept-calllogs-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: uri+"?api_token="+user_api_token,
        columns: [
        {data:'name',name:'user.name'},
        {data:'phonebill_log_calldate',name:'phonebill_logs.phonebill_log_calldate'},
        {data:'phonebill_log_src',name:'phonebill_logs.phonebill_log_src'},
        {data:'phonebill_log_dst',name:'phonebill_logs.phonebill_log_dst'},
        {data:'phonebill_log_duration',name:'phonebill_logs.phonebill_log_duration'},
        {data:'phonebill_log_cost',name:'phonebill_logs.phonebill_log_cost'}
        ]
    });

  }
}


$('#callingrates-table').DataTable({
    processing: true,
    serverSide: true,
    ajax: 'api/listcallingrates?api_token='+user_api_token,
    columns: [
    {data:'country.country_name',name:'country.country_name'},
    {data:'service_provider.service_provider_name',name:'service_provider.service_provider_name'},
    {data:'calling_rate_peak',name:'calling_rate_peak'},
    {data:'calling_rate_offpeak',name:'calling_rate_offpeak'},
    {data: 'action', name: 'action', orderable: false, searchable: false}
    ]
});



function getRandomColor() {
    var letters = '0123456789ABCDEF'.split('');
    var color = '#';
    for (var i = 0; i < 6; i++ ) {
        color += letters[Math.floor(Math.random() * 16)];
    }
    return color;
}

if ($('#userTrendChart').length ){
    var dataset = JSON.parse($('input[name="user_trends"]').val());
    new Chart(document.getElementById("userTrendChart"), {
      type: 'line',
      data: {
        labels: dataset.labels,
        datasets: dataset.data
    },
    options: {
        title: {
          display: true,
          text: 'User Monthly Trends'
      }
  }
});
}


if ($('#departmentTrendChart').length ){
    var dataset = JSON.parse($('input[name="department_trends"]').val());
    new Chart(document.getElementById("departmentTrendChart"), {
      type: 'line',
      data: {
        labels: dataset.labels,
        datasets: dataset.data
    },
    options: {
        title: {
          display: true,
          text: 'Department Monthly Trends'
      }
  }
});
}



if ($('#providerTrendChart').length ){
    var dataset = JSON.parse($('input[name="provider_trends"]').val());

    new Chart(document.getElementById("providerTrendChart"), {
      type: 'line',
      data: {
        labels: ["JAN","FEB","MAR","APRIL","MAY","JUN","JUL","AUG","SEP","OCT","NOV","DEC"],
        datasets: dataset
    },
    options: {
        title: {
          display: true,
          text: 'Provider Monthly Trends'
      }
  }
});
}

if ($('#providerShareChart').length ){
    var res = JSON.parse($('input[name="provider_shares"]').val());
    var labels = [];
    var datas = [];
    var backgroundcolors = ["#009900","#FF0000","#001299"];

    for (var i = 0; i < res.length; i++) {
        labels.push(res[i].serviceprovider.service_provider_name);
        datas.push(res[i].provider_share);
    }
    var ctx = document.getElementById("providerShareChart").getContext('2d');
    var myDoughnutChart = new Chart(ctx, {
        type: 'pie',
        data: {
            label: 'Annual Provider Share',
            labels: labels,
            datasets: [{
                data: datas,
                backgroundColor: backgroundcolors
            }],
        },
        options:{
            legend:{
                position:'bottom'
            }
        },
        title: {
            display: true,
            text: 'Annual Provider Share'
        }

    });

}


if ($('#topTenDeptsChart').length ){
    var res = JSON.parse($('input[name="top_ten_depts"]').val());
    var labels = [];
    var datas = [];

    for (var i = 0; i < res.length; i++) {
        labels.push(res[i].department.department_short_name);
        datas.push(res[i].phonebill_log_cost);
    }

    var topTenDeptsChartData = {
        labels: labels,
        datasets: [{
            label: 'Ksh',
            backgroundColor: getRandomColor(),
            borderWidth: 1,
            data: datas
        }]

    };

    var ctx = document.getElementById("topTenDeptsChart").getContext('2d');
    var myBar = new Chart(ctx, {
        type: 'bar',
        data: topTenDeptsChartData,
        options: {
            responsive: true,
            legend: {
                display:false,
                position: 'bottom',
            },
            title: {
                display: true,
                text: 'Top 10 Departments last 30 days'
            }
        }
    });
}




if ($('#topTenUsersChart').length ){
   var labels = [];
   var datas = [];
   var res = JSON.parse($('input[name="top_ten_users"]').val());
   for (var i = 0; i < res.length; i++) {
    labels.push(res[i].user.name);
    datas.push(res[i].phonebill_log_cost);
}
var topTenUsersChartData = {
    labels: labels,
    datasets: [{
        label: 'Ksh',
        backgroundColor: getRandomColor(),
        borderWidth: 1,
        data: datas
    }]

};

var ctx = document.getElementById("topTenUsersChart").getContext('2d');
var myBar = new Chart(ctx, {
    type: 'bar',
    data: topTenUsersChartData,
    options: {
        responsive: true,
        legend: {
            display:false,
            position: 'bottom',
        },
        title: {
            display: true,
            text: 'Top 10 Users last 30 days'
        }
    }
});

}


});
