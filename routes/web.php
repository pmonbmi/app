<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/not-found', function () {
    return view('not-found');
})->name('not-found');
Route::get('/auth', function () {
    return view('auth');
})->name('auth');
Route::get('/status/{id}', function () {
    return view('status');
})->name('status');

Route::get('{any}', function () {
    if (auth()->user()) {
        $blacklist = [];
        // whitelist url if role is admin
        if (auth()->user()->role == 'project_manager') {
            $blacklist = [
                'projects/settingcolumn/1',
                'projects/settingcolumn/2',
                'projects/settingcolumn/3',
                'projects/settingcolumn/4',
            ];
        } else if (auth()->user()->role == 'management' || auth()->user()->role == 'finance') {
            if (auth()->user()->role == 'management') {
                $whitelist = [
                    '/',
                    'projectsstatus',
                    'acceptance',
                    'achievement',
                ];
            }else if (auth()->user()->role == 'finance') {
                $whitelist = [
                    '/',
                    'projectsstatus',
                ];
            }
            if (in_array(request()->path(), $whitelist)) {
                return view('app');
            }else{
                return redirect()->route('not-found');
            }
        }

        if (!empty($blacklist)) {
            if (in_array(request()->path(), $blacklist)) {
                return redirect()->route('not-found');
            }
        }
    }
    return view('app');
})->where('any', '.*');
