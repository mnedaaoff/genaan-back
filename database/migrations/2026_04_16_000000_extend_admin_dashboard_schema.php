<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // -----------------------------
        // RBAC: permissions
        // -----------------------------
        Schema::create('permissions', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->string('group', 100)->nullable();
        });

        Schema::create('role_permissions', function (Blueprint $table) {
            $table->unsignedBigInteger('role_id');
            $table->unsignedBigInteger('permission_id');
            $table->primary(['role_id', 'permission_id']);
            $table->index('role_id', 'idx_role_permissions_role');
            $table->index('permission_id', 'idx_role_permissions_permission');
        });

        Schema::create('user_permissions', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('permission_id');
            $table->enum('effect', ['allow', 'deny'])->default('allow');
            $table->primary(['user_id', 'permission_id']);
            $table->index('user_id', 'idx_user_permissions_user');
            $table->index('permission_id', 'idx_user_permissions_permission');
            $table->index('effect', 'idx_user_permissions_effect');
        });

        // -----------------------------
        // Customers (supports guest orders)
        // -----------------------------
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('full_name', 150)->nullable();
            $table->string('email', 150)->nullable();
            $table->string('phone', 30)->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->unique('user_id');
            $table->index('email', 'idx_customers_email');
            $table->index('phone', 'idx_customers_phone');
        });

        // -----------------------------
        // Coupon usages (normalized usage tracking)
        // -----------------------------
        Schema::create('coupon_usages', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('coupon_id');
            $table->unsignedBigInteger('order_id')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('customer_id')->nullable();
            $table->timestamp('used_at')->useCurrent();

            $table->index('coupon_id', 'idx_coupon_usages_coupon');
            $table->index('order_id', 'idx_coupon_usages_order');
            $table->index('user_id', 'idx_coupon_usages_user');
            $table->index('customer_id', 'idx_coupon_usages_customer');
            $table->index('used_at', 'idx_coupon_usages_used_at');
        });

        // -----------------------------
        // Referrals
        // -----------------------------
        Schema::create('referral_codes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_user_id')->nullable();
            $table->string('code', 50)->unique();
            $table->integer('max_uses')->nullable();
            $table->integer('used_count')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamp('created_at')->useCurrent();

            $table->index('owner_user_id', 'idx_referral_codes_owner');
            $table->index('is_active', 'idx_referral_codes_active');
        });

        Schema::create('referral_code_usages', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('referral_code_id');
            $table->unsignedBigInteger('order_id')->nullable();
            $table->unsignedBigInteger('referred_user_id')->nullable();
            $table->unsignedBigInteger('referred_customer_id')->nullable();
            $table->timestamp('used_at')->useCurrent();

            $table->index('referral_code_id', 'idx_referral_usage_code');
            $table->index('order_id', 'idx_referral_usage_order');
            $table->index('referred_user_id', 'idx_referral_usage_user');
            $table->index('referred_customer_id', 'idx_referral_usage_customer');
            $table->index('used_at', 'idx_referral_usage_used_at');
        });

        // -----------------------------
        // Support tickets (chat messages already live in `messages`)
        // -----------------------------
        Schema::create('support_tickets', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_uid', 30)->unique(); // e.g. TKT-2026-000123
            $table->unsignedBigInteger('conversation_id')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('customer_id')->nullable();
            $table->string('subject', 200)->nullable();
            $table->enum('status', ['pending', 'resolved', 'not_solved'])->default('pending');
            $table->enum('priority', ['low', 'normal', 'high', 'urgent'])->default('normal');
            $table->timestamp('last_message_at')->nullable();
            $table->timestamps();

            $table->index('conversation_id', 'idx_support_tickets_conversation');
            $table->index('user_id', 'idx_support_tickets_user');
            $table->index('customer_id', 'idx_support_tickets_customer');
            $table->index('status', 'idx_support_tickets_status');
            $table->index('priority', 'idx_support_tickets_priority');
            $table->index('last_message_at', 'idx_support_tickets_last_message_at');
        });

        // -----------------------------
        // Settings (key/value)
        // -----------------------------
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key', 150)->unique();
            $table->text('value')->nullable();
            $table->string('type', 30)->default('string'); // string|int|bool|json
            $table->timestamp('updated_at')->useCurrent();
        });

        // -----------------------------
        // Activity logs (richer than existing audit_logs)
        // -----------------------------
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('actor_user_id')->nullable();
            $table->string('event', 150);
            $table->string('subject_type', 150)->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->text('properties')->nullable(); // JSON payload
            $table->string('ip', 45)->nullable();
            $table->string('user_agent', 255)->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index('actor_user_id', 'idx_activity_actor');
            $table->index('event', 'idx_activity_event');
            $table->index(['subject_type', 'subject_id'], 'idx_activity_subject');
            $table->index('created_at', 'idx_activity_created_at');
        });

        // -----------------------------
        // Returns tracking
        // -----------------------------
        Schema::create('order_returns', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_id');
            $table->enum('status', ['requested', 'approved', 'rejected', 'received', 'refunded'])->default('requested');
            $table->text('reason')->nullable();
            $table->decimal('refund_amount', 10, 2)->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->nullable();

            $table->index('order_id', 'idx_order_returns_order');
            $table->index('status', 'idx_order_returns_status');
        });

        Schema::create('order_return_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_return_id');
            $table->unsignedBigInteger('order_item_id')->nullable();
            $table->unsignedBigInteger('product_id')->nullable();
            $table->unsignedBigInteger('variant_id')->nullable();
            $table->integer('quantity')->nullable();
            $table->decimal('refund_amount', 10, 2)->nullable();

            $table->index('order_return_id', 'idx_return_items_return');
            $table->index('order_item_id', 'idx_return_items_order_item');
            $table->index('product_id', 'idx_return_items_product');
        });

        // -----------------------------
        // Extend existing core tables (additive)
        // -----------------------------
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_admin')->default(false);
            $table->timestamp('last_login_at')->nullable();
            $table->string('last_login_ip', 45)->nullable();
            $table->timestamp('updated_at')->nullable();

            $table->index('is_admin', 'idx_users_is_admin');
            $table->index('last_login_at', 'idx_users_last_login_at');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->string('slug', 220)->nullable();
            $table->string('sku', 80)->nullable();
            $table->boolean('is_active')->default(true);
            $table->decimal('compare_at_price', 10, 2)->nullable();
            $table->timestamp('updated_at')->nullable();

            $table->unique('sku');
            $table->index('slug', 'idx_products_slug');
            $table->index('is_active', 'idx_products_active');
        });

        Schema::table('product_images', function (Blueprint $table) {
            $table->boolean('is_primary')->default(false);
            $table->integer('sort_order')->default(0);

            $table->index(['product_id', 'is_primary'], 'idx_product_images_primary');
            $table->index(['product_id', 'sort_order'], 'idx_product_images_sort');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->string('order_number', 30)->nullable();
            $table->unsignedBigInteger('customer_id')->nullable();
            $table->unsignedBigInteger('coupon_id')->nullable();
            $table->unsignedBigInteger('referral_code_id')->nullable();
            $table->decimal('shipping', 10, 2)->default(0);
            $table->decimal('tax', 10, 2)->default(0);
            $table->string('currency', 3)->default('USD');
            $table->timestamp('updated_at')->nullable();

            $table->unique('order_number');
            $table->index('customer_id', 'idx_orders_customer');
            $table->index('coupon_id', 'idx_orders_coupon');
            $table->index('referral_code_id', 'idx_orders_referral');
            $table->index('created_at', 'idx_orders_created_at');
        });

        Schema::table('coupons', function (Blueprint $table) {
            $table->boolean('is_active')->default(true);
            $table->dateTime('starts_at')->nullable();
            $table->timestamp('updated_at')->nullable();

            $table->index('is_active', 'idx_coupons_active');
            $table->index('starts_at', 'idx_coupons_starts');
        });
    }

    public function down(): void
    {
        Schema::table('coupons', function (Blueprint $table) {
            $table->dropIndex('idx_coupons_active');
            $table->dropIndex('idx_coupons_starts');
            $table->dropColumn(['is_active', 'starts_at', 'updated_at']);
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropUnique(['order_number']);
            $table->dropIndex('idx_orders_customer');
            $table->dropIndex('idx_orders_coupon');
            $table->dropIndex('idx_orders_referral');
            $table->dropIndex('idx_orders_created_at');
            $table->dropColumn([
                'order_number',
                'customer_id',
                'coupon_id',
                'referral_code_id',
                'shipping',
                'tax',
                'currency',
                'updated_at',
            ]);
        });

        Schema::table('product_images', function (Blueprint $table) {
            $table->dropIndex('idx_product_images_primary');
            $table->dropIndex('idx_product_images_sort');
            $table->dropColumn(['is_primary', 'sort_order']);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropUnique(['sku']);
            $table->dropIndex('idx_products_slug');
            $table->dropIndex('idx_products_active');
            $table->dropColumn(['slug', 'sku', 'is_active', 'compare_at_price', 'updated_at']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex('idx_users_is_admin');
            $table->dropIndex('idx_users_last_login_at');
            $table->dropColumn(['is_admin', 'last_login_at', 'last_login_ip', 'updated_at']);
        });

        Schema::dropIfExists('order_return_items');
        Schema::dropIfExists('order_returns');
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('settings');
        Schema::dropIfExists('support_tickets');
        Schema::dropIfExists('referral_code_usages');
        Schema::dropIfExists('referral_codes');
        Schema::dropIfExists('coupon_usages');
        Schema::dropIfExists('customers');
        Schema::dropIfExists('user_permissions');
        Schema::dropIfExists('role_permissions');
        Schema::dropIfExists('permissions');
    }
};

