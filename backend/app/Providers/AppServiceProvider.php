<?php

namespace App\Providers;

use App\Models\Setting\AppSetting;
use App\Services\Notification\ApprovalNotificationService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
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
        View::composer('layouts.admin', function ($view) {
            $user = Auth::user();
            $notifs = ['applications' => 0, 'dp_requests' => 0, 'settlements' => 0, 'total' => 0];

            if ($user) {
                $notifs = app(ApprovalNotificationService::class)->getSummaryForUser($user);
            }

            $settings = [];
            if (Schema::hasTable('app_settings')) {
                $settings = AppSetting::pluck('value', 'key')->toArray();
            }

            $view->with('approvalNotifs', $notifs);
            $view->with('appSettings', $settings);
        });
    }
}
