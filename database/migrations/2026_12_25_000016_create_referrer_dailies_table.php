<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('referrer_dailies', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('referrer_domain', 180);
            $table->unsignedInteger('views')->default(0);
            $table->timestamps();

            $table->unique(['date', 'referrer_domain']);
            $table->index('date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('referrer_dailies');
    }
};
