<?php

use App\Http\Controllers\AddressController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\AuditController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\ConversationController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderEventController;
use App\Http\Controllers\PlantCareController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProductAttributeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductImageController;
use App\Http\Controllers\ProductVariantController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\SupportTicketController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {

    // ─── Auth (public) ────────────────────────────────────────────────────────
    Route::prefix('auth')->controller(AuthController::class)->group(function () {
        Route::post('/register', 'register');
        Route::post('/login',    'login');
        Route::post('/logout',   'logout')->middleware('auth:sanctum');
        Route::get('/me',        'me')->middleware('auth:sanctum');
    });

    // ─── Public product/catalog routes ────────────────────────────────────────
    Route::get('/products',                               [ProductController::class, 'index']);
    Route::get('/products/{id}',                          [ProductController::class, 'show']);
    Route::get('/products-search',                        [ProductController::class, 'search']);
    Route::get('/products/filter/category/{categoryId}',  [ProductController::class, 'filterByCategory']);
    Route::get('/products/filter/type/{type}',            [ProductController::class, 'filterByType']);
    Route::get('/products-recommended',                   [ProductController::class, 'recommended']);
    Route::get('/products/{id}/variants',                 [ProductVariantController::class, 'index']);
    Route::get('/products/{id}/attributes',               [ProductAttributeController::class, 'index']);
    Route::get('/products/{id}/reviews',                  [ReviewController::class, 'index']);

    Route::get('/categories', [CategoryController::class, 'index']);

    // ─── Public posts (journal) ────────────────────────────────────────────────
    Route::get('/posts',      [PostController::class, 'index']);
    Route::get('/posts/{id}', [PostController::class, 'show']);

    // ─── Public FAQs ──────────────────────────────────────────────────────────
    Route::get('/faqs', [FaqController::class, 'index']);

    // ─── Public consultation (Design Your Space) ───────────────────────────────
    Route::post('/consultations', [ConsultationController::class, 'store']);

    // ─── Settings (public read) ───────────────────────────────────────────────
    Route::get('/settings', [SettingsController::class, 'index']);

    // ─── Authenticated routes ─────────────────────────────────────────────────
    Route::middleware('auth:sanctum')->group(function () {

        // Cart (user-specific, requires auth)
        Route::prefix('cart')->controller(CartController::class)->group(function () {
            Route::get('/',       'getCart');
            Route::post('/add',   'addItem');
            Route::put('/update', 'updateItem');
            Route::delete('/remove', 'removeItem');
            Route::delete('/clear',  'clearCart');
        });

        // Orders
        Route::get('/orders',              [OrderController::class, 'index']);
        Route::get('/orders/{id}',         [OrderController::class, 'show']);
        Route::post('/orders',             [OrderController::class, 'store']);
        Route::put('/orders/{id}/status',  [OrderController::class, 'updateStatus']);
        Route::post('/orders/{id}/cancel', [OrderController::class, 'cancel']);
        Route::get('/orders/{id}/events',  [OrderEventController::class, 'index']);

        // Reviews
        Route::post('/reviews',         [ReviewController::class, 'store']);
        Route::delete('/reviews/{id}',  [ReviewController::class, 'destroy']);

        // Addresses
        Route::apiResource('addresses', AddressController::class)->only(['index', 'store', 'update', 'destroy']);

        // Notifications
        Route::get('/notifications',         [NotificationController::class, 'index']);
        Route::post('/notifications/read',   [NotificationController::class, 'markAsRead']);

        // Chat
        Route::prefix('chat')->group(function () {
            Route::get('/conversations',           [ConversationController::class, 'index']);
            Route::get('/conversations/{id}',      [ConversationController::class, 'show']);
            Route::post('/conversations/start',    [ConversationController::class, 'createOrGet']);
            Route::get('/messages/{conversationId}', [MessageController::class, 'index']);
            Route::post('/messages',               [MessageController::class, 'store']);
            Route::post('/messages/read',          [MessageController::class, 'markAsRead']);
        });

        // Settings (write)
        Route::post('/settings',                   [SettingsController::class, 'upsert']);
        Route::post('/settings/change-password',   [SettingsController::class, 'changePassword']);
        Route::post('/settings/sub-admins',        [SettingsController::class, 'createSubAdmin']);

        // Users / Roles
        Route::apiResource('users', UserController::class)->only(['index', 'show', 'update', 'destroy']);
        Route::get('/roles',              [RoleController::class, 'index']);
        Route::post('/roles',             [RoleController::class, 'store']);
        Route::post('/users/{id}/roles',  [RoleController::class, 'assignRoleToUser']);

        // Admin: products (write)
        Route::post('/products',              [ProductController::class, 'store']);
        Route::put('/products/{id}',          [ProductController::class, 'update']);
        Route::delete('/products/{id}',       [ProductController::class, 'destroy']);
        Route::post('/products/{id}/images',  [ProductImageController::class, 'store']);
        Route::delete('/product-images/{id}', [ProductImageController::class, 'destroy']);

        Route::post('/products/{id}/variants',  [ProductVariantController::class, 'store']);
        Route::put('/variants/{id}',            [ProductVariantController::class, 'update']);
        Route::delete('/variants/{id}',         [ProductVariantController::class, 'destroy']);

        Route::post('/products/{id}/attributes', [ProductAttributeController::class, 'store']);

        // Admin: categories (write)
        Route::post('/categories',         [CategoryController::class, 'store']);
        Route::put('/categories/{id}',     [CategoryController::class, 'update']);
        Route::delete('/categories/{id}',  [CategoryController::class, 'destroy']);

        // Admin: inventory
        Route::get('/inventory/{productId}',     [InventoryController::class, 'getStock']);
        Route::post('/inventory/add',            [InventoryController::class, 'addStock']);
        Route::post('/inventory/reserve',        [InventoryController::class, 'reserveStock']);
        Route::post('/inventory/release',        [InventoryController::class, 'releaseStock']);

        // Coupons
        Route::get('/coupons',               [CouponController::class, 'index']);
        Route::post('/coupons',              [CouponController::class, 'store']);
        Route::post('/coupons/apply',        [CouponController::class, 'apply']);
        Route::patch('/coupons/{id}/toggle', [CouponController::class, 'toggle']);
        Route::delete('/coupons/{id}',       [CouponController::class, 'destroy']);

        // Customers
        Route::get('/customers',      [CustomerController::class, 'index']);
        Route::get('/customers/{id}', [CustomerController::class, 'show']);

        // Support tickets
        Route::get('/support/tickets',                    [SupportTicketController::class, 'index']);
        Route::patch('/support/tickets/{id}/status',      [SupportTicketController::class, 'updateStatus']);

        // Plant care
        Route::get('/plants/{id}/care',  [PlantCareController::class, 'show']);
        Route::post('/plants/{id}/care', [PlantCareController::class, 'store']);
        Route::put('/plants/{id}/care',  [PlantCareController::class, 'update']);

        // Admin: journal (write)
        Route::post('/posts',         [PostController::class, 'store']);
        Route::put('/posts/{id}',     [PostController::class, 'update']);
        Route::delete('/posts/{id}',  [PostController::class, 'destroy']);

        // Admin: FAQs (write)
        Route::post('/faqs',         [FaqController::class, 'store']);
        Route::put('/faqs/{id}',     [FaqController::class, 'update']);
        Route::delete('/faqs/{id}',  [FaqController::class, 'destroy']);

        // Admin: consultations
        Route::get('/consultations',               [ConsultationController::class, 'index']);
        Route::patch('/consultations/{id}/status', [ConsultationController::class, 'updateStatus']);

        // Admin analytics
        Route::get('/admin/analytics',       [AnalyticsController::class, 'dashboard']);
        Route::get('/admin/dashboard',       [AnalyticsController::class, 'salesStats']);
        Route::get('/admin/products-stats',  [AnalyticsController::class, 'productStats']);
        Route::get('/admin/user-stats',      [AnalyticsController::class, 'userStats']);

        // Audit logs
        Route::get('/admin/audit-logs', [AuditController::class, 'index']);
    });
});
