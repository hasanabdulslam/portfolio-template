<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('education', function (Blueprint $table) {
            $table->id();
            $table->string('date_range');     // 2020 – 2024 (لا يُترجم)
            $table->string('institution');    // Cihan University... (لا تُترجم)
            // الشهادة/الدرجة لكل لغة
            $table->string('degree_en')->nullable();
            $table->string('degree_ar')->nullable();
            $table->string('degree_de')->nullable();
            $table->string('degree_ckb')->nullable();
            $table->string('degree_bad')->nullable();
            // الوصف لكل لغة
            $table->text('desc_en')->nullable();
            $table->text('desc_ar')->nullable();
            $table->text('desc_de')->nullable();
            $table->text('desc_ckb')->nullable();
            $table->text('desc_bad')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('education');
    }
};
