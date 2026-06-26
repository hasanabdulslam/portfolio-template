<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('experiences', function (Blueprint $table) {
            $table->id();
            $table->string('date_range');   // مثل 09/2024 – 02/2026 (لا يُترجم)
            $table->string('org');          // المؤسسة (لا تُترجم)
            // العنوان لكل لغة
            $table->string('title_en')->nullable();
            $table->string('title_ar')->nullable();
            $table->string('title_de')->nullable();
            $table->string('title_ckb')->nullable();
            $table->string('title_kmr')->nullable();
            // الوصف لكل لغة
            $table->text('desc_en')->nullable();
            $table->text('desc_ar')->nullable();
            $table->text('desc_de')->nullable();
            $table->text('desc_ckb')->nullable();
            $table->text('desc_kmr')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('experiences');
    }
};