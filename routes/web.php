<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\UmkmFormFieldController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\EventFormController;
use App\Http\Controllers\Admin\EventFormController as AdminEventFormController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AgendaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\Admin\LandingContentController;
use App\Http\Controllers\PublicEventController;
use App\Http\Controllers\PublicUmkmController;
use App\Http\Controllers\KomunitasController;
use App\Http\Controllers\PublicKomunitasController;
use App\Http\Controllers\SubsektorController;
use App\Http\Controllers\UmkmController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('home');
Route::get('/profil-komite', [LandingController::class, 'profil'])->name('profil.index');
Route::get('/program', [LandingController::class, 'program'])->name('program.index');
Route::get('/program/go-ekraf', [LandingController::class, 'goEkraf'])->name('program.go-ekraf');
Route::get('/program/nak-badung-creative-talks', [LandingController::class, 'nakBadungCreativeTalks'])->name('program.nak-badung-creative-talks');
Route::get('/ekosistem/pelaku-ekraf', [LandingController::class, 'pelakuEkraf'])->name('ekosistem.pelaku');
Route::get('/subsektor/{slug}', [SubsektorController::class, 'show'])->name('subsektor.show');
Route::get('/ekosistem/komunitas-ekraf', [LandingController::class, 'komunitasEkraf'])->name('ekosistem.komunitas');
Route::get('/komunitas/{slug}', [KomunitasController::class, 'show'])->name('komunitas.show');
Route::post('/komunitas/daftar', [PublicKomunitasController::class, 'store'])->middleware('throttle:20,1')->name('komunitas.daftar');

// Halaman Artikel & Berita Publik (LIFO + Pagination)
Route::get('/artikel', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/artikel/{article:slug}', [ArticleController::class, 'show'])->name('articles.show');

// Halaman detail kegiatan publik (detail, ketentuan UMKM, peserta, dan pendaftaran tanpa login)
Route::get('/event/{agenda}', [PublicEventController::class, 'show'])->name('events.show');

// Form pendaftaran UMKM di landing page
Route::post('/umkm/daftar', [PublicUmkmController::class, 'store'])->middleware('throttle:20,1')->name('umkm.daftar');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');

Route::middleware('guest')->group(function () {
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])->middleware('throttle:10,1');

    Route::get('/lupa-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/lupa-password', [AuthController::class, 'lookupAccount'])->middleware('throttle:5,1')->name('password.lookup');
    Route::get('/atur-password-baru', [AuthController::class, 'showResetForm'])->name('password.reset.form');
    Route::post('/atur-password-baru', [AuthController::class, 'resetPasswordStore'])->middleware('throttle:5,1')->name('password.reset.store');
});

