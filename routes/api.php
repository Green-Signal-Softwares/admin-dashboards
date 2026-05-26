<?php

use App\Http\Controllers\Api\DashboardApiController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboards', [DashboardApiController::class, 'index']);
