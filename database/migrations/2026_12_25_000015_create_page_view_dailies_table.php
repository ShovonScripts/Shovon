<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('page_view_dailies', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('path', 255);
            $table->unsignedInteger('views')->default(0);
            $table->unsignedInteger('unique_estimate')->default(0);
            $table->timestamps();

            $table->unique(['date', 'path']);
            $table->index('date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('page_view_dailies');
    }
};
