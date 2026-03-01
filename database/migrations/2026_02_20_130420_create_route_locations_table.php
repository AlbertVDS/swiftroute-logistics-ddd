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
        Schema::create('route_locations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('route_id')->constrained('routes');
            $table->integer('stop_order');
            $table->decimal('latitude', 10, 8); 
            $table->decimal('longitude', 10, 8);
            $table->string('address');
            $table->enum('type', ['pickup', 'delivery', 'refuel', 'depot']);
            $table->timestamp('arrival_estimated_at')->nullable();
            $table->timestamp('arrival_actual_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('route_locations');
    }
};
