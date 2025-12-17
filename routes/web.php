<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BidController;
use App\Http\Controllers\FreelancerController;
use App\Http\Controllers\JoblistController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;


Route::get('/',[LoginController::class, 'index']);
Route::post('login',[LoginController::class, 'login'])->name('login');
Route::get('logout',[LoginController::class, 'logout']);


Route::middleware(['auth', 'role:Admin,Client'])->group(function(){
    Route::resource('joblist', JoblistController::class);
    Route::get('getLocation', [JoblistController::class, 'getLocation'])->name('getLocation');
    Route::get('softdeleted', [JoblistController::class, 'softDeleted'])->name('softdeleted');
    Route::get('joblist/{id}/joblist_restore', [JoblistController::class, 'restore'])->name('joblist_restore');
    Route::Delete('joblist/{id}/joblist_forcedelete', [JoblistController::class, 'forceDelete'])->name('joblist_forcedelete');

    Route::get('filterData',[JoblistController::class, 'filterData'])->name('filterData');
    Route::get('joblist/{joblist}/getBidList',[JoblistController::class, 'getBidList'])->name('getBidList');

    Route::post('assignJob',[ProjectController::class, 'assignJob'])->name('assignJob');

});
Route::middleware(['auth', 'role:Admin,Client,Freelancer'])->group(function(){
    Route::resource('bid', BidController::class);
});
Route::middleware(['auth', 'role:Admin,Client,Freelancer'])->group(function(){
    Route::get('joblist_export',[JoblistController::class, 'joblistExport'])->name('joblist_export');
    Route::post('joblist_import',[JoblistController::class, 'joblistImport'])->name('joblist_import');
});

Route::middleware(['auth', 'role:Admin,Freelancer'])->group(function(){
    Route::get('getJobDetails',[JoblistController::class, 'getJobDetails'])->name('getJobDetails');
    Route::get('freelancerIndex', [FreelancerController::class, 'index'])->name('freelancerIndex');
    Route::get('bidHistory/{id}', [FreelancerController::class, 'bidHistory'])->name('bidHistory');
    Route::get('revenue/{id}', [FreelancerController::class, 'revenue'])->name('revenue');
    Route::get('earning/{id}', [FreelancerController::class, 'earning'])->name('earning');

});
