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
        Schema::create('site_brand', function (Blueprint $table) {
            $table->id();
            $table->string('initials', 10)->default('VT');
            $table->string('name', 100)->default('Viviane Tobias');
            $table->string('tagline', 150)->default('Assessoria • Projetos');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_brand');
    }
};
