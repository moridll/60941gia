<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Pagination\AbstractPaginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Представление для элементов управления пагинацией: default
        AbstractPaginator::defaultView('pagination::default');

        // Gate: удалять задачи может только администратор
        Gate::define('delete-task', function (User $user) {
            return $user->role === 'admin';
        });

        // Gate: управлять проектами (в т.ч. удалять) — администратор и product owner
        Gate::define('manage-projects', function (User $user) {
            return in_array($user->role, ['admin', 'product_owner'], true);
        });
    }
}
