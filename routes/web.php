<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AssignmentController;

Route::get('/delete', [AssignmentController::class, 'delete']);
Route::get('/', [AssignmentController::class, 'show']);
