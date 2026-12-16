<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PeminjamanController;

Route::get('/Apipenjualan', [PenjualanController::class, 'listData']);
Route::controller(PeminjamanController::class)->group(function () {
    Route::get('/inner',  'innerJson');
    Route::get('/left',   'leftJson');
    Route::get('/right',  'rightJson');
    Route::get('/aktif',  'aktifJson');
    Route::get('/jumlah', 'jumlahJson');
});