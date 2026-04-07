<?php

use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\FormSubmissionController;
use App\Models\Form;
use Illuminate\Support\Facades\Route;

Route::get('/users', [UserController::class, 'index']);

Route::post('/forms/{form}/submit', [FormSubmissionController::class, 'store']);
