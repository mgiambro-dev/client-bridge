<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;
use App\Policies\UserPolicy;
use App\Models\Project;
use App\Policies\ProjectPolicy;
use App\Models\Invoice;
use App\Policies\InvoicePolicy;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\URL;

class AuthServiceProvider extends ServiceProvider
{
     protected $policies = [
        Invoice::class => \App\Policies\InvoicePolicy::class,
    ];


    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(Project::class, ProjectPolicy::class);
        Gate::policy(Invoice::class, InvoicePolicy::class);
        ResetPassword::createUrlUsing(function ($user, string $token) {
        return config('app.frontend_url') . "/invite-accept?token=$token&email={$user->email}";
    });
    }
}
