<?php

namespace App\Providers;

use App\Models\Company;
use App\Models\Role;
use App\Services\Couriers\CourierManager;
use App\Services\Couriers\EkontService;
use App\Services\Couriers\PigeonExpressService;
use App\Services\Couriers\SpeedyService;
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
        $this->app->singleton(CourierManager::class, function ($app) {
            $manager = new CourierManager();

            $manager->register('ekont', EkontService::class);
            $manager->register('speedy', SpeedyService::class);
            $manager->register('pigeon', PigeonExpressService::class);

            return $manager;
        });
    }

    public function boot(): void
    {
        $isB2BClient = null;
        $isAdmin = null;

        View::composer('*', function ($view) use (&$isB2BClient, &$isAdmin) {

            if ($isB2BClient === null) {
                $isB2BClient = $this->isB2BClient();
            }

            if ($isAdmin === null) {
                $isAdmin = $this->isAdmin();
            }

            $view->with([
                'isB2BClient' => $isB2BClient,
                'isAdmin' => $isAdmin,
            ]);
        });

        Paginator::useBootstrapFive();
    }

    /**
     * Check whether the authenticated user is an approved B2B client.
     *
     * @return bool
     */
    private function isB2BClient(): bool
    {
        if (!Auth::check()) {
            return false;
        }

        $user = Auth::user();

        // Check whether the user has a registered company.
        if (!$user->company) {
            return false;
        }

        // Check whether the company is approved.
        if ($user->company->status !== Company::STATUS_APPROVED) {
            return false;
        }

        $userId = $user->id;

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

    /**
     * Check whether the authenticated user is a B2B client.
     *
     * @return bool
     */
    private function isAdmin(): bool
    {
        if (!Auth::check()) {
            return false;
        }

        $userId = Auth::id();

        return Cache::remember(
            "user:{$userId}:is_super_admin",
            now()->addMinutes(30),
            fn() => DB::table('role_user')
                ->join('roles', 'roles.id', '=', 'role_user.role_id')
                ->where('role_user.user_id', $userId)
                ->where('roles.role_name', Role::SUPER_ADMIN)
                ->exists()
        );
    }
}
