<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pages', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('account_id')->constrained()->cascadeOnDelete();
            $table->foreignId('site_id')->constrained()->cascadeOnDelete();
            $table->string('path');
            $table->string('title');
            $table->string('meta_description', 320)->nullable();
            $table->boolean('noindex')->default(false);
            $table->boolean('is_home')->default(false);
            $table->string('delivery_mode')->default('single');
            $table->unsignedSmallInteger('sticky_days')->default(30);
            $table->timestamps();
            $table->unique(['site_id', 'path']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pages');
    }
};
