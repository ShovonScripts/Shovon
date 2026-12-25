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
        Schema::create('resume_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('resume_variant_id')->constrained()->cascadeOnDelete();
            $table->string('itemable_type', 60);
            $table->unsignedBigInteger('itemable_id');
            $table->string('section', 40);
            $table->text('override_text')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['resume_variant_id', 'itemable_type', 'itemable_id'], 'resume_items_unique_target');
            $table->index(['itemable_type', 'itemable_id']);
            $table->index(['resume_variant_id', 'section', 'sort_order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resume_items');
    }
};
