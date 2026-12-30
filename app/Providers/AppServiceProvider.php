<?php

namespace App\Providers;

use App\Models\User;
use App\Services\WhatsApp\DemoWhatsAppGateway;
use App\Services\WhatsApp\HttpWhatsAppGateway;
use App\Services\WhatsApp\WhatsAppGateway;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use InvalidArgumentException;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(WhatsAppGateway::class, function (Application $app) {
            $driver = config('whatsapp.driver');

            return match ($driver) {
                'demo' => new DemoWhatsAppGateway($app['cache.store']),
                'http' => new HttpWhatsAppGateway(
                    baseUrl: config('whatsapp.http.url'),
                    apiKey: config('whatsapp.http.key'),
                    timeout: config('whatsapp.http.timeout'),
                    connectTimeout: config('whatsapp.http.connect_timeout'),
                ),
                default => throw new InvalidArgumentException("Unsupported WhatsApp driver [{$driver}]."),
            };
        });
    }

    public function boot(): void
    {
        Gate::define('manage-instances', fn (User $user) => $user->is_admin);
        Gate::define('manage-users', fn (User $user) => $user->is_admin);

        RateLimiter::for('messages', fn (Request $request) => Limit::perMinute(30)->by($request->user()->id));
    }
}
