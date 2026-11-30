<?php

namespace App\Providers;

use App\Models\ClientProfile;
use App\Models\Complaint;
use App\Models\Conversation;
use App\Models\Favorite;
use App\Models\Notification;
use App\Models\Quote;
use App\Models\Review;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\ServiceRequest;
use App\Models\SupplierProfile;
use App\Models\SupplierSanction;
use App\Models\User;
use App\Policies\ClientProfilePolicy;
use App\Policies\ComplaintPolicy;
use App\Policies\ConversationPolicy;
use App\Policies\FavoritePolicy;
use App\Policies\NotificationPolicy;
use App\Policies\QuotePolicy;
use App\Policies\ReviewPolicy;
use App\Policies\ServiceCategoryPolicy;
use App\Policies\ServicePolicy;
use App\Policies\ServiceRequestPolicy;
use App\Policies\SupplierProfilePolicy;
use App\Policies\SupplierSanctionPolicy;
use App\Policies\UserPolicy;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        User::class => UserPolicy::class,
        ClientProfile::class => ClientProfilePolicy::class,
        SupplierProfile::class => SupplierProfilePolicy::class,
        ServiceCategory::class => ServiceCategoryPolicy::class,
        Service::class => ServicePolicy::class,
        ServiceRequest::class => ServiceRequestPolicy::class,
        Quote::class => QuotePolicy::class,
        Conversation::class => ConversationPolicy::class,
        Review::class => ReviewPolicy::class,
        Favorite::class => FavoritePolicy::class,
        Complaint::class => ComplaintPolicy::class,
        Notification::class => NotificationPolicy::class,
        SupplierSanction::class => SupplierSanctionPolicy::class,
    ];

    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Model::preventLazyLoading(! app()->isProduction());

        RateLimiter::for('chatbot', fn (Request $request): Limit => Limit::perMinute(20)
            ->by($request->user()?->id ?: $request->ip()));

        foreach ($this->policies as $model => $policy) {
            Gate::policy($model, $policy);
        }

        Gate::define('manage-categories', fn (User $user): bool => $user->isAdmin());
        Gate::define('access-admin', fn (User $user): bool => $user->isAdmin());
    }
}
