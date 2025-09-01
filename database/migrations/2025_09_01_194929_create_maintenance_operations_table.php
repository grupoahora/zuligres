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
        Schema::create('maintenance_operations', function (Blueprint $table) {
            $table->id();
            $table->nullableMorphs('maintenance_operationable');
            $table->date('date')->nullable();
            $table->enum('type_maintenance', ['preventive', 'corrective'])->default('preventive');
            $table->time('init_time');
            $table->time('end_time')->nullable();
            $table->text('description')->nullable();
            $table->time('duration')->nullable();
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
        Schema::dropIfExists('maintenance_operations');
    }
};
