<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add extra columns to posts table
        Schema::table('posts', function (Blueprint $table) {
            $table->string('slug', 220)->nullable()->after('title');
            $table->text('excerpt')->nullable()->after('content');
        });

        // FAQs
        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            $table->string('question', 500);
            $table->text('answer');
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        // Consultations (Design Your Space)
        Schema::create('consultations', function (Blueprint $table) {
            $table->id();
            $table->string('name', 200);
            $table->string('email', 200);
            $table->string('phone', 50)->nullable();
            $table->string('space_type', 100)->nullable();
            $table->string('budget', 100)->nullable();
            $table->text('message')->nullable();
            $table->enum('status', ['pending', 'reviewed', 'completed', 'cancelled'])->default('pending');
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consultations');
        Schema::dropIfExists('faqs');
        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn(['slug', 'excerpt']);
        });
    }
};
