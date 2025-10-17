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
        Schema::create('asset_attributes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_category_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('code');
            $table->unique(['asset_category_id', 'code']);
            $table->enum('type', ['text', 'number', 'date', 'boolean', 'dropdown', 'file']);
            $table->json('options')->nullable();             // untuk dropdown
            $table->boolean('is_encrypted')->default(false); // jika true, disimpan terenkripsi
            $table->boolean('is_masked')->default(false);    // jika true, masking saat tampil
            $table->enum('classification', ['biasa','terbatas','rahasia'])->default('biasa');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asset_attributes');
    }
};
