<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DetailsController;
use App\Http\Controllers\SettingsController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ServayController;
use App\Livewire\Dashboard;
use App\Livewire\Responses;
use Illuminate\Support\Facades\Mail;
use App\Mail\Survey;

Route::middleware('submited')->group(function(){
    Route::get('/', [ServayController::class, "index"]);
    Route::get('/start-survey/{type}',[ServayController::class,"start"])->middleware('pass');
    Route::post('/start/{type}', [ServayController::class, "servay"])->name('survey.start')->middleware('pass');
    Route::post('/save/{type}', [ServayController::class, "store"])->name('survey.store')->middleware('pass');
    Route::get('users-survey',function(){
        return view('service');
    })->middleware('pass');
    Route::get('relatives-survey',function(){
        return view('relative');
    })->middleware('pass');
    Route::get('staffs-survey',function(){
        return view('staff');
    })->middleware('pass');
    Route::get('/auth-survey/{type}',[AuthController::class,"auth_survey"]);
    Route::post('/auth/{type}',[AuthController::class,"auth"])->name('auth.survey');
});

Route::get('/submited',[ServayController::class,"submitted"]);


Route::get('admin/login',[AuthController::class,"showLogin"])->name('login');
Route::post('/login', [AuthController::class, "login"])->name('auth.login');

Route::middleware('is_login')->group(function () {
    Route::get('/dashboard', Dashboard::class);
    Route::get('/mail-setting',[SettingsController::class,"getSettings"]);
    Route::post('/mail-setting',[SettingsController::class,"update"])->name('settings.update');
    Route::get('/responses/{type?}', Responses::class);
    Route::get('/response/{response}', DetailsController::class);
});

Route::get('/logout',[AuthController::class,"logout"]);