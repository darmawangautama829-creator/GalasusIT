<?php

use Illuminate\Support\Facades\Route;
use App\Models\User;
use App\Models\GalasusIT;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\AdminProjectController;
use App\Http\Controllers\Api\UserController as ApiUserController;
use App\Http\Controllers\UserController;

// ==============================
// HALAMAN PUBLIC
// ==============================

Route::get('/', function () {
    return view('page.home');
});

Route::get('/profile', [MahasiswaController::class, 'index']);
Route::get('/admin/users', [ApiUserController::class, 'index'])
    ->name('admin.user.index');

Route::get('/project', [ProjectController::class, 'index'])
    ->name('project.index');

Route::get('/project/{id}', [ProjectController::class, 'show'])
    ->name('project.show');

Route::get('/about', function () {
    return view('page.about');
});

Route::get('/mahasiswa', [MahasiswaController::class, 'index']);

// ==============================
// AUTHENTICATION
// ==============================

Route::get('/login', [LoginController::class, 'index'])
    ->name('login');

Route::post('/actionlogin', [LoginController::class, 'ActionLogin'])
    ->name('action.Login');

Route::post('/logout', [LoginController::class, 'ActionLogout'])
    ->name('actionLogout');

// ==============================
// ADMINISTRATOR
// ==============================

Route::prefix('admin')
    ->name('admin.')
    ->middleware('admin')
    ->group(function () {

        // Dashboard
        Route::get('/', function () {

            $totalUsers = User::count();
            $totalProjects = GalasusIT::count();

            return view('admin.home', compact(
                'totalUsers',
                'totalProjects'
            ));

        })->name('home');

        // Export PDF
        Route::get('/projects/export/pdf',
            [AdminProjectController::class, 'exportPdf']
        )->name('projects.exportPdf');

        Route::get('/projects/{id}/export/pdf',
            [AdminProjectController::class, 'exportPdfById']
        )->name('projects.exportPdfById');

        // CRUD Project
        Route::resource('projects', AdminProjectController::class);
    });
