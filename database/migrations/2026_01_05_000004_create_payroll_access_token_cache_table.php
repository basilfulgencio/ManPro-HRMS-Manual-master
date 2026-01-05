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
        Schema::create('payroll_access_token_cache', function (Blueprint $table) {
            // id BIGINT PK
            $table->bigIncrements('id');

            // token_hash CHAR(64) NOT NULL (SHA-256 hex; store hash only)
            $table->char('token_hash', 64)->unique();

            // payroll_user_id BIGINT UNSIGNED NOT NULL
            $table->unsignedBigInteger('payroll_user_id')->index();

            // role ENUM('Employee','Admin') NOT NULL
            $table->enum('role', ['Employee', 'Admin']);

            // expires_at DATETIME NOT NULL
            $table->dateTime('expires_at')->index();

            // last_validated_at DATETIME NULL
            $table->dateTime('last_validated_at')->nullable();

            // created_at DATETIME, updated_at DATETIME
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payroll_access_token_cache');
    }
};


