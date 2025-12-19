<?php

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;
use Spatie\Permission\Middleware\RoleOrPermissionMiddleware;
use Subfission\Cas\Middleware\CASAuth;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withSchedule(function (Schedule $schedule) {
        $kuali_integration_time = env("KUALI_INTEGRATION_TIME","23:55");
        $last_day_of_month = date('t');
        $period_end = env("KUALI_INTEGRATION_TIME","23:45");
        $schedule->command('hr:synch')->dailyAt('21:00')->withoutOverlapping();
        $schedule->command('calllogs:getlogs')->everyTenMinutes()->withoutOverlapping();
        $schedule->command('kuali:generatefiles')->monthlyOn($last_day_of_month,$kuali_integration_time)->withoutOverlapping();
        $schedule->command('invoices:send')->monthlyOn($last_day_of_month,$period_end)->withoutOverlapping();
        $schedule->command('deptinvoices:send')->monthlyOn($last_day_of_month,$period_end)->withoutOverlapping();
    })
    ->withMiddleware(function (Middleware $middleware) {
            $middleware->alias([
                'cas.auth' => CASAuth::class,
                'role' => RoleMiddleware::class,
                'permission' => PermissionMiddleware::class,
                'role_or_permission' => RoleOrPermissionMiddleware::class,
                'LaravelEntrust'   => Shanmuga\LaravelEntrust\Facades\LaravelEntrustFacade::class,
                'Excel' => Maatwebsite\Excel\Facades\Excel::class,
            ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
