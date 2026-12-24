<?php

use App\Enums\PublishStatus;
use App\Enums\Visibility;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('experiences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profile_id')->constrained()->cascadeOnDelete();
            $table->string('organization');
            $table->string('title');
            $table->string('employment_type', 80)->nullable();
            $table->string('industry', 120)->nullable();
            $table->string('location', 120)->nullable();
            $table->date('started_on');
            $table->date('ended_on')->nullable();
            $table->text('summary')->nullable();
            $table->string('status', 20)->default(PublishStatus::Draft->value);
            $table->string('visibility', 20)->default(Visibility::Private->value);
            $table->timestamp('published_at')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'visibility', 'published_at']);
            $table->index(['profile_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('experiences');
    }
};
