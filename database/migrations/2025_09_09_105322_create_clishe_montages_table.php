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
        Schema::create('clishe_montages', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('stream_number');
            $table->foreignId('clishe_order_id')->constrained()->onDelete('cascade');
            $table->string('order_number')->nullable();
            $table->date('montage_date')->nullable();
            $table->string('montage_shift')->nullable();
            $table->string('montage_user')->nullable();
            $table->text('montage_note')->nullable();
            $table->date('dismantling_date')->nullable();
            $table->string('dismantling_shift')->nullable();
            $table->string('dismantling_user')->nullable();
            $table->text('dismantling_note')->nullable();
            $table->string('place')->nullable();
            $table->text('comment')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clishe_montages');
    }
};
