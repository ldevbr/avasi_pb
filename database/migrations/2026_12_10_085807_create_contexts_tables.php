<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contexts', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('account_id')->constrained()->cascadeOnDelete();
            $table->foreignId('parent_id')->nullable()->constrained('contexts')->cascadeOnDelete();
            $table->string('type', 20);
            $table->string('name');
            $table->string('niche', 120)->nullable();
            $table->string('ticket', 20)->nullable();
            $table->string('country', 2)->nullable();
            $table->json('platforms')->nullable();
            $table->string('awareness', 20)->nullable();
            $table->timestamps();

            $table->index(['account_id', 'parent_id']);
        });

        Schema::create('context_entries', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('account_id')->constrained()->cascadeOnDelete();
            $table->foreignId('context_id')->constrained()->cascadeOnDelete();
            $table->string('kind', 30);
            $table->json('data');
            $table->unsignedSmallInteger('position')->default(0);
            $table->timestamps();

            $table->index(['context_id', 'kind']);
        });

        Schema::create('context_exclusions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('account_id')->constrained()->cascadeOnDelete();
            $table->foreignId('context_id')->constrained()->cascadeOnDelete();
            $table->foreignId('context_entry_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['context_id', 'context_entry_id']);
        });

        Schema::create('contextables', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('context_id')->constrained()->cascadeOnDelete();
            $table->morphs('contextable');
            $table->timestamps();

            $table->unique(['context_id', 'contextable_type', 'contextable_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contextables');
        Schema::dropIfExists('context_exclusions');
        Schema::dropIfExists('context_entries');
        Schema::dropIfExists('contexts');
    }
};
