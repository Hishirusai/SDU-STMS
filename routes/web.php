<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::post('/logout', function (Request $request) {
    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login');
})->name('logout');

Route::view('/login', 'auth.login')->name('login');

Route::view('/register', 'auth.register')->name('register');

Route::view('/staff/dashboard', 'staff.dashboard')->name('staff.dashboard');

Route::view('/staff/my-trainings', 'staff.my-trainings')->name('staff.my-trainings');

Route::view('/staff/my-evaluations', 'staff.my-evaluations')->name('staff.my-evaluations');

Route::view('/staff/my-competencies', 'staff.my-competencies')->name('staff.my-competencies');

Route::view('/staff/reports', 'staff.reports')->name('staff.reports');

Route::view('/staff/profile', 'staff.profile')->name('staff.profile');