Route::get('/event-forms/{eventForm}', [EventFormController::class, 'show'])->name('event-forms.show');
Route::post('/event-forms/{eventForm}', [EventFormController::class, 'store'])->middleware('throttle:20,1')->name('event-forms.store');
Route::get('/event-submissions/{submission}/success', [EventFormController::class, 'success'])->name('event-forms.success');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/profil', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');

    Route::middleware('admin')->prefix('admin/events')->name('admin.events.')->group(function () {
        Route::get('/', [AdminEventController::class, 'index'])->name('index');
        Route::get('/create', [AdminEventController::class, 'create'])->name('create');
        Route::post('/', [AdminEventController::class, 'store'])->name('store');
        Route::get('/{agenda}/edit', [AdminEventController::class, 'edit'])->name('edit');
        Route::put('/{agenda}', [AdminEventController::class, 'update'])->name('update');
        Route::delete('/{agenda}', [AdminEventController::class, 'destroy'])->name('destroy');
    });

    Route::middleware('admin')->prefix('admin/event-forms')->name('admin.event-forms.')->group(function () {
        Route::get('/', [AdminEventFormController::class, 'index'])->name('index');
        Route::get('/create', [AdminEventFormController::class, 'create'])->name('create');
        Route::post('/', [AdminEventFormController::class, 'store'])->name('store');
        Route::get('/{eventForm}', [AdminEventFormController::class, 'show'])->name('show');
        Route::get('/{eventForm}/edit', [AdminEventFormController::class, 'edit'])->name('edit');
        Route::put('/{eventForm}', [AdminEventFormController::class, 'update'])->name('update');
        Route::delete('/{eventForm}', [AdminEventFormController::class, 'destroy'])->name('destroy');
    });

    // Route::post('/event-forms/{eventForm}', [EventFormController::class, 'store'])->middleware('auth')->name('event-forms.store');
    // Route::get('/event-submissions/{submission}/success', [EventFormController::class, 'success'])->name('event-forms.success');

    Route::get('/dashboard', fn () => redirect()->route(auth()->user()->homeRouteName()))
        ->name('dashboard');

    // Form & Detail UMKM Directory (pelaku usaha: data sendiri, admin: semua)
    Route::resource('umkm', UmkmController::class);
    Route::get('/berkas/{file}', [FileController::class, 'show'])->name('files.show');

    // Kalender Agenda Internal (Sekretaris/Ibu, Tim, Admin - wajib login dulu)
    Route::middleware('internal')->group(function () {
        Route::resource('agenda', AgendaController::class);
    });

    // Panel Admin
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/umkm', [AdminController::class, 'umkm'])->name('umkm.index');
        Route::get('/umkm-form-fields', [UmkmFormFieldController::class, 'index'])->name('umkm-form-fields.index');
        Route::put('/umkm-form-fields', [UmkmFormFieldController::class, 'updateAll'])->name('umkm-form-fields.update-all');
        Route::get('/umkm/export-excel', [AdminController::class, 'exportExcel'])->name('umkm.export-excel');
        Route::get('/umkm/import-template', [AdminController::class, 'importTemplate'])->name('umkm.import-template');
        Route::post('/umkm/import-excel', [AdminController::class, 'importExcel'])->name('umkm.import-excel');
        Route::post('/umkm/bulk', [AdminController::class, 'bulk'])->name('umkm.bulk');
        Route::patch('/umkm/{umkm}/approve', [AdminController::class, 'approve'])->name('umkm.approve');
        Route::patch('/umkm/{umkm}/reject', [AdminController::class, 'reject'])->name('umkm.reject');

        Route::get('/event-submissions', [App\Http\Controllers\Admin\EventSubmissionController::class, 'index'])->name('event-submissions.index');
        Route::get('/event-submissions/export-excel', [App\Http\Controllers\Admin\EventSubmissionController::class, 'exportExcel'])->name('event-submissions.export-excel');
        Route::get('/event-submissions/{submission}', [App\Http\Controllers\Admin\EventSubmissionController::class, 'show'])->name('event-submissions.show');
        Route::patch('/event-submissions/{submission}/approve', [App\Http\Controllers\Admin\EventSubmissionController::class, 'approve'])->name('event-submissions.approve');
        Route::patch('/event-submissions/{submission}/reject', [App\Http\Controllers\Admin\EventSubmissionController::class, 'reject'])->name('event-submissions.reject');

        // Uang Kas
        Route::get('/cash-flows', [App\Http\Controllers\Admin\CashFlowController::class, 'index'])->name('cash-flows.index');
        Route::get('/cash-flows/export', [App\Http\Controllers\Admin\CashFlowController::class, 'export'])->name('cash-flows.export');
        Route::get('/cash-flows/template', [App\Http\Controllers\Admin\CashFlowController::class, 'template'])->name('cash-flows.template');
        Route::post('/cash-flows/import', [App\Http\Controllers\Admin\CashFlowController::class, 'import'])->name('cash-flows.import');
        Route::post('/cash-flows', [App\Http\Controllers\Admin\CashFlowController::class, 'store'])->name('cash-flows.store');
        Route::put('/cash-flows/{cashFlow}', [App\Http\Controllers\Admin\CashFlowController::class, 'update'])->name('cash-flows.update');
        Route::delete('/cash-flows/{cashFlow}', [App\Http\Controllers\Admin\CashFlowController::class, 'destroy'])->name('cash-flows.destroy');

        // Data Komunitas Ekraf (Master & Pendaftar)
        Route::prefix('communities')->name('communities.')->group(function () {
            Route::get('/master', [App\Http\Controllers\Admin\CommunityMasterController::class, 'index'])->name('master.index');
            Route::post('/master', [App\Http\Controllers\Admin\CommunityMasterController::class, 'store'])->name('master.store');
            Route::put('/master/{community}', [App\Http\Controllers\Admin\CommunityMasterController::class, 'update'])->name('master.update');
            Route::delete('/master/{community}', [App\Http\Controllers\Admin\CommunityMasterController::class, 'destroy'])->name('master.destroy');

            Route::get('/', [App\Http\Controllers\Admin\CommunityController::class, 'index'])->name('index');
            Route::get('/{communityRegistration}', [App\Http\Controllers\Admin\CommunityController::class, 'show'])->name('show');
            Route::put('/{communityRegistration}/approve', [App\Http\Controllers\Admin\CommunityController::class, 'approve'])->name('approve');
            Route::put('/{communityRegistration}/reject', [App\Http\Controllers\Admin\CommunityController::class, 'reject'])->name('reject');
            Route::delete('/{communityRegistration}', [App\Http\Controllers\Admin\CommunityController::class, 'destroy'])->name('destroy');
        });

        // Form Builder Komunitas per Komunitas
        Route::get('/communities/{community}/form-fields', [App\Http\Controllers\Admin\CommunityFormFieldController::class, 'index'])->name('community-form-fields.index');
        Route::put('/communities/{community}/form-fields', [App\Http\Controllers\Admin\CommunityFormFieldController::class, 'updateAll'])->name('community-form-fields.update-all');

        // Redirect rute agenda lama agar tetap kompatibel
        Route::get('/agenda', fn () => redirect()->route('agenda.index'))->name('agenda.index');

        // CRUD Pengguna lengkap
        Route::get('/users', [AdminUserController::class, 'index'])->name('users');
        Route::get('/users/create', [AdminUserController::class, 'create'])->name('users.create');
        Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
        Route::get('/users/{user}', [AdminUserController::class, 'show'])->name('users.show');
        Route::get('/users/{user}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');
        Route::patch('/users/{user}', [AdminUserController::class, 'updateRole'])->name('users.role');
        Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');

        // CRUD Artikel & Berita
        Route::resource('articles', \App\Http\Controllers\Admin\ArticleController::class)->except(['show']);
        Route::post('/articles/upload-image', [\App\Http\Controllers\Admin\ArticleController::class, 'uploadInlineImage'])->name('articles.upload-image');

        Route::get('/visi-misi', [LandingContentController::class, 'editVisiMisi'])->name('visi-misi.edit');
        Route::put('/visi-misi', [LandingContentController::class, 'updateVisiMisi'])->name('visi-misi.update');

        // CMS konten landing page
        Route::prefix('landing')->name('landing.')->group(function () {
            Route::get('/', [LandingContentController::class, 'index'])->name('index');
            Route::get('/sections/{landingSection}/edit', [LandingContentController::class, 'editSection'])->name('section.edit');
            Route::put('/sections/{landingSection}', [LandingContentController::class, 'updateSection'])->name('section.update');
            Route::get('/sections/{landingSection}/items', [LandingContentController::class, 'items'])->name('items');
            Route::get('/sections/{landingSection}/items/create', [LandingContentController::class, 'createItem'])->name('item.create');
            Route::post('/sections/{landingSection}/items', [LandingContentController::class, 'storeItem'])->name('item.store');
            Route::get('/sections/{landingSection}/items/{landingItem}/edit', [LandingContentController::class, 'editItem'])->name('item.edit');
            Route::put('/sections/{landingSection}/items/{landingItem}', [LandingContentController::class, 'updateItem'])->name('item.update');
            Route::delete('/sections/{landingSection}/items/{landingItem}', [LandingContentController::class, 'destroyItem'])->name('item.destroy');
        });
    });
});
