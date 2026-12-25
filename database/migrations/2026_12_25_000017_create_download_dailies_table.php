<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('download_dailies', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->foreignId('resume_version_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('count')->default(0);
            $table->timestamps();

            $table->unique(['date', 'resume_version_id']);
            $table->index('date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('download_dailies');
    }
};
