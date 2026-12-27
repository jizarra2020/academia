<?php

namespace App\Providers;

use App\Models\BlogPost;
use App\Models\Resource;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Transaction;
use App\Models\User;
use App\Observers\BlogPostObserver;
use App\Observers\ResourceObserver;
use App\Observers\ServiceObserver;
use App\Observers\TransactionObserver;
use App\Observers\UserObserver;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void {}

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
        // Register Achievement Observers
        User::observe(UserObserver::class);
        BlogPost::observe(BlogPostObserver::class);
        Resource::observe(ResourceObserver::class);
        Service::observe(ServiceObserver::class);
        Transaction::observe(TransactionObserver::class);
        try {
            if (Schema::hasTable('settings')) {
                $bunny_api_key = Setting::get('bunny_api_key');
                $bunny_storage_zone = Setting::get('bunny_storage_zone');
                $bunny_pull_zone = Setting::get('bunny_pull_zone');
                $bunny_hostname = Setting::get('bunny_hostname', 'storage.bunnycdn.com');
                if ($bunny_api_key && $bunny_storage_zone) {
                    Config::set('filesystems.disks.bunny.host', $bunny_hostname);
                    Config::set('filesystems.disks.bunny.username', $bunny_storage_zone);
                    Config::set('filesystems.disks.bunny.password', $bunny_api_key);
                    Config::set('filesystems.disks.bunny.url', $bunny_pull_zone);
                }
            }
            $smtpHost = Setting::get('smtp_host');
            if ($smtpHost) {
                Config::set('mail.default', 'smtp');
                Config::set('mail.mailers.smtp.host', $smtpHost);
                Config::set('mail.mailers.smtp.port', Setting::get('smtp_port', 587));
                Config::set('mail.mailers.smtp.username', Setting::get('smtp_username'));
                Config::set('mail.mailers.smtp.password', Setting::get('smtp_password'));
                Config::set('mail.mailers.smtp.encryption', Setting::get('smtp_encryption', 'tls'));
                $fromAddress = Setting::get('smtp_from_address');
                $fromName = Setting::get('site_name', 'Elitmaster Academy');
                if ($fromAddress) {
                    Config::set('mail.from.address', $fromAddress);
                    Config::set('mail.from.name', $fromName);
                }
            }
        } catch (\Exception $e) {
        }
    }
}
