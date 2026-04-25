<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();

            // Core auth
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');

            // Role & status
            $table->enum('role', ['user', 'admin'])->default('user');
            $table->boolean('is_active')->default(true);

            // Profile
            $table->string('phone', 20)->nullable();
            $table->string('avatar')->nullable();      // relative path or URL
            $table->text('address')->nullable();
            $table->string('city', 100)->nullable();
            $table->string('postal_code', 20)->nullable();

            // OAuth
            $table->string('google_id')->nullable()->unique();
            $table->string('facebook_id')->nullable()->unique();

            $table->rememberToken();
            $table->timestamps();

            // Indexes for common lookups
            $table->index('role');
            $table->index('is_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
