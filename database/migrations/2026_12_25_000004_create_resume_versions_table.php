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
        Schema::create('resume_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('resume_variant_id')->constrained()->cascadeOnDelete();
            $table->string('version', 20);
            $table->string('label', 120)->nullable();
            $table->json('snapshot');
            $table->string('pdf_path', 255)->nullable();
            $table->string('pdf_status', 20)->default('pending');
            $table->text('pdf_error')->nullable();
            $table->boolean('is_public')->default(false);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['resume_variant_id', 'version']);
            $table->index(['resume_variant_id', 'is_public']);
            $table->index('pdf_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resume_versions');
    }
};
