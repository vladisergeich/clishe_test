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
        Schema::create('resource_clishes', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('sequence_number');
            $table->foreignId('clishe_order_plate_id')->constrained()->onDelete('cascade');
            $table->string('order_number')->nullable();
            $table->float('edition')->nullable(); 
            $table->date('edition_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resource_clishes');
    }
};
