<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            // أعمدة العنوان لكل لغة
            $table->string('title_en')->nullable()->after('title');
            $table->string('title_ar')->nullable()->after('title_en');
            $table->string('title_de')->nullable()->after('title_ar');
            $table->string('title_ckb')->nullable()->after('title_de');
            $table->string('title_kmr')->nullable()->after('title_ckb');

            // أعمدة الوصف لكل لغة
            $table->text('description_en')->nullable()->after('description');
            $table->text('description_ar')->nullable()->after('description_en');
            $table->text('description_de')->nullable()->after('description_ar');
            $table->text('description_ckb')->nullable()->after('description_de');
            $table->text('description_kmr')->nullable()->after('description_ckb');
        });
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn([
                'title_en', 'title_ar', 'title_de', 'title_ckb', 'title_kmr',
                'description_en', 'description_ar', 'description_de', 'description_ckb', 'description_kmr',
            ]);
        });
    }
};