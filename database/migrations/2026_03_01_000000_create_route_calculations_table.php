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
        Schema::create('route_calculations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('route_location_1')->constrained('route_locations', 'id');
            $table->foreignUuid('route_location_2')->constrained('route_locations', 'id');
            $table->decimal('distance', 10, 2)->comment('Distance in kilometers');
            $table->timestamps();

            $table->index(['route_location_1', 'route_location_2']);
            $table->unique(['route_location_1', 'route_location_2']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('route_calculations');
    }
};
