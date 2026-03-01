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
        Schema::create('drivers', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('full_name');
            $table->string('phone_number');
            $table->enum('license_type', [
                'B',      
                'B+E',    
                'AM',     
                'A1',     
                'A2',     
                'A',      
                'C1',     
                'C1+E',   
                'C',      
                'C+E',    
                'D1',     
                'D1+E',   
                'D',      
                'D+E',    
                'T',      
                'L',      
            ]);
            $table->string('home_base_location');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('drivers');
    }
};
