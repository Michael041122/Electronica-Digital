<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('solution_packages', function (Blueprint $table) {
            $table->id();
            $table->string('sector', 60);
            $table->string('sector_tag', 80)->nullable();
            $table->string('sector_title', 150)->nullable();
            $table->string('sector_icon', 60)->nullable();
            $table->string('card_style', 20)->default('dark');
            $table->string('title', 150);
            $table->string('short_description', 255)->nullable();
            $table->string('whatsapp_name', 150)->nullable();
            $table->text('whatsapp_details')->nullable();
            $table->string('price_label', 60)->default('Consultar');
            $table->string('image_url', 255)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['sector', 'is_active', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('solution_packages');
    }
};
