<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Controllers
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\NewsController;

/*
|--------------------------------------------------------------------------
| Employee Controllers
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Employee\DashboardController as EmployeeDashboardController;


/*
|--------------------------------------------------------------------------
| Public Website
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
})->name('home');


/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {


    /*
    |--------------------------------------------------------------------------
    | ADMIN
    |--------------------------------------------------------------------------
    */

    Route::prefix('admin')
        ->name('admin.')
        ->middleware('role:admin')
        ->group(function () {


            /*
            |--------------------------------------------------------------------------
            | Dashboard
            |--------------------------------------------------------------------------
            */

            Route::get('/dashboard', [
                AdminDashboardController::class,
                'index'
            ])->name('dashboard');


            /*
            |--------------------------------------------------------------------------
            | Members
            |--------------------------------------------------------------------------
            */

            Route::resource('users', UserController::class)
                ->middleware('permission:users.view');


            /*
            |--------------------------------------------------------------------------
            | Member Password
            |--------------------------------------------------------------------------
            */

            Route::put(
                '/users/{user}/password',
                [UserController::class, 'updatePassword']
            )
                ->name('users.password')
                ->middleware('permission:users.edit');


            /*
            |--------------------------------------------------------------------------
            | Member Activate
            |--------------------------------------------------------------------------
            */

            Route::put(
                '/users/{user}/activate',
                [UserController::class, 'activate']
            )
                ->name('users.activate')
                ->middleware('permission:users.edit');


            /*
            |--------------------------------------------------------------------------
            | Member Deactivate
            |--------------------------------------------------------------------------
            */

            Route::put(
                '/users/{user}/deactivate',
                [UserController::class, 'deactivate']
            )
                ->name('users.deactivate')
                ->middleware('permission:users.edit');


            /*
            |--------------------------------------------------------------------------
            | NEWS
            |--------------------------------------------------------------------------
            |
            | List + View
            | Permission: news.view
            |
            */

            Route::resource('news', NewsController::class)
                ->only([
                    'index',
                    'show',
                ])
                ->middleware('permission:news.view');


            /*
            |--------------------------------------------------------------------------
            | News Create
            |--------------------------------------------------------------------------
            |
            | Permission: news.create
            |
            */

            Route::resource('news', NewsController::class)
                ->only([
                    'create',
                    'store',
                ])
                ->middleware('permission:news.create');


            /*
            |--------------------------------------------------------------------------
            | News Edit
            |--------------------------------------------------------------------------
            |
            | Permission: news.edit
            |
            */

            Route::resource('news', NewsController::class)
                ->only([
                    'edit',
                    'update',
                ])
                ->middleware('permission:news.edit');


            /*
            |--------------------------------------------------------------------------
            | News Delete
            |--------------------------------------------------------------------------
            |
            | Permission: news.delete
            |
            */

            Route::delete(
                '/news/{news}',
                [NewsController::class, 'destroy']
            )
                ->name('news.destroy')
                ->middleware('permission:news.delete');


            /*
            |--------------------------------------------------------------------------
            | News Activate
            |--------------------------------------------------------------------------
            |
            | Permission: news.edit
            |
            */

            Route::put(
                '/news/{news}/activate',
                [NewsController::class, 'activate']
            )
                ->name('news.activate')
                ->middleware('permission:news.edit');


            /*
            |--------------------------------------------------------------------------
            | News Deactivate
            |--------------------------------------------------------------------------
            |
            | Permission: news.edit
            |
            */

            Route::put(
                '/news/{news}/deactivate',
                [NewsController::class, 'deactivate']
            )
                ->name('news.deactivate')
                ->middleware('permission:news.edit');


            /*
            |--------------------------------------------------------------------------
            | Activity Logs
            |--------------------------------------------------------------------------
            |
            | Permission: activity_logs.view
            |
            */

            Route::get('/activity-logs', [
                ActivityLogController::class,
                'index'
            ])
                ->name('activity-logs.index')
                ->middleware('permission:activity_logs.view');

        });


    /*
    |--------------------------------------------------------------------------
    | EMPLOYEE
    |--------------------------------------------------------------------------
    */

    Route::prefix('employee')
        ->name('employee.')
        ->middleware('role:employee')
        ->group(function () {


            /*
            |--------------------------------------------------------------------------
            | Dashboard
            |--------------------------------------------------------------------------
            */

            Route::get('/dashboard', [
                EmployeeDashboardController::class,
                'index'
            ])->name('dashboard');


            /*
            |--------------------------------------------------------------------------
            | Future Employee Modules
            |--------------------------------------------------------------------------
            |
            | News
            | Articles
            | Services
            | Projects
            | Media
            |
            */

        });

});


/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';