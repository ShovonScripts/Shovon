<?php

use App\Enums\PermissionStatus;
use App\Enums\PublishStatus;
use App\Enums\Visibility;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profile_id')->constrained()->cascadeOnDelete();
            $table->foreignId('project_category_id')->constrained()->restrictOnDelete();
            $table->foreignId('experience_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('outcome_line', 300)->nullable();
            $table->string('role', 150)->nullable();
            $table->text('problem')->nullable();
            $table->text('constraints')->nullable();
            $table->text('approach')->nullable();
            $table->text('contribution')->nullable();
            $table->text('result')->nullable();
            $table->text('retrospective')->nullable();
            $table->date('started_on')->nullable();
            $table->date('ended_on')->nullable();
            $table->string('state', 20)->default('live');
            $table->string('live_url', 500)->nullable();
            $table->string('repo_url', 500)->nullable();
            $table->string('permission_status', 20)->default(PermissionStatus::Pending->value);
            $table->boolean('is_featured')->default(false);
            $table->string('status', 20)->default(PublishStatus::Draft->value);
            $table->string('visibility', 20)->default(Visibility::Private->value);
            $table->timestamp('published_at')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->index('slug');
            $table->index(['status', 'visibility', 'published_at']);
            $table->index('permission_status');
            $table->index(['profile_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
