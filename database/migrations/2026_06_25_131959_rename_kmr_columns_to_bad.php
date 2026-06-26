<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // services: title_kmr + description_kmr
        Schema::table('services', function (Blueprint $table) {
            $table->renameColumn('title_kmr', 'title_bad');
            $table->renameColumn('description_kmr', 'description_bad');
        });

        // projects: title_kmr + description_kmr
        Schema::table('projects', function (Blueprint $table) {
            $table->renameColumn('title_kmr', 'title_bad');
            $table->renameColumn('description_kmr', 'description_bad');
        });

        // activities: title_kmr + body_kmr
        Schema::table('activities', function (Blueprint $table) {
            $table->renameColumn('title_kmr', 'title_bad');
            $table->renameColumn('body_kmr', 'body_bad');
        });

        // experiences: title_kmr + desc_kmr
        Schema::table('experiences', function (Blueprint $table) {
            $table->renameColumn('title_kmr', 'title_bad');
            $table->renameColumn('desc_kmr', 'desc_bad');
        });
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->renameColumn('title_bad', 'title_kmr');
            $table->renameColumn('description_bad', 'description_kmr');
        });
        Schema::table('projects', function (Blueprint $table) {
            $table->renameColumn('title_bad', 'title_kmr');
            $table->renameColumn('description_bad', 'description_kmr');
        });
        Schema::table('activities', function (Blueprint $table) {
            $table->renameColumn('title_bad', 'title_kmr');
            $table->renameColumn('body_bad', 'body_kmr');
        });
        Schema::table('experiences', function (Blueprint $table) {
            $table->renameColumn('title_bad', 'title_kmr');
            $table->renameColumn('desc_bad', 'desc_kmr');
        });
    }
};