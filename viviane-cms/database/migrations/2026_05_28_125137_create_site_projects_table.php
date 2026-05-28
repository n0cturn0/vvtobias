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
        Schema::create('site_projects', function (Blueprint $table) {
            $table->id();
            $table->enum('size', ['big', 'med', 'tall', 'wide', 'sm'])->default('med');
            $table->string('src', 255);
            $table->string('alt', 150);
            $table->string('tag', 80);
            $table->string('year', 10);
            $table->string('title', 150);
            $table->text('description');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_projects');
    }
};
