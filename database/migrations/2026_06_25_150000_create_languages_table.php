<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('languages', function (Blueprint $table) {
            $table->id();
            // اسم اللغة + مستواها — لكل لغة من لغات الواجهة
            $table->string('name_en')->nullable();
            $table->string('name_ar')->nullable();
            $table->string('name_de')->nullable();
            $table->string('name_ckb')->nullable();
            $table->string('name_bad')->nullable();
            $table->string('level_en')->nullable();
            $table->string('level_ar')->nullable();
            $table->string('level_de')->nullable();
            $table->string('level_ckb')->nullable();
            $table->string('level_bad')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('languages');
    }
};
