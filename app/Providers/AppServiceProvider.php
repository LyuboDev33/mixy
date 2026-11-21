<?php

namespace App\Providers;

use App\Models\Role;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $isB2BClient = null;

        View::composer('*', function ($view) use (&$isB2BClient) {

            if ($isB2BClient === null) {
                $isB2BClient = $this->isB2BClient();
            }

            $view->with('isB2BClient', $isB2BClient);
        });

        Paginator::useBootstrapFive();
    }

    /**
     * Check whether the authenticated user is a B2B client.
     */
    private function isB2BClient(): bool
    {
        if (!Auth::check()) {
            return false;
        }

        $userId = Auth::id();

        return Cache::remember(
            "user:{$userId}:is_b2b_client",
            now()->addMinutes(30),
            fn() => DB::table('role_user')
                ->join('roles', 'roles.id', '=', 'role_user.role_id')
                ->where('role_user.user_id', $userId)
                ->where('roles.role_name', Role::CLIENT_TYPE_B2B)
                ->exists()
        );
    }
}
