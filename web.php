<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\CommunityController;
use App\Http\Controllers\TitleController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\TagController;

Route::resource('activities', ActivityController::class);
Route::resource('organizations', OrganizationController::class);
Route::resource('communities', CommunityController::class);
Route::resource('titles', TitleController::class);
Route::resource('staff', StaffController::class);
Route::resource('tag', TagController::class);
