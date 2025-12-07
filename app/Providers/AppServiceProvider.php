<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Number;
use Livewire\Attributes\Validate;
use App\Actions\ValidateCartStock;
use Illuminate\Support\Facades\Gate;
use App\Services\SessionCartServices;
use App\Contract\CartServiceInterface;
use App\Services\RegionQueryService;
use App\Services\ShippingMethodService;
use Illuminate\Contracts\Session\Session;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\ValidationException;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(CartServiceInterface::class, SessionCartServices::class);
        $this->app->bind(RegionQueryService::class, RegionQueryService::class);
        $this->app->bind(ShippingMethodService::class, ShippingMethodService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Model::unguard();
        Number::useCurrency('IDR');

        Gate::define('is_stock_available', function (User $user = null) {
            try {
                ValidateCartStock::run();
                return true;
            } catch (ValidationException $e) {
                session()->flash('error', $e->getMessage());
                return false;
            }
        });
    }
}
