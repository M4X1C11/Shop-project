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
        Schema::create('products', function (Blueprint $table) {
            $table->id(); // Primarni ključ
            $table->string('name'); // Naziv proizvoda
            $table->text('description'); // Opis proizvoda
            $table->integer('amount'); // Količina
            $table->decimal('price', 10, 2); // Cena (npr. 9999.99)
            $table->string('image')->nullable(); // Putanja do slike, može biti null
            $table->timestamps(); // created_at i updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
// domaci: napraviti migraciju= uradjen
//bonus