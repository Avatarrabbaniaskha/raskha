<?php

use Illuminate\Support\Facades\Route;

Route::get('/login', function () {
    return view('auth.login');
});
Route::get('/register', function () {
    return view('auth.register');
});
Route::get('/admin/login', function () {
    return view('admin.login');
});
use App\Http\Controllers\AuthController;

Route::get('/login', [AuthController::class, 'loginForm']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/dashboard', function () {
    if (!session('user')) {
        return redirect('/login');
    }
    return view('dashboard.index');
});
use App\Http\Controllers\AdminAuthController;

Route::get('/admin/login', [AdminAuthController::class, 'loginForm']);
Route::post('/admin/login', [AdminAuthController::class, 'login']);

Route::get('/admin/dashboard', function () {
    if (!session('admin')) {
        return redirect('/admin/login');
    }
    return view('admin.dashboard');
});
use Illuminate\Http\Request;

Route::get('/petugas/login', function () {
    return view('petugas.login');
})->name('petugas.login');

Route::post('/petugas/login', function (Request $request) {

    if (
        $request->username === 'petugas' &&
        $request->password === 'petugas123'
    ) {
        session(['petugas_login' => true]);
        return redirect('/petugas/dashboard');
    }

    return back();
})->name('petugas.login.process');


Route::get('/admin/logout', [AdminAuthController::class, 'logout']);


Route::get('/logout', [AuthController::class, 'logout']);
Route::get('/petugas/dashboard', function () {
    if (!session('petugas_login')) {
        return redirect('/petugas/login');
    }
    return view('petugas.dashboard');
});

Route::get('/petugas/logout', function () {
    session()->forget('petugas_login');
    return redirect('/petugas/login');
});

/*
|--------------------------------------------------------------------------
| LOGIN PETUGAS
|--------------------------------------------------------------------------
*/

Route::get('/petugas/login', function () {
    return view('petugas.login');
})->name('petugas.login');

Route::post('/petugas/login', function (Request $request) {

    // akun default petugas
    if (
        $request->username === 'petugas' &&
        $request->password === 'petugas123'
    ) {
        session(['petugas_login' => true]);
        return redirect('/petugas/dashboard');
    }

    return back()->with('error', 'Username atau Password salah');
})->name('petugas.login.process');


/*
|--------------------------------------------------------------------------
| DASHBOARD PETUGAS
|--------------------------------------------------------------------------
*/

Route::get('/petugas/dashboard', function () {

    if (!session('petugas_login')) {
        return redirect('/petugas/login');
    }

    return view('petugas.dashboard');
});


/*
|--------------------------------------------------------------------------
| LOGOUT PETUGAS
|--------------------------------------------------------------------------
*/

Route::get('/petugas/logout', function () {
    session()->forget('petugas_login');
    return redirect('/petugas/login');
});




Route::get('/', function () {
    return view('welcome');
});
