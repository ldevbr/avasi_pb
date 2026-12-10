<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('forms', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('account_id')->constrained()->cascadeOnDelete();
            $table->foreignId('site_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->json('fields');
            $table->json('rules');
            $table->json('settings');
            $table->timestamps();
        });

        Schema::create('leads', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('account_id')->constrained()->cascadeOnDelete();
            $table->foreignId('site_id')->constrained()->cascadeOnDelete();
            $table->foreignId('form_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('page_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('page_variant_id')->nullable()->constrained()->nullOnDelete();
            $table->json('data');
            $table->string('status');
            $table->unsignedSmallInteger('blocked_rule')->nullable();
            $table->string('block_reason', 500)->nullable();
            $table->json('tags');
            $table->json('utm');
            $table->string('ip_hash', 64)->nullable();
            $table->string('user_agent')->nullable();
            $table->timestamps();
            $table->index(['site_id', 'created_at']);
            $table->index(['form_id', 'created_at']);
            $table->index('status');
        });

        Schema::create('lead_deliveries', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('account_id')->constrained()->cascadeOnDelete();
            $table->foreignId('lead_id')->constrained()->cascadeOnDelete();
            $table->string('url', 2048);
            $table->unsignedSmallInteger('status_code')->nullable();
            $table->boolean('success')->default(false);
            $table->string('error', 500)->nullable();
            $table->timestamps();
        });

        Schema::create('page_stats_daily', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('page_variant_id')->constrained()->cascadeOnDelete();
            $table->date('date');
            $table->unsignedInteger('visits')->default(0);
            $table->unsignedInteger('conversions')->default(0);
            $table->unique(['page_variant_id', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('page_stats_daily');
        Schema::dropIfExists('lead_deliveries');
        Schema::dropIfExists('leads');
        Schema::dropIfExists('forms');
    }
};
