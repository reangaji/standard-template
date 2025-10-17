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
        Schema::create('asset_attribute_role_permissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_attribute_id')->constrained()->cascadeOnDelete();
            $table->string('role_name');                 // nama role (sesuai spatie)
            $table->boolean('can_view_encrypted')->default(false);
            $table->boolean('can_view_classified')->default(false);
            $table->timestamps();

            // Ganti nama index unik agar lebih pendek
            $table->unique(['asset_attribute_id', 'role_name'], 'attr_role_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asset_attribute_role_permissions');
    }
};
