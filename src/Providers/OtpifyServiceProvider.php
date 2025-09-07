<?php

namespace Bbim\Otpify\Providers;

use Illuminate\Support\Facades\Config;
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
     *
     * @return void
     */
    public function boot()
    {
        $this->registerConfig();
        $this->loadMigrationsFrom(base_path('libs/Otpify/Database/Migrations'));
        $this->registerTranslations();
    }

    /**
     * Register the service provider.
     *
     * @return void
     */
    public function register()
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
     *
     * @return void
     */
    protected function registerConfig()
    {
        $this->publishes([
            base_path('libs/Otpify/Config/config.php') => config_path('otpify.php'),
        ], 'config');

        $this->mergeConfigFrom(
            base_path('libs/Otpify/Config/config.php'), 'otpify'
        );
    }

    /**
     * Register translations.
     *
     * @return void
     */
    protected function registerTranslations()
    {
        $this->loadTranslationsFrom(
            base_path('libs/Otpify/Resources/lang'), 'otpify'
        );
    }
}
