<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('approval_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workflow_id')->constrained()->restrictOnDelete();
            $table->foreignId('requester_id')->constrained('users')->restrictOnDelete();
            $table->string('reference_type', 50); // leave | onboarding | purchase
            $table->unsignedBigInteger('reference_id');
            $table->unsignedInteger('current_step')->default(1);
            $table->string('status', 30)->default('pending')->index(); // pending | approved | rejected | cancelled
            $table->timestamps();

            $table->index(['reference_type', 'reference_id']);
        });

        Schema::create('approval_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('request_id')->constrained('approval_requests')->cascadeOnDelete();
            $table->foreignId('actor_id')->constrained('users')->restrictOnDelete();
            $table->string('action', 30); // submitted | approved | rejected | returned
            $table->text('comment')->nullable();
            $table->timestamp('acted_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('approval_histories');
        Schema::dropIfExists('approval_requests');
    }
};
