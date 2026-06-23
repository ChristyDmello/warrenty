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
            $table->integer('group_id')->nullable();
            $table->string('username', 100)->nullable();
            $table->string('password', 64)->nullable();
            $table->string('title', 45)->nullable();
            $table->text('firstname')->nullable();
            $table->string('middlename', 45)->nullable();
            $table->string('lastname', 45)->nullable();
            $table->string('gender', 45)->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('email', 45)->nullable();
            $table->string('mobile', 45)->nullable();
            $table->string('telephone', 45)->nullable();
            $table->string('avatar', 255)->nullable();
            $table->text('avatar_path')->nullable();
            $table->tinyInteger('login_attempt')->nullable();
            $table->dateTime('last_login')->nullable();
            $table->string('activation', 50)->nullable();
            $table->tinyInteger('email_verified')->nullable();
            $table->tinyInteger('sms_verified')->nullable();
            $table->rememberToken();
            $table->tinyInteger('is_active')->nullable();
            $table->integer('activated_by')->nullable();
            $table->bigInteger('last_activity')->nullable();
            $table->integer('created_by')->nullable();
            $table->integer('updated_by')->nullable();
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrent()->useCurrentOnUpdate();
            $table->string('device_token', 200)->nullable();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
