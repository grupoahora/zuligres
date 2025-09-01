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
        Schema::create('extrusion_operations', function (Blueprint $table) {
            $table->id();
            //posible parametro de humedad en porcentaje 
            $table->date('date');
            $table->time('init_time');
            $table->time('end_time');
            $table->decimal('hourmeter_1', 10, 2);
            $table->decimal('hourmeter_2', 10, 2);
            $table->foreignId('reference_version_id')->nullable()->constrained('reference_versions')->nullOnDelete();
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
        Schema::dropIfExists('extrusion_operations');
    }
};
