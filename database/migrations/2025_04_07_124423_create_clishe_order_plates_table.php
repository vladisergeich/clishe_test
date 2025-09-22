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
        Schema::create('clishe_order_plates', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('sequence_number');
            $table->foreignId('clishe_order_id')->constrained()->onDelete('cascade');
            $table->integer('quantity')->nullable(); 
            $table->string('color')->nullable();
            $table->unsignedBigInteger('lineature_id')->nullable();
            $table->unsignedBigInteger('corner_id')->nullable();
            $table->unsignedBigInteger('dot_id')->nullable();
            $table->string('note')->nullable();
            $table->unsignedBigInteger('reason_id')->nullable();
            $table->boolean('super_p')->default(false);
            $table->boolean('quantum')->default(false);
            $table->unique(['sequence_number','clishe_order_id']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clishe_order_plates');
    }
};
