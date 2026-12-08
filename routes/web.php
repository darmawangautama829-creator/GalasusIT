<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\LoginController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\AdminProjectController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CompanyProfileController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\GalleryController;
use App\Models\GalasusIT;
use App\Models\User;

// HALAMAN PUBLIC
Route::get('/', fn () => view('page.home'));
Route::get('/profile', [MahasiswaController::class, 'index']);
Route::get('/project', [ProjectController::class, 'index'])->name('project.index');
Route::get('/project/{id}', [ProjectController::class, 'show'])->name('project.show');
Route::get('/about', fn () => view('page.about'));
Route::get('/mahasiswa', [MahasiswaController::class, 'index']);

// AUTHENTICATION
Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/actionlogin', [LoginController::class, 'ActionLogin'])->name('action.Login');
Route::post('/logout', [LoginController::class, 'ActionLogout'])->name('actionLogout');

// ADMIN (dilindungi middleware)
Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
Route::resource('articles', ArticleController::class)->except(['show']);
Route::resource('company-profiles', CompanyProfileController::class)
    ->parameters(['company-profiles' => 'companyProfile'])->except(['show']);
Route::resource('services', ServiceController::class)->except(['show']);
Route::resource('galleries', GalleryController::class)->except(['show']);
Route::get('/', function () {
        $totalUsers = User::count();
        $totalProjects = GalasusIT::count();
        $projectsActive = GalasusIT::where('status', 'Aktif')->count();
Route::get('/admin/projects/pdf', [ProjectController::class, 'exportPdf'])
    ->name('admin.projects.pdf');

        return view('admin.home', compact('totalUsers', 'totalProjects', 'projectsActive'));
    })->name('home');

    Route::get('/projects/export/pdf', [AdminProjectController::class, 'exportPdf'])
        ->name('projects.pdf');
    Route::get('/projects/{id}/export/pdf', [AdminProjectController::class, 'exportPdfById'])
        ->name('projects.pdfSingle');

    Route::resource('projects', AdminProjectController::class);
    Route::resource('users', AdminUserController::class)->except(['show'])
        ->names('user');
});
