<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('ai_chat_caches', function (Blueprint $table) {
            $table->id();
            $table->string('prompt_hash', 64)->unique();
            $table->string('normalized_prompt', 500)->index();
            $table->text('question');
            $table->longText('answer');
            $table->string('model', 50)->default('glm-5.21');
            $table->unsignedInteger('hit_count')->default(1);
            $table->boolean('is_faq')->default(false)->index();
            $table->string('category', 50)->default('general')->index();
            $table->timestamps();
        });

        Schema::create('ai_chat_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->string('session_id', 64)->index();
            $table->enum('role', ['user', 'assistant'])->default('user');
            $table->longText('message');
            $table->boolean('is_from_cache')->default(false);
            $table->unsignedInteger('tokens_saved')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ai_chat_messages');
        Schema::dropIfExists('ai_chat_caches');
    }
};
