<?php

use App\Http\Controllers\CallingRateController;
use App\Http\Controllers\CallLogsController;
use App\Http\Controllers\CountriesController;
use App\Http\Controllers\DepartmentsController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\TelephoneExtensionsController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::group(['middleware' => ['auth:api']], function () {
    Route::get('listusers', [UserController::class, 'list_users_api']);
    Route::get('listdepartments', [DepartmentsController::class, 'list_departments_api']);
    Route::get('listdirectory', [TelephoneExtensionsController::class, 'list_directory_api']);
    Route::get('accountsinchart/{chartcode}', [DepartmentsController::class, 'get_all_accounts_in_chart']);
    Route::get('objectsinchart/{chartcode}', [DepartmentsController::class, 'get_all_object_codes_in_chart']);
    Route::get('listuserlogs/{userid}', [CallLogsController::class, 'list_user_logs_api']);
    Route::get('listuserlogs/{userid}/{startDate}/{endDate}', [CallLogsController::class, 'list_user_logs_api']);
    Route::get('api_user_expenditure/{userid}/{startDate}/{endDate}', [CallLogsController::class, 'get_user_expenditure']);
    Route::get('listcountries', [CountriesController::class, 'list_countries_api']);
    Route::get('listcallingrates', [CallingRateController::class, 'list_callingrates_api']);
    Route::get('listdeptlogs/{deptid}', [CallLogsController::class, 'list_department_logs_api']);
    Route::get('api_dept_expenditure/{userid}/{startDate}/{endDate}', [CallLogsController::class, 'get_department_expenditure']);
    Route::get('listdeptlogs/{deptid}/{startDate}/{endDate}', [CallLogsController::class, 'list_department_logs_api']);
    Route::get('getuserinvoice/{userid}', [InvoiceController::class, 'api_get_userinvoice']);
    Route::get('getdeptinvoice/{deptId}', [InvoiceController::class, 'api_get_deptinvoice']);
});
