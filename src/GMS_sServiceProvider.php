<?php

namespace EnsoSan\GMS_s;

use Illuminate\Support\ServiceProvider;
use Illuminate\Contracts\Container\Container;
use BladeUI\Icons\Factory;

final class GMS_sServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/blade-gms-s.php', 'blade-gms-s');

        $this->callAfterResolving(Factory::class, function (Factory $factory, Container $container) {
            $config = $container->make('config')->get('blade-gms-s', []);

            $factory->add('GMS_s', array_merge(['path' => __DIR__.'/../resources/svg'], $config));
        });
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../resources/svg' => public_path('vendor/blade-gms-s'),
            ], 'blade-gms-s');

            $this->publishes([
                __DIR__.'/../config/blade-gms-s.php' => $this->app->configPath('blade-gms-s.php'),
            ], 'blade-gms-s-config');
        }
    }
}
