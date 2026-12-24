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
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('full_name');
            $table->string('slug')->unique();
            $table->string('headline');
            $table->string('subheadline')->nullable();
            $table->text('short_bio')->nullable();
            $table->longText('long_bio')->nullable();
            $table->string('city')->nullable();
            $table->string('country')->nullable();
            $table->string('public_email')->nullable();
            $table->string('phone')->nullable();
            $table->string('availability')->nullable();
            $table->timestamps();

            $table->index('slug');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
