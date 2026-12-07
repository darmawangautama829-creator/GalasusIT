// Tambahkan use statement controller di atas routes/web.php:
use App\\Http\\Controllers\\ArticleController;
use App\\Http\\Controllers\\CompanyProfileController;
use App\\Http\\Controllers\\ServiceController;
use App\\Http\\Controllers\\GalleryController;

// Tempatkan di dalam group Route::prefix('admin')->name('admin.')->middleware('admin')->group(...)
Route::resource('articles', ArticleController::class)->except(['show']);
Route::resource('company-profiles', CompanyProfileController::class)
    ->parameters(['company-profiles' => 'companyProfile'])->except(['show']);
Route::resource('services', ServiceController::class)->except(['show']);
Route::resource('galleries', GalleryController::class)->except(['show']);
