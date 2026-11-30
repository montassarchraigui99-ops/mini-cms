<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\ComplaintController as AdminComplaintController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\SanctionController as AdminSanctionController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Admin\SupplierController as AdminSupplierController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\ConversationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QuoteController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ServiceRequestController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;

Route::post('/chatbot/message', [ChatbotController::class, 'message'])
    ->name('chatbot.message')
    ->middleware('throttle:chatbot');

Route::middleware('writable')->group(function (): void {
    Route::get('/', [PageController::class, 'home'])->name('home');
    Route::get('/a-propos', [PageController::class, 'about'])->name('about');

    Route::get('/services', [CatalogController::class, 'index'])->name('catalog.index');
    Route::get('/services/{service:slug}', [CatalogController::class, 'showService'])->name('catalog.service');
    Route::get('/fournisseurs/{supplier}', [SupplierController::class, 'show'])->name('suppliers.show');

    Route::middleware('guest')->group(function (): void {
        Route::get('/inscription', [RegisterController::class, 'create'])->name('register');
        Route::post('/inscription/client', [RegisterController::class, 'storeClient'])->name('register.client.store');
        Route::post('/inscription/fournisseur', [RegisterController::class, 'storeSupplier'])->name('register.supplier.store');

        Route::get('/connexion', [LoginController::class, 'create'])->name('login');
        Route::post('/connexion', [LoginController::class, 'store'])->name('login.store');

        Route::get('/mot-de-passe-oublie', [ForgotPasswordController::class, 'create'])->name('password.request');
        Route::post('/mot-de-passe-oublie', [ForgotPasswordController::class, 'store'])->name('password.email');
        Route::get('/mot-de-passe-reinitialiser/{token}', [ResetPasswordController::class, 'create'])->name('password.reset');
        Route::post('/mot-de-passe-reinitialiser', [ResetPasswordController::class, 'store'])->name('password.update');
    });

    Route::middleware('auth')->group(function (): void {
        Route::post('/deconnexion', [LoginController::class, 'destroy'])->name('logout');

        Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profil', [ProfileController::class, 'update'])->name('profile.update');
        Route::patch('/profil/mot-de-passe', [ProfileController::class, 'password'])->name('profile.password');
        Route::get('/profil/export', [ProfileController::class, 'export'])->name('profile.export');
        Route::delete('/profil', [ProfileController::class, 'destroy'])->name('profile.destroy');

        Route::get('/espace-client', [DashboardController::class, 'client'])->name('client.dashboard');
        Route::get('/espace-fournisseur', [DashboardController::class, 'supplier'])->name('supplier.dashboard');

        Route::get('/mes-services', [ServiceController::class, 'index'])->name('services.index');
        Route::get('/mes-services/nouveau', [ServiceController::class, 'create'])->name('services.create');
        Route::post('/mes-services', [ServiceController::class, 'store'])->name('services.store');
        Route::get('/mes-services/{service}/modifier', [ServiceController::class, 'edit'])->name('services.edit');
        Route::patch('/mes-services/{service}', [ServiceController::class, 'update'])->name('services.update');
        Route::delete('/mes-services/{service}', [ServiceController::class, 'destroy'])->name('services.destroy');
        Route::post('/mes-services/{service}/soumettre', [ServiceController::class, 'submit'])->name('services.submit');

        Route::get('/mon-profil-fournisseur', [SupplierController::class, 'edit'])->name('suppliers.edit');
        Route::patch('/mon-profil-fournisseur', [SupplierController::class, 'update'])->name('suppliers.update');
        Route::post('/zones', [SupplierController::class, 'storeArea'])->name('suppliers.areas.store');
        Route::delete('/zones/{area}', [SupplierController::class, 'destroyArea'])->name('suppliers.areas.destroy');
        Route::post('/realisations', [SupplierController::class, 'storePortfolio'])->name('suppliers.portfolio.store');
        Route::delete('/realisations/{item}', [SupplierController::class, 'destroyPortfolio'])->name('suppliers.portfolio.destroy');

        Route::get('/demandes', [ServiceRequestController::class, 'index'])->name('requests.index');
        Route::get('/demandes/nouvelle', [ServiceRequestController::class, 'create'])->name('requests.create');
        Route::post('/demandes', [ServiceRequestController::class, 'store'])->name('requests.store');
        Route::get('/demandes/{demande}', [ServiceRequestController::class, 'show'])->name('requests.show');
        Route::post('/demandes/{demande}/annuler', [ServiceRequestController::class, 'cancel'])->name('requests.cancel');
        Route::post('/demandes/{demande}/demarrer', [ServiceRequestController::class, 'start'])->name('requests.start');
        Route::post('/demandes/{demande}/terminer', [ServiceRequestController::class, 'complete'])->name('requests.complete');

        Route::get('/devis', [QuoteController::class, 'index'])->name('quotes.index');
        Route::get('/demandes/{demande}/devis', [QuoteController::class, 'create'])->name('quotes.create');
        Route::post('/demandes/{demande}/devis', [QuoteController::class, 'store'])->name('quotes.store');
        Route::post('/devis/{devis}/accepter', [QuoteController::class, 'accept'])->name('quotes.accept');
        Route::post('/devis/{devis}/refuser', [QuoteController::class, 'decline'])->name('quotes.decline');

        Route::get('/messages', [ConversationController::class, 'index'])->name('conversations.index');
        Route::get('/messages/{conversation}', [ConversationController::class, 'show'])->name('conversations.show');
        Route::post('/messages/{conversation}', [ConversationController::class, 'store'])->name('conversations.store');

        Route::get('/demandes/{demande}/avis', [ReviewController::class, 'create'])->name('reviews.create');
        Route::post('/demandes/{demande}/avis', [ReviewController::class, 'store'])->name('reviews.store');

        Route::get('/favoris', [FavoriteController::class, 'index'])->name('favorites.index');
        Route::post('/fournisseurs/{supplier}/favori', [FavoriteController::class, 'store'])->name('favorites.store');
        Route::delete('/favoris/{favori}', [FavoriteController::class, 'destroy'])->name('favorites.destroy');

        Route::get('/reclamations', [ComplaintController::class, 'index'])->name('complaints.index');
        Route::get('/reclamations/nouvelle', [ComplaintController::class, 'create'])->name('complaints.create');
        Route::post('/reclamations', [ComplaintController::class, 'store'])->name('complaints.store');
        Route::get('/reclamations/{reclamation}', [ComplaintController::class, 'show'])->name('complaints.show');

        Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
        Route::patch('/notifications/{notification}', [NotificationController::class, 'update'])->name('notifications.update');
        Route::post('/notifications/lire-tout', [NotificationController::class, 'markAll'])->name('notifications.mark-all');

        Route::prefix('admin')->name('admin.')->middleware('can:access-admin')->group(function (): void {
            Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

            Route::get('/fournisseurs', [AdminSupplierController::class, 'index'])->name('suppliers.index');
            Route::post('/fournisseurs/{supplier}/moderation', [AdminSupplierController::class, 'moderate'])->name('suppliers.moderate');
            Route::post('/fournisseurs/{supplier}/sanctions', [AdminSanctionController::class, 'store'])->name('sanctions.store');

            Route::get('/services', [AdminServiceController::class, 'index'])->name('services.index');
            Route::post('/services/{service}/moderation', [AdminServiceController::class, 'moderate'])->name('services.moderate');

            Route::get('/categories', [AdminCategoryController::class, 'index'])->name('categories.index');
            Route::get('/categories/nouvelle', [AdminCategoryController::class, 'create'])->name('categories.create');
            Route::post('/categories', [AdminCategoryController::class, 'store'])->name('categories.store');
            Route::get('/categories/{category}/modifier', [AdminCategoryController::class, 'edit'])->name('categories.edit');
            Route::patch('/categories/{category}', [AdminCategoryController::class, 'update'])->name('categories.update');
            Route::delete('/categories/{category}', [AdminCategoryController::class, 'destroy'])->name('categories.destroy');

            Route::get('/reclamations', [AdminComplaintController::class, 'index'])->name('complaints.index');
            Route::get('/reclamations/{reclamation}', [AdminComplaintController::class, 'show'])->name('complaints.show');
            Route::patch('/reclamations/{reclamation}', [AdminComplaintController::class, 'update'])->name('complaints.update');

            Route::get('/avis', [AdminReviewController::class, 'index'])->name('reviews.index');
            Route::post('/avis/{avis}/masquer', [AdminReviewController::class, 'hide'])->name('reviews.hide');
        });
    });
});
