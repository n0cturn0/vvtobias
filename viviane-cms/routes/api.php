<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\SiteConfigController;

Route::get('/site-config', [SiteConfigController::class, 'index']);
