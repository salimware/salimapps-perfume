<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use App\Models\Config;
use Illuminate\Support\Facades\Config as LaravelConfig;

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
        Schema::defaultStringLength(191);

        $email_host = Config::getConfig('config_email_host') ?? 'smtp.mailgun.org';
        $email_port = Config::getConfig('config_email_port') ?? 587;
        $email_encryption = Config::getConfig('config_email_encryption') ?? 'tls';
        $email_username = Config::getConfig('config_email_username') ?? null;
        $email_password = Config::getConfig('config_email_password') ?? null;
        $email_from_address = Config::getConfig('config_email_address') ?? 'hello@example.com';
        $email_from_name = Config::getConfig('config_email_sender') ?? 'Example';

        LaravelConfig::set('mail.mailers.smtp.host', $email_host);
        LaravelConfig::set('mail.mailers.smtp.port', $email_port);
        LaravelConfig::set('mail.mailers.smtp.encryption', $email_encryption);
        LaravelConfig::set('mail.mailers.smtp.username', $email_username);
        LaravelConfig::set('mail.mailers.smtp.password', $email_password);
        LaravelConfig::set('mail.from.address', $email_from_address);
        LaravelConfig::set('mail.from.name', $email_from_name);
    }
}
