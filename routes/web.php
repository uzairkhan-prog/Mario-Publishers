<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\PortfolioController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ServicePageController;
use App\Http\Controllers\AboutPageController;
use App\Http\Controllers\BlogPageController;
use App\Http\Controllers\PortfolioPageController;
use App\Http\Controllers\ContactPageController;
use App\Http\Controllers\PrivacyPolicyController;
use App\Http\Controllers\TermsConditionsController;

// Route::get('/test', [HomeController::class, 'test'])->name('test');

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/about', [AboutPageController::class, 'index'])->name('about');

Route::get('/services', [ServicePageController::class, 'index'])->name('services');
Route::get('/service-{id}', [ServicePageController::class, 'show'])->name('service.show');

Route::get('/blogs', [BlogPageController::class, 'index'])->name('blogs');
Route::get('/blog-{id}', [BlogPageController::class, 'show'])->name('blog.show');

Route::get('/portfolio', [PortfolioPageController::class, 'index'])->name('portfolio');

Route::get('/contact', [ContactPageController::class, 'index'])->name('contact');
Route::post('/store-client', [ContactPageController::class, 'store'])->name('client.store');

Route::get('/privacy-policy', [PrivacyPolicyController::class, 'index'])->name('privacy-policy');
Route::get('/terms-conditions', [TermsConditionsController::class, 'index'])->name('terms-conditions');

Route::get('/clients/export-excel/{client}', [ClientController::class, 'exportExcel'])->name('clients.exportExcel');
Route::get('clients/{client}/download', [ClientController::class, 'downloadDocument'])->name('clients.download');
Route::post('/clients/delete-multiple', [ClientController::class, 'deleteMultiple'])->name('clients.deleteMultiple');
Route::get('/clients/export-selected', [ClientController::class, 'exportSelected'])->name('clients.exportSelected');
Route::get('/clients/export-all', [ClientController::class, 'exportAll'])->name('clients.exportAll');

Route::post('/services/delete-multiple', [ServiceController::class, 'deleteMultiple'])->name('services.deleteMultiple');
Route::post('/blogs/delete-multiple', [BlogController::class, 'deleteMultiple'])->name('blogs.deleteMultiple');
Route::post('/portfolios/delete-multiple', [PortfolioController::class, 'deleteMultiple'])->name('portfolios.deleteMultiple');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Admin Routes
Route::middleware('auth')->group(function () {
    Route::get('/admin/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/admin/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/admin/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/admin-login', [AdminController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin-login', [AdminController::class, 'login']);
Route::middleware(['auth'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    
    Route::resource('/admin/services', ServiceController::class); // For CRUD
    // Child Services
    Route::get('/admin/services/{id}/child-service', [ServiceController::class, 'allChilds'])
        ->name('services.allChilds');
    // Routes for child services CRUD
    Route::get('/admin/child-services/create/{parent_id}', [ServiceController::class, 'createChild'])->name('child-services.create');
    Route::post('/admin/child-services/store/{parent_id}', [ServiceController::class, 'storeChild'])->name('child-services.store');
    Route::get('/admin/child-services/edit/{id}', [ServiceController::class, 'editChild'])->name('child-services.edit');
    Route::put('/admin/child-services/update/{id}', [ServiceController::class, 'updateChild'])->name('child-services.update');

    Route::resource('/admin/blogs', BlogController::class); // For CRUD
    Route::resource('/admin/portfolios', PortfolioController::class); // For CRUD
    Route::resource('/admin/clients', ClientController::class); // For CRUD

    // Text Froala Editor
    Route::post('/upload_editor_image', [ServiceController::class, 'UploadEditorImage']);
    Route::post('/admin/clear-cache', [AdminController::class, 'clearCache'])->name('admin.clearCache');
});

Route::get('/sitemap.xml', function () {
    return response()->file(public_path('sitemap.xml'));
});

require __DIR__.'/auth.php';