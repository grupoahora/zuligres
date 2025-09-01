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
        Schema::create('product_reference_version', function (Blueprint $table) {
            $table->id();
            $table->time('natural_drying');
            $table->decimal('weight', 10, 2);
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->foreignId('reference_version_id')->constrained('reference_versions')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_reference_version');
    }
};
