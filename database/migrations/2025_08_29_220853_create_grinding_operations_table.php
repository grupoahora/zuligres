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
        Schema::create('grinding_operations', function (Blueprint $table) {
            $table->id();
            $table->decimal('init_weight', 10, 2);
            $table->decimal('final_weight', 10, 2)->nullable();
            $table->decimal('init_frequency', 10, 2);
            $table->decimal('final_frequency', 10, 2)->nullable();
            $table->foreignId('silo_id')->nullable()->constrained('silos')->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('grinding_operations');
    }
};
