<?php

namespace App\Providers;

use App\Models\Banner;
use App\Models\Blog;
use App\Models\News;
use App\Models\AeoPage;
use App\Models\AioPage;
use App\Models\GeoPage;
use App\Models\SeoPage;
use App\Models\SchemaEntry;
use App\Models\SeoRedirect;
use App\Models\SxoPage;
use App\Models\Configuration;
use App\Models\Contact;
use App\Models\Faq;
use App\Models\Menu;
use App\Models\User;
use App\Policies\BannerPolicy;
use App\Policies\BlogPolicy;
use App\Policies\NewsPolicy;
use App\Policies\AeoPagePolicy;
use App\Policies\AioPagePolicy;
use App\Policies\GeoPagePolicy;
use App\Policies\SeoPagePolicy;
use App\Policies\SchemaEntryPolicy;
use App\Policies\SeoRedirectPolicy;
use App\Policies\SxoPagePolicy;
use App\Policies\ConfigurationPolicy;
use App\Policies\ContactPolicy;
use App\Policies\FaqPolicy;
use App\Policies\MenuPolicy;
use App\Policies\PermissionPolicy;
use App\Policies\RolePolicy;
use App\Policies\UserPolicy;
use App\Services\MenuService;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
        $this->app->singleton(MenuService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
        Paginator::useBootstrapFive();
        Schema::defaultStringLength(191);

        // Super Admin passes every *permission* check (abilities such as "contacts.view").
        // Policy abilities ("update", "delete" ...) contain no dot so object-level business
        // rules (e.g. the Super Admin role is immutable) still run for everybody.
        Gate::before(function (User $user, string $ability) {
            return str_contains($ability, '.') && $user->isSuperAdmin() ? true : null;
        });

        Gate::policy(Configuration::class, ConfigurationPolicy::class);
        Gate::policy(Contact::class, ContactPolicy::class);
        Gate::policy(Menu::class, MenuPolicy::class);
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(Faq::class, FaqPolicy::class);
        Gate::policy(Blog::class, BlogPolicy::class);
        Gate::policy(Banner::class, BannerPolicy::class);
        Gate::policy(News::class, NewsPolicy::class);
        Gate::policy(SeoPage::class, SeoPagePolicy::class);
        Gate::policy(SxoPage::class, SxoPagePolicy::class);
        Gate::policy(SchemaEntry::class, SchemaEntryPolicy::class);
        Gate::policy(SeoRedirect::class, SeoRedirectPolicy::class);
        Gate::policy(AeoPage::class, AeoPagePolicy::class);
        Gate::policy(GeoPage::class, GeoPagePolicy::class);
        Gate::policy(AioPage::class, AioPagePolicy::class);
        Gate::policy(Role::class, RolePolicy::class);
        Gate::policy(Permission::class, PermissionPolicy::class);

        RateLimiter::for('contact-form', fn (Request $r) => Limit::perMinute(5)->by($r->ip()));

        // Everything the admin layout needs, fetched once per request.
        View::composer('layouts.admin', function ($view) {
            $user = auth()->user();
            if (! $user) {
                return;
            }
            $view->with([
                'sidebarMenu' => app(MenuService::class)->forUser($user),
                'unreadNotifications' => $user->unreadNotifications()->latest()->limit(5)->get(),
                'unreadCount' => $user->unreadNotifications()->count(),
            ]);
        });
    }
}
