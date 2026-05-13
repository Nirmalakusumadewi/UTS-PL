<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardAdminController;
use App\Http\Controllers\Admin\LansiaController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Petugas\DashboardPetugasController;
use App\Http\Controllers\Petugas\LansiaPetugasController;


/*
|--------------------------------------------------------------------------
| HOME
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect('/login');
});

Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);
/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout']);

/*
|--------------------------------------------------------------------------
| ADMIN DASHBOARD
|--------------------------------------------------------------------------
*/
Route::get('/admin', [DashboardAdminController::class, 'index']);

/*
|--------------------------------------------------------------------------
| ADMIN LANSIA
|--------------------------------------------------------------------------
*/
Route::get('/admin/lansia', [LansiaController::class, 'index']);
Route::get('/admin/lansia/create', [LansiaController::class, 'create']);
Route::post('/admin/lansia', [LansiaController::class, 'store']);

Route::get('/admin/lansia/{id}', [LansiaController::class, 'show']);
Route::get('/admin/lansia/{id}/edit', [LansiaController::class, 'edit']);
Route::put('/admin/lansia/{id}', [LansiaController::class, 'update']);
Route::delete('/admin/lansia/{id}', [LansiaController::class, 'destroy']);

Route::post('/admin/lansia/{id}/verifikasi', [LansiaController::class, 'verifikasi']);
Route::post('/admin/lansia/{id}/tolak', [LansiaController::class, 'tolak']);

/*
|--------------------------------------------------------------------------
| ADMIN PENGGUNA
|--------------------------------------------------------------------------
*/
Route::get('/admin/pengguna', [UserController::class, 'index']);
Route::get('/admin/pengguna/create', [UserController::class, 'create']);
Route::post('/admin/pengguna', [UserController::class, 'store']);

Route::get('/admin/pengguna/{id}/edit', [UserController::class, 'edit']);
Route::put('/admin/pengguna/{id}', [UserController::class, 'update']);
Route::delete('/admin/pengguna/{id}', [UserController::class, 'destroy']);
Route::get('/admin/roles', function () {
    return view('admin.roles.index'); // atau sementara test dulu
});

/*
|--------------------------------------------------------------------------
| PETUGAS
|--------------------------------------------------------------------------
*/
Route::get('/petugas', function () {
    return "Halaman Petugas";
});
Route::get('/petugas', [DashboardPetugasController::class, 'index']);
Route::get('/petugas/lansia', [LansiaPetugasController::class, 'index']);
