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
        Schema::create('clishe_orders', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('sequence_number')->default(0);
            $table->foreignId('macro_order_id')->constrained()->onDelete('cascade');
            $table->unsignedBigInteger('order_id')->nullable();
            $table->unsignedBigInteger('profile_id')->nullable();
            $table->unsignedBigInteger('status_id')->nullable();
            $table->unsignedBigInteger('condition_id')->default(1);
            $table->text('note')->nullable();
            $table->unsignedBigInteger('designer_id')->nullable();
            $table->unsignedBigInteger('vendor_id')->nullable();
            $table->unsignedBigInteger('format_shaft_id')->nullable();
            $table->unsignedBigInteger('layout_template_id')->nullable();
            $table->integer('streams_on_plate')->nullable(); 
            $table->integer('colors_quantity')->nullable(); 
            $table->integer('clishe_quantity')->nullable(); 
            $table->integer('plate_width')->nullable(); 
            $table->jsonb('cuts')->default(json_encode([
                'first' => null,
                'second' => null,
            ]));
            $table->jsonb('distance_cut')->default(json_encode([
                'first' => null,
                'second' => null,
            ]));
            $table->jsonb('layout_offsets')->default(json_encode([
                'first' => null,
                'second' => null,
                'pdf' => false,
            ]));
            $table->jsonb('parameters')->default(json_encode([
                'trimbox' => false,
                'without_cutting_marks' => true,   
                'reversal' => false, 
                'wide_rails' => false,    
                'glue_len' => false,    
                'cs' => false,    
                'fa' => false,    
                'conti' => false,    
            ]));
            $table->jsonb('comments')->default(json_encode([
                'internal_comment' => null,
                'designer_comment' => null,
                'clishe_comment' => null,
                'feedback' => null,
                'feedback_previous_order' => null,
            ]));
            $table->date('layout_date')->nullable();
            $table->unsignedBigInteger('clishe_request_user_id')->nullable();
            $table->date('clishe_request_date')->nullable();
            $table->date('arrival_date')->nullable();
            $table->string('arrival_time')->nullable();
            $table->unsignedBigInteger('previous_clishe_order_id')->nullable();
            $table->unsignedBigInteger('repeat_clishe_order_id')->nullable();
            $table->boolean('experiment')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clishe_orders');
    }
};
