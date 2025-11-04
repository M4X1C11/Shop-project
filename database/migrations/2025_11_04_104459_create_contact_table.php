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
        Schema::create('contact', function (Blueprint $table) {
            $table->id(); // UNSIGNED BIGINT AUTO INCREMENT (PRIMARY KEY)
            $table->string('email', 64); // VARCHAR(64) email
            $table->string('subject', 192); // VARCHAR(192) subject
            $table->text('message'); // TEXT message
            $table->timestamps(); // created_at, updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contact');
    }
};

