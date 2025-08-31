<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\InvoiceController;
use App\Http\Controllers\NotificationController as UserNotificationController;
use App\Http\Controllers\Admin\CourierController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\IngredientController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\TeamMemberController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Routes de l'e-commerce
Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/shop', function () {
    return view('shop.products');
})->name('shop.index');

Route::get('/cart', function () {
    return view('shop.cart');
})->name('shop.cart');

Route::get('/wishlist', function () {
    return view('shop.wishlist');
})->name('shop.wishlist');

Route::get('/contact', [App\Http\Controllers\ContactController::class, 'index'])->name('shop.contact');
Route::post('/contact', [App\Http\Controllers\ContactController::class, 'store'])->name('contact.store');

Route::middleware('auth')->get('/checkout', function () {
    return view('shop.checkout');
})->name('shop.checkout');

// Pages statiques
Route::get('/about', [App\Http\Controllers\AboutController::class, 'index'])->name('about');

Route::get('/categories', function () {
    return view('pages.categories');
})->name('categories');

Route::get('/category/{slug}', [CategoryController::class, 'show'])->name('category.show');

Route::get('/product/{slug}', [ProductController::class, 'show'])->name('product.show');

// Routes pour les actions des produits
Route::post('/product/add-to-cart', [ProductController::class, 'addToCart'])->name('product.add-to-cart');
Route::post('/product/add-to-wishlist', [ProductController::class, 'addToWishlist'])->name('product.add-to-wishlist');
Route::get('/cart/count', [ProductController::class, 'getCartCount'])->name('cart.count');
Route::get('/wishlist/count', [ProductController::class, 'getWishlistCount'])->name('wishlist.count');



Route::get('/shipping-returns', function () {
    return view('pages.shipping-returns');
})->name('shipping-returns');

Route::get('/privacy-policy', function () {
    return view('pages.privacy-policy');
})->name('privacy-policy');

Route::get('/terms-conditions', function () {
    return view('pages.terms-conditions');
})->name('terms-conditions');

// Routes d'authentification simples
Route::get('/login', function () {
    return view('auth.login');
})->name('login')->middleware('guest');

Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::get('/register', function () {
    return view('auth.register');
})->name('register')->middleware('guest');

Route::post('/register', [AuthController::class, 'register'])->name('register.post');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Routes pour les utilisateurs connectés
Route::middleware(['auth'])->group(function () {
    // Notifications utilisateur
    Route::get('/notifications', [UserNotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/{notification}', [UserNotificationController::class, 'show'])->name('notifications.show');
    Route::post('/notifications/{notification}/mark-as-read', [UserNotificationController::class, 'markAsRead'])->name('notifications.mark-as-read');
    Route::post('/notifications/{notification}/mark-as-unread', [UserNotificationController::class, 'markAsUnread'])->name('notifications.mark-as-unread');
    Route::post('/notifications/mark-all-as-read', [UserNotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-as-read');
    

});

// Sitemap
Route::get('/sitemap.xml', function () {
    $sitemapPath = public_path('sitemap.xml');
    
    if (!File::exists($sitemapPath)) {
        Artisan::call('sitemap:generate');
    }
    
    return response()->file($sitemapPath, [
        'Content-Type' => 'application/xml',
        'Cache-Control' => 'public, max-age=3600'
    ]);
})->name('sitemap');

// Routes du Dashboard Admin (avec accès client pour les factures)
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    
    // Produits
    Route::resource('products', AdminProductController::class);
    Route::post('products/toggle-featured', [AdminProductController::class, 'toggleFeatured'])->name('products.toggle-featured');
    
    // Catégories
    Route::resource('categories', AdminCategoryController::class);
    
    // Ingrédients
    Route::resource('ingredients', IngredientController::class);
    
    // Commandes
    Route::resource('orders', OrderController::class);
    Route::post('orders/{order}/assign-courier', [OrderController::class, 'assignCourier'])->name('orders.assign-courier');
    
        // Notifications
    Route::resource('notifications', NotificationController::class);
    
    // Users
    Route::resource('users', UserController::class);
    
    // Routes pour les factures (reçus de commande)
    Route::resource('invoices', InvoiceController::class);
    Route::get('invoices/{invoice}/download', [InvoiceController::class, 'downloadPdf'])->name('invoices.download');
    
    // Actions de statut pour les reçus
    Route::post('invoices/{invoice}/mark-as-paid', [InvoiceController::class, 'markAsPaid'])->name('admin.invoices.mark-as-paid');
    Route::post('invoices/{invoice}/mark-as-processing', [InvoiceController::class, 'markAsProcessing'])->name('admin.invoices.mark-as-processing');
    Route::post('invoices/{invoice}/mark-as-shipped', [InvoiceController::class, 'markAsShipped'])->name('admin.invoices.mark-as-shipped');
    Route::post('invoices/{invoice}/mark-as-delivered', [InvoiceController::class, 'markAsDelivered'])->name('admin.invoices.mark-as-delivered');
    Route::post('invoices/{invoice}/mark-as-cancelled', [InvoiceController::class, 'markAsCancelled'])->name('admin.invoices.mark-as-cancelled');
    Route::post('invoices/{invoice}/mark-as-refunded', [InvoiceController::class, 'markAsRefunded'])->name('admin.invoices.mark-as-refunded');
    Route::post('invoices/{invoice}/resend', [InvoiceController::class, 'resend'])->name('invoices.resend');

    // Routes pour les actions de statut des factures (admin et customer pour leurs propres factures)
    // Legacy routes supprimées (ancien système de factures)
Route::post('users/{user}/assign-role', [UserController::class, 'assignRole'])->name('users.assign-role');
    
    // Coursiers
    Route::resource('couriers', CourierController::class);
    
    // Messages
Route::resource('messages', MessageController::class);
Route::post('messages/{message}/mark-read', [MessageController::class, 'markAsRead'])->name('messages.mark-read');
Route::post('messages/mark-all-read', [MessageController::class, 'markAllAsRead'])->name('messages.mark-all-read');
    
    // Profil
    Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('profile/image', [ProfileController::class, 'updateImage'])->name('profile.update-image');
    Route::put('profile/info', [ProfileController::class, 'updateInfo'])->name('profile.update-info');
    Route::put('profile/password', [ProfileController::class, 'updatePassword'])->name('profile.update-password');
    
    // Rôles et Permissions
    Route::resource('roles', RoleController::class);
    
    // Paramètres du site
    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('/', [SettingController::class, 'index'])->name('index');
        Route::put('/update-multiple', [SettingController::class, 'updateMultiple'])->name('update-multiple');
        Route::put('/{setting}', [SettingController::class, 'update'])->name('update');
        Route::get('/group/{group}', [SettingController::class, 'showGroup'])->name('group');
        Route::post('/reset-defaults', [SettingController::class, 'resetDefaults'])->name('reset-defaults');
        Route::get('/export', [SettingController::class, 'export'])->name('export');
        Route::post('/import', [SettingController::class, 'import'])->name('import');
    });
    
    // Pages CMS
    Route::resource('pages', PageController::class);
    Route::put('pages/{page}/sections', [PageController::class, 'updateSections'])->name('pages.update-sections');
    
    // Membres de l'équipe
    Route::resource('team-members', TeamMemberController::class);
    Route::put('team-members/update-order', [TeamMemberController::class, 'updateOrder'])->name('team-members.update-order');
});
