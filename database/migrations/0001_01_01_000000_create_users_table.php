<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();

            // User Details
            $table->string('mobile')->unique();
            $table->string('email')->unique();
            $table->longText('profile_image');
            $table->string('password');

            // Email OTP
            $table->string('email_otp')->nullable();
            $table->timestamp('email_otp_generated_at')->nullable();
            $table->boolean('email_otp_used')->default(false);

            // Mobile OTP
            $table->string('mobile_otp')->nullable();
            $table->timestamp('mobile_otp_generated_at')->nullable();
            $table->boolean('mobile_otp_used')->default(false);

            // Login Tracking
            $table->integer('login_count')->default(0);

            // Laravel timestamps
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};