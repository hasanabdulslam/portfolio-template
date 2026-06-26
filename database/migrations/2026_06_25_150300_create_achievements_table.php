<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('achievements', function (Blueprint $table) {
            $table->id();
            // نص الإنجاز لكل لغة
            $table->text('text_en')->nullable();
            $table->text('text_ar')->nullable();
            $table->text('text_de')->nullable();
            $table->text('text_ckb')->nullable();
            $table->text('text_bad')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('achievements');
    }
};
