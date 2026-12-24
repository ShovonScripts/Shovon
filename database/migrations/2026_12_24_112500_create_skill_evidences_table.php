<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('skill_evidences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('skill_id')->constrained()->cascadeOnDelete();
            $table->string('evidenceable_type', 60);
            $table->unsignedBigInteger('evidenceable_id');
            $table->text('note')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['skill_id', 'evidenceable_type', 'evidenceable_id'], 'skill_evidences_unique');
            $table->index(['evidenceable_type', 'evidenceable_id'], 'skill_evidences_morph_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('skill_evidences');
    }
};
