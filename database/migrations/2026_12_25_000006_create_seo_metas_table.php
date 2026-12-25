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
        Schema::create('seo_metas', function (Blueprint $table) {
            $table->id();
            $table->string('page_key', 60)->nullable()->unique();
            $table->string('seoable_type', 60)->nullable();
            $table->unsignedBigInteger('seoable_id')->nullable();
            $table->string('title', 180)->nullable();
            $table->string('description', 320)->nullable();
            $table->string('canonical_url', 255)->nullable();
            $table->boolean('noindex')->default(false);
            $table->timestamps();

            $table->index(['seoable_type', 'seoable_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seo_metas');
    }
};
