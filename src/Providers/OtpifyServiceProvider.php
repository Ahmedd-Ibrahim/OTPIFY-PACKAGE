<?php

namespace Bbim\Otpify\Providers;

use Illuminate\Support\ServiceProvider;
use Bbim\Otpify\OtpifyManager;

class OtpifyServiceProvider extends ServiceProvider
{
    /**
     * @var string
     */
    protected $moduleName = 'Otpify';

    /**
     * @var string
     */
    protected $moduleNameLower = 'otpify';

    /**
     * Boot the application events.
     */
    public function boot(): void
    {
        $this->registerConfig();
        $this->loadMigrationsFrom(__DIR__ . '/../Database/Migrations');
        $this->registerTranslations();
        $this->registerCommands();
    }

    /**
     * Register the service provider.
     */
    public function register(): void
    {
        $this->app->singleton('otpify', function ($app) {
            return new OtpifyManager($app);
        });

        $this->app->singleton('otpify.store', function ($app) {
            return $app->make('otpify')->driver();
        });
    }

    /**
     * Register config.
     */
    protected function registerConfig(): void
    {
        $this->publishes([
            __DIR__ . '/../Config/config.php' => config_path('otpify.php'),
        ], 'config');

        $this->mergeConfigFrom(
            __DIR__ . '/../Config/config.php',
            'otpify'
        );
    }

    /**
     * Register translations.
     */
    protected function registerTranslations(): void
    {
        $this->loadTranslationsFrom(
            __DIR__ . '/../Resources/lang',
            'otpify'
        );
    }

    /**
     * Register console commands.
     */
    protected function registerCommands(): void
    {
        if ($this->app->runningInConsole()) {
            $this->commands([
                \Bbim\Otpify\Console\Commands\EventControlCommand::class,
            ]);
        }
    }
}
