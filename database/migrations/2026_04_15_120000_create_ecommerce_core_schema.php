<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name', 50)->unique();
        });

        Schema::create('user_roles', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('role_id');
            $table->primary(['user_id', 'role_id']);
            $table->index('user_id', 'idx_user_roles_user');
            $table->index('role_id', 'idx_user_roles_role');
        });

        Schema::create('addresses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('full_name', 150)->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('city', 100)->nullable();
            $table->text('street')->nullable();
            $table->boolean('is_default')->default(false);
            $table->index('user_id', 'idx_addresses_user');
            $table->index('is_default', 'idx_addresses_default');
        });

        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->string('name', 150)->nullable();
            $table->string('image')->nullable();
            $table->index('parent_id', 'idx_categories_parent');
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('category_id')->nullable();
            $table->string('name', 200)->nullable();
            $table->string('scientific_name', 200)->nullable();
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2)->nullable();
            $table->enum('type', ['plant', 'pot', 'soil', 'vitamin', 'accessory']);
            $table->decimal('rating_avg', 3, 2)->default(0);
            $table->timestamp('created_at')->useCurrent();
            $table->index('category_id', 'idx_products_category');
            $table->index('type', 'idx_products_type');
            $table->index('price', 'idx_products_price');
            $table->index('rating_avg', 'idx_products_rating');
        });

        Schema::create('product_images', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id')->nullable();
            $table->string('url')->nullable();
            $table->index('product_id', 'idx_product_images_product');
        });

        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id')->nullable();
            $table->string('name', 100)->nullable();
            $table->decimal('price', 10, 2)->nullable();
            $table->integer('stock')->default(0);
            $table->index('product_id', 'idx_variants_product');
            $table->index('stock', 'idx_variants_stock');
        });

        Schema::create('product_attributes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id')->nullable();
            $table->string('attribute_key', 100)->nullable();
            $table->text('attribute_value')->nullable();
            $table->index('product_id', 'idx_attributes_product');
            $table->index('attribute_key', 'idx_attributes_key');
        });

        Schema::create('inventory', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id')->nullable();
            $table->unsignedBigInteger('variant_id')->nullable();
            $table->integer('quantity')->default(0);
            $table->integer('reserved')->default(0);
            $table->index('product_id', 'idx_inventory_product');
            $table->index('variant_id', 'idx_inventory_variant');
        });

        Schema::create('inventory_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id')->nullable();
            $table->unsignedBigInteger('variant_id')->nullable();
            $table->enum('type', ['in', 'out', 'reserve', 'release', 'adjustment']);
            $table->integer('quantity')->nullable();
            $table->text('reason')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->index('product_id', 'idx_inventory_logs_product');
            $table->index('type', 'idx_inventory_logs_type');
        });

        Schema::create('carts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->index('user_id', 'idx_carts_user');
        });

        Schema::create('cart_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('cart_id')->nullable();
            $table->unsignedBigInteger('product_id')->nullable();
            $table->unsignedBigInteger('variant_id')->nullable();
            $table->integer('quantity')->nullable();
            $table->index('cart_id', 'idx_cart_items_cart');
            $table->index('product_id', 'idx_cart_items_product');
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('address_id')->nullable();
            $table->decimal('subtotal', 10, 2)->nullable();
            $table->decimal('discount', 10, 2)->nullable();
            $table->decimal('total', 10, 2)->nullable();
            $table->enum('status', ['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled', 'returned'])->default('pending');
            $table->enum('payment_status', ['pending', 'paid', 'failed', 'refunded'])->default('pending');
            $table->timestamp('created_at')->useCurrent();
            $table->index('user_id', 'idx_orders_user');
            $table->index('status', 'idx_orders_status');
            $table->index('payment_status', 'idx_orders_payment');
            $table->index('address_id', 'idx_orders_address');
        });

        Schema::create('order_events', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_id')->nullable();
            $table->string('event_type', 100)->nullable();
            $table->text('data')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->index('order_id', 'idx_order_events_order');
            $table->index('event_type', 'idx_order_events_type');
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_id')->nullable();
            $table->unsignedBigInteger('product_id')->nullable();
            $table->unsignedBigInteger('variant_id')->nullable();
            $table->integer('quantity')->nullable();
            $table->decimal('price', 10, 2)->nullable();
            $table->index('order_id', 'idx_order_items_order');
            $table->index('product_id', 'idx_order_items_product');
        });

        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('product_id')->nullable();
            $table->integer('rating')->nullable();
            $table->text('comment')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->index('product_id', 'idx_reviews_product');
            $table->index('user_id', 'idx_reviews_user');
            $table->index('rating', 'idx_reviews_rating');
        });

        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();
            $table->enum('type', ['percent', 'fixed']);
            $table->decimal('value', 10, 2)->nullable();
            $table->decimal('min_order', 10, 2)->nullable();
            $table->integer('usage_limit')->nullable();
            $table->integer('used_count')->default(0);
            $table->dateTime('expires_at')->nullable();
            $table->index('code', 'idx_coupons_code');
            $table->index('expires_at', 'idx_coupons_expires');
        });

        Schema::create('plant_care', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id')->nullable();
            $table->integer('watering_days')->nullable();
            $table->enum('light_level', ['low', 'medium', 'high'])->nullable();
            $table->enum('humidity_level', ['low', 'medium', 'high'])->nullable();
            $table->text('notes')->nullable();
            $table->index('product_id', 'idx_plant_care_product');
        });

        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('admin_id')->nullable();
            $table->string('title')->nullable();
            $table->text('content')->nullable();
            $table->string('image')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->index('admin_id', 'idx_posts_admin');
        });

        Schema::create('analytics_events', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('product_id')->nullable();
            $table->string('event_type', 100)->nullable();
            $table->text('meta')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->index('user_id', 'idx_analytics_user');
            $table->index('product_id', 'idx_analytics_product');
            $table->index('event_type', 'idx_analytics_type');
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('title')->nullable();
            $table->text('body')->nullable();
            $table->boolean('is_read')->default(false);
            $table->timestamp('created_at')->useCurrent();
            $table->index('user_id', 'idx_notifications_user');
            $table->index('is_read', 'idx_notifications_read');
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('action')->nullable();
            $table->string('table_name', 100)->nullable();
            $table->unsignedBigInteger('record_id')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->index('user_id', 'idx_audit_user');
            $table->index('table_name', 'idx_audit_table');
            $table->index('record_id', 'idx_audit_record');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->index('email', 'idx_users_email');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('analytics_events');
        Schema::dropIfExists('posts');
        Schema::dropIfExists('plant_care');
        Schema::dropIfExists('coupons');
        Schema::dropIfExists('reviews');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('order_events');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('cart_items');
        Schema::dropIfExists('carts');
        Schema::dropIfExists('inventory_logs');
        Schema::dropIfExists('inventory');
        Schema::dropIfExists('product_attributes');
        Schema::dropIfExists('product_variants');
        Schema::dropIfExists('product_images');
        Schema::dropIfExists('products');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('addresses');
        Schema::dropIfExists('user_roles');
        Schema::dropIfExists('roles');
    }
};
