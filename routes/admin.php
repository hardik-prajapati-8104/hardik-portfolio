<?php

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\ConfigurationController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\ContactDetailController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\AeoController;
use App\Http\Controllers\Admin\AioController;
use App\Http\Controllers\Admin\GeoController;
use App\Http\Controllers\Admin\LlmoController;
use App\Http\Controllers\Admin\RedirectController;
use App\Http\Controllers\Admin\SchemaController;
use App\Http\Controllers\Admin\SxoController;
use App\Http\Controllers\Admin\SeoController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SearchController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ResetPasswordController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin authentication
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->group(function () {
    Route::redirect('/', '/admin/dashboard');

    Route::middleware('guest')->group(function () {
        Route::get('login', [LoginController::class, 'create'])->name('login');
        Route::post('login', [LoginController::class, 'store'])->name('login.store');

        Route::get('forgot-password', [ForgotPasswordController::class, 'create'])->name('password.request');
        Route::post('forgot-password', [ForgotPasswordController::class, 'store'])->middleware('throttle:6,1')->name('password.email');

        Route::get('reset-password/{token}', [ResetPasswordController::class, 'create'])->name('password.reset');
        Route::post('reset-password', [ResetPasswordController::class, 'store'])->name('password.update');
    });

    Route::post('logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');
});

/*
|--------------------------------------------------------------------------
| Admin panel - every route requires authentication and an active account.
| Permission checks live on the controllers (HasMiddleware) + policies.
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['auth', 'active'])->group(function () {

    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('dashboard/chart', [DashboardController::class, 'chart'])->name('dashboard.chart');

    // Global search
    Route::get('search', [SearchController::class, 'index'])->name('search');
    Route::get('search/suggest', [SearchController::class, 'suggest'])->name('search.suggest');

    // Contact enquiries
    Route::get('contacts/export', [ContactController::class, 'export'])->name('contacts.export');
    Route::post('contacts/bulk', [ContactController::class, 'bulk'])->name('contacts.bulk');
    Route::patch('contacts/{contact}/status', [ContactController::class, 'updateStatus'])->name('contacts.status');
    Route::patch('contacts/{contact}/notes', [ContactController::class, 'updateNotes'])->name('contacts.notes');
    Route::resource('contacts', ContactController::class)->except(['edit', 'update'])->whereNumber('contact');

    // Contact details (website info)
    Route::get('contact-details', [ContactDetailController::class, 'edit'])->name('contact-details.edit');
    Route::put('contact-details', [ContactDetailController::class, 'update'])->name('contact-details.update');
    Route::patch('contact-details/toggle', [ContactDetailController::class, 'toggle'])->name('contact-details.toggle');

    // Configuration (key / value site settings)
    Route::get('configurations/export', [ConfigurationController::class, 'export'])->name('configurations.export');
    Route::resource('configurations', ConfigurationController::class)->except(['show'])->whereNumber('configuration');

    // Blogs
    Route::post('blogs/upload-image', [BlogController::class, 'uploadImage'])->name('blogs.upload-image');
    Route::resource('blogs', BlogController::class)->except(['show'])->whereNumber('blog');

    // Banners
    Route::resource('banners', BannerController::class)->except(['show'])->whereNumber('banner');

    // News
    Route::post('news/upload-image', [NewsController::class, 'uploadImage'])->name('news.upload-image');
    Route::resource('news', NewsController::class)->parameters(['news' => 'news'])->except(['show'])->whereNumber('news');

    // SEO Management
    Route::resource('seo', SeoController::class)->parameters(['seo' => 'seoPage'])->except(['show'])->whereNumber('seoPage');

    // AEO Management
    Route::resource('aeo', AeoController::class)->parameters(['aeo' => 'aeoPage'])->except(['show'])->whereNumber('aeoPage');

    // GEO Management
    Route::resource('geo', GeoController::class)->parameters(['geo' => 'geoPage'])->except(['show'])->whereNumber('geoPage');

    // AIO Management
    Route::resource('aio', AioController::class)->parameters(['aio' => 'aioPage'])->except(['show'])->whereNumber('aioPage');

    // SXO Management
    Route::resource('sxo', SxoController::class)->parameters(['sxo' => 'sxoPage'])->except(['show'])->whereNumber('sxoPage');

    // Schema Markup / Structured Data
    Route::post('schema/preview', [SchemaController::class, 'preview'])->name('schema.preview');
    Route::post('schema/revalidate', [SchemaController::class, 'revalidate'])->name('schema.revalidate');
    Route::resource('schema', SchemaController::class)->parameters(['schema' => 'schemaEntry'])->except(['show'])->whereNumber('schemaEntry');

    // Redirect Management
    Route::get('redirects/export', [RedirectController::class, 'export'])->name('redirects.export');
    Route::post('redirects/import', [RedirectController::class, 'import'])->name('redirects.import');
    Route::post('redirects/check', [RedirectController::class, 'check'])->name('redirects.check');
    Route::delete('redirects/log', [RedirectController::class, 'clearLog'])->name('redirects.log.clear');
    Route::resource('redirects', RedirectController::class)->parameters(['redirects' => 'seoRedirect'])->except(['show'])->whereNumber('seoRedirect');

    // LLMO Management (single site-wide settings page)
    Route::get('llmo', [LlmoController::class, 'edit'])->name('llmo.edit');
    Route::put('llmo', [LlmoController::class, 'update'])->name('llmo.update');
    Route::delete('llmo/crawler-log', [LlmoController::class, 'clearLog'])->name('llmo.crawler-log.clear');

    // FAQs
    Route::resource('faqs', FaqController::class)->except(['show'])->whereNumber('faq');

    // Profile
    Route::get('profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('profile/avatar', [ProfileController::class, 'destroyAvatar'])->name('profile.avatar.destroy');
    Route::put('profile/settings', [ProfileController::class, 'updateSettings'])->name('profile.settings');
    Route::put('profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Menu management
    Route::post('menus/reorder', [MenuController::class, 'reorder'])->name('menus.reorder');
    Route::patch('menus/{menu}/toggle', [MenuController::class, 'toggle'])->name('menus.toggle');
    Route::resource('menus', MenuController::class)->except(['show'])->whereNumber('menu');

    // Roles & permissions & administrators
    Route::resource('roles', RoleController::class)->except(['show'])->whereNumber('role');
    Route::resource('permissions', PermissionController::class)->except(['show'])->whereNumber('permission');
    Route::patch('users/{user}/toggle', [UserController::class, 'toggle'])->name('users.toggle');
    Route::resource('users', UserController::class)->except(['show'])->whereNumber('user');

    // Notifications
    Route::get('notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.read-all');
    Route::delete('notifications/clear-read', [NotificationController::class, 'clearRead'])->name('notifications.clear-read');
    Route::get('notifications/{id}/open', [NotificationController::class, 'open'])->name('notifications.open');
    Route::delete('notifications/{id}', [NotificationController::class, 'destroy'])->name('notifications.destroy');

    // Activity logs
    Route::get('activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
    Route::delete('activity-logs', [ActivityLogController::class, 'purge'])->name('activity-logs.purge');
});
