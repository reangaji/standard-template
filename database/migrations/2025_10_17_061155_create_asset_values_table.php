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
        Schema::create('asset_values', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->constrained()->cascadeOnDelete();
            $table->foreignId('asset_attribute_id')->constrained()->cascadeOnDelete();
            $table->longText('value')->nullable();   // text terenkripsi / path file / nilai mentah
            $table->timestamps();

            $table->unique(['asset_id', 'asset_attribute_id']); // 1 atribut per aset
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asset_values');
    }
};
