<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('certifications', function (Blueprint $table) {
            $table->id();
            $table->string('issuer')->nullable();   // الجهة المانحة (لا تُترجم)
            $table->string('year')->nullable();      // السنة (لا تُترجم)
            $table->string('link')->nullable();      // رابط الشهادة (اختياري)
            $table->string('image')->nullable();     // صورة الشهادة (اختياري)
            // اسم الشهادة لكل لغة
            $table->string('name_en')->nullable();
            $table->string('name_ar')->nullable();
            $table->string('name_de')->nullable();
            $table->string('name_ckb')->nullable();
            $table->string('name_bad')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('certifications');
    }
};
