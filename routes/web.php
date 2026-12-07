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

Route::view('/office-head/dashboard', 'office-head.dashboard')->name('office-head.dashboard');

Route::view('/office-head/directories', 'office-head.directories')->name('office-head.directories');

Route::view('/office-head/staff-competencies', 'office-head.staff-competencies')->name('office-head.staff-competencies');

Route::view('/office-head/partners', 'office-head.partners')->name('office-head.partners');

Route::view('/office-head/trainings', 'office-head.trainings')->name('office-head.trainings');

Route::view('/office-head/evaluations', 'office-head.evaluations')->name('office-head.evaluations');

Route::view('/office-head/my-competencies', 'office-head.my-competencies')->name('office-head.my-competencies');

Route::view('/office-head/reports', 'office-head.reports')->name('office-head.reports');

Route::view('/office-head/profile', 'office-head.profile')->name('office-head.profile');

Route::redirect('/unit-director', '/unit-director/dashboard');

Route::view('/unit-director/dashboard', 'unit-director.dashboard')->name('unit-director.dashboard');

Route::view('/unit-director/directories', 'unit-director.directories')->name('unit-director.directories');

Route::view('/unit-director/partners', 'unit-director.partners')->name('unit-director.partners');

Route::view('/unit-director/pending-approvals', 'unit-director.pending-approvals')->name('unit-director.pending-approvals');

Route::view('/unit-director/trainings', 'unit-director.trainings')->name('unit-director.trainings');

Route::view('/unit-director/evaluations', 'unit-director.evaluations')->name('unit-director.evaluations');

Route::view('/unit-director/training-assignments', 'unit-director.training-assignments')->name('unit-director.training-assignments');

Route::view('/unit-director/find-staff-competency', 'unit-director.find-staff-competency')->name('unit-director.find-staff-competency');

Route::redirect('/unit-director/catalogs', '/unit-director/catalogs/training-categories')->name('unit-director.catalogs');

Route::view('/unit-director/catalogs/training-categories', 'unit-director.catalogs', ['section' => 'training-categories'])->name('unit-director.catalogs.training-categories');

Route::view('/unit-director/catalogs/knowledge-categories', 'unit-director.catalogs', ['section' => 'knowledge-categories'])->name('unit-director.catalogs.knowledge-categories');

Route::view('/unit-director/catalogs/competencies', 'unit-director.catalogs', ['section' => 'competencies'])->name('unit-director.catalogs.competencies');

Route::view('/unit-director/profile', 'unit-director.profile')->name('unit-director.profile');

Route::view('/unit-director/reports', 'unit-director.reports')->name('unit-director.reports');
