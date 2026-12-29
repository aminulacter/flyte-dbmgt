<?php

namespace App\Providers;

use App\Models\SiteName;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        $siteName = SiteName::find('1');
        view()->share(['siteName'=>$siteName]);
    }
}
