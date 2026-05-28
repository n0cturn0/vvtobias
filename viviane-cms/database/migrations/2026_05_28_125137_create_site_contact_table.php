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
        Schema::create('site_contact', function (Blueprint $table) {
            $table->id();
            $table->string('section_label', 100);
            $table->string('title_before', 100);
            $table->string('title_em', 100);
            $table->string('title_after', 150);
            $table->string('wa_group_url', 500);
            $table->string('wa_eyebrow', 150);
            $table->string('wa_title', 200);
            $table->string('wa_cta', 80);
            $table->string('wa_helper', 200);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_contact');
    }
};
