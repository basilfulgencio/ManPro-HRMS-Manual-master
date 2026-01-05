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
        Schema::create('manual_page_revisions', function (Blueprint $table) {
            // id BIGINT PK
            $table->bigIncrements('id');

            // manual_page_id BIGINT NOT NULL (FK → manual_pages.id, ON DELETE CASCADE)
            $table->foreignId('manual_page_id')
                ->constrained('manual_pages')
                ->cascadeOnDelete();

            // edited_by_user_id BIGINT UNSIGNED NULL (Payroll user id)
            $table->unsignedBigInteger('edited_by_user_id')->nullable();

            // content_snapshot LONGTEXT NOT NULL
            $table->longText('content_snapshot');

            // edit_note VARCHAR(255) NULL
            $table->string('edit_note', 255)->nullable();

            // created_at DATETIME NOT NULL
            $table->dateTime('created_at');

            // INDEX(manual_page_id, created_at)
            $table->index(['manual_page_id', 'created_at'], 'manual_page_revisions_manual_page_id_created_at_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('manual_page_revisions');
    }
};



