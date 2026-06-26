<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('terminal_lines', function (Blueprint $table) {
            $table->id();
            $table->string('type')->default('cmd');  // cmd | output | comment | gap
            $table->text('content')->nullable();      // نص السطر
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('terminal_lines');
    }
};
