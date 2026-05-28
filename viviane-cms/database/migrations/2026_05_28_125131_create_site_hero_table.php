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
        Schema::create('site_hero', function (Blueprint $table) {
            $table->id();
            $table->string('eyebrow', 200);
            $table->string('role', 150);
            $table->text('headline');
            $table->string('portrait_src', 255);
            $table->string('portrait_alt', 150)->default('Viviane Tobias');
            $table->string('years_value', 20)->default('12+');
            $table->string('years_label', 80)->default('anos de atuação');
            $table->string('cta_primary_label', 80)->default('Entre em contato');
            $table->string('cta_primary_href', 200)->default('#contato');
            $table->string('cta_secondary_label', 80)->default('Ver projetos');
            $table->string('cta_secondary_href', 200)->default('#projetos');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_hero');
    }
};
