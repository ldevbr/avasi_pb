<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Decisions of the platform team on components in review (files with
     * `'status' => 'review'`): approved ones join the store, rejected ones stay
     * hidden. Stored per environment, so production approves without deploy.
     */
    public function up(): void
    {
        Schema::create('component_reviews', function (Blueprint $table) {
            $table->id();
            $table->string('component', 120)->unique();
            $table->string('status', 20);
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('component_reviews');
    }
};
