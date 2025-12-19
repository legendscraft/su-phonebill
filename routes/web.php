<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PhonebillController;
use App\Http\Controllers\PublicDirectoryController;
use App\Http\Controllers\DepartmentsController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PinProcessingController;
use App\Http\Controllers\TelephoneExtensionsController;
use App\Http\Controllers\CountriesController;
use App\Http\Controllers\CallingRateController;
use App\Http\Controllers\InvoiceReceiverController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\ServiceProviderController;
use App\Http\Controllers\UserLogsController;


// Public Phone Directory
Route::resource('directory', PublicDirectoryController::class);

//Route::get('/login', fn () => dump(6886))->name('login');
Route::redirect('/login', env('CAS_LOGIN_URL', '/'))
    ->middleware('guest')
    ->name('login');

Route::middleware('cas.auth')->group(function () {
    Route::resource('/', PhonebillController::class);
    Route::get('/logout', [PhonebillController::class, 'logout']);
    Route::get('/dispin', [PhonebillController::class, 'disablePinlessAccounts']);

    Route::group(['middleware' => ['auth']], function () {
        Route::group(['middleware' => ['role:ADMIN']], function () {
            Route::resource('departments', DepartmentsController::class );
            Route::resource('users', UserController::class);
            Route::resource('pins', PinProcessingController::class);
            Route::resource('extensions', TelephoneExtensionsController::class);
            Route::resource('countries', CountriesController::class);
            Route::resource('callingrates', CallingRateController::class);
            Route::resource('invoice-receivers', InvoiceReceiverController::class);
            Route::resource('dinvoices', InvoiceController::class);
            Route::resource('sinvoices', InvoiceController::class);
            Route::resource('service-providers', ServiceProviderController::class);
//            Route::put('/logs/{id}', [UserLogsController::class, 'update'])->name('logs.update');
            Route::get('dinvoices/download/{deptid}/{startDate}/{endDate}', [InvoiceController::class, 'download_department_invoice']);
            Route::get('sinvoices/download/{userid}/{startDate}/{endDate}', [InvoiceController::class, 'download_user_invoice']);
        });

        Route::group(['middleware' => ['role:MANAGER']], function () {
            Route::resource('dlogs', UserLogsController::class);
            Route::get('dlogs', [UserLogsController::class, 'index'])->name('dlogs');
            Route::resource('ddinvoices', InvoiceController::class);
            Route::resource('dsinvoices', InvoiceController::class);
            Route::get('ddinvoices/download/{deptid}/{startDate}/{endDate}', [InvoiceController::class, 'download_department_invoice']);
            Route::get('dsinvoices/download/{userid}/{startDate}/{endDate}', [InvoiceController::class, 'download_user_invoice']);
        });

        Route::group(['middleware' => ['role:USER|MANAGER']], function () {
            Route::resource('logs', UserLogsController::class);
            Route::get('logs', [UserLogsController::class, 'index'])->name('logs');
            Route::resource('pins', PinProcessingController::class);
            Route::resource('uinvoices', InvoiceController::class);
        });
    });
});



