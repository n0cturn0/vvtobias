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
        Schema::create('site_about', function (Blueprint $table) {
            $table->id();
            $table->string('section_label', 100);
            $table->string('title_before', 100);
            $table->string('title_em', 100);
            $table->string('title_after', 150);
            $table->text('lede');
            $table->text('paragraph_1');
            $table->text('paragraph_2')->nullable();
            $table->string('signature', 100);
            $table->string('visual_src', 255);
            $table->string('visual_alt', 150)->default('Viviane Tobias');
            $table->text('quote_text');
            $table->string('quote_source', 150);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_about');
    }
};
