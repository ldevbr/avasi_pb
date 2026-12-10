<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('creative_searches', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('account_id')->constrained()->cascadeOnDelete();
            $table->foreignId('context_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('term', 120);
            $table->string('country', 2);
            $table->string('platform', 20)->nullable();
            $table->boolean('active_only')->default(true);
            $table->string('status', 20);
            $table->unsignedInteger('new_count')->default(0);
            $table->unsignedInteger('known_count')->default(0);
            $table->string('error')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('creatives', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('account_id')->constrained()->cascadeOnDelete();
            $table->foreignId('context_id')->constrained()->cascadeOnDelete();
            $table->foreignId('creative_search_id')->nullable()->constrained()->nullOnDelete();
            $table->string('source', 20);
            $table->string('external_id', 120)->nullable();
            $table->string('owner', 20);
            $table->string('advertiser');
            $table->json('platforms')->nullable();
            $table->boolean('is_active')->default(true);
            $table->date('started_at')->nullable();
            $table->text('body')->nullable();
            $table->string('headline')->nullable();
            $table->string('cta', 60)->nullable();
            $table->string('link', 2048)->nullable();
            $table->string('details_url', 2048)->nullable();
            $table->string('media_type', 10)->nullable();
            $table->string('hook', 60)->nullable();
            $table->string('angle', 60)->nullable();
            $table->json('tags')->nullable();
            $table->string('result', 20)->nullable();
            $table->boolean('is_reference')->default(false);
            $table->timestamp('discarded_at')->nullable();
            $table->string('discard_reason')->nullable();
            $table->timestamps();

            $table->unique(['account_id', 'source', 'external_id']);
            $table->index(['context_id', 'discarded_at']);
        });

        Schema::create('context_creative', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('context_id')->constrained()->cascadeOnDelete();
            $table->foreignId('creative_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['context_id', 'creative_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('context_creative');
        Schema::dropIfExists('creatives');
        Schema::dropIfExists('creative_searches');
    }
};
