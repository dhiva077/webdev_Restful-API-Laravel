<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\MemberController;


Route::apiResource('members', MemberController::class);
Route::apiResource('books', BookController::class);
