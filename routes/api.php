<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EnrichPdfsController;

Route::post('/enrich-pdfs', [EnrichPdfsController::class, 'store']);