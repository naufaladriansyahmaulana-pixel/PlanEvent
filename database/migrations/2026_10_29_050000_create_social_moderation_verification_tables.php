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
        // 1. User Follows Table (Instagram-style follow system)
        Schema::create('user_follows', function (Blueprint $table) {
            $table->id();
            $table->foreignId('follower_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('following_id')->constrained('users')->onDelete('cascade');
            $table->timestamps();

            $table->unique(['follower_id', 'following_id']);
        });

        // 2. User Notifications Table
        Schema::create('user_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('type', 50); // new_follower, event_new, account_status, badge_verified
            $table->string('title');
            $table->text('message');
            $table->string('icon_type', 30)->default('bell');
            $table->string('action_url')->nullable();
            $table->string('action_text')->nullable();
            $table->boolean('is_read')->default(false);
            $table->json('data')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'is_read']);
        });

        // 3. User Table Extensions (Moderation, Verified Badge, Subscription)
        Schema::table('users', function (Blueprint $table) {
            $table->string('account_status', 30)->default('active')->after('role'); // active, under_review, suspended
            $table->text('suspension_reason')->nullable()->after('account_status');
            $table->timestamp('suspended_at')->nullable()->after('suspension_reason');
            $table->foreignId('suspended_by')->nullable()->after('suspended_at')->constrained('users')->nullOnDelete();

            $table->boolean('is_verified_badge')->default(false)->after('suspended_by');
            $table->string('verification_status', 30)->default('none')->after('is_verified_badge'); // none, pending, approved, rejected
            $table->string('verification_type', 30)->nullable()->after('verification_status'); // organic, subscription
            $table->string('verification_id_card')->nullable()->after('verification_type');
            $table->text('verification_notes')->nullable()->after('verification_id_card');
            $table->timestamp('verification_applied_at')->nullable()->after('verification_notes');

            $table->string('subscription_tier', 30)->nullable()->after('verification_applied_at'); // vip_participant, pro_organizer
            $table->timestamp('subscription_expires_at')->nullable()->after('subscription_tier');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['suspended_by']);
            $table->dropColumn([
                'account_status',
                'suspension_reason',
                'suspended_at',
                'suspended_by',
                'is_verified_badge',
                'verification_status',
                'verification_type',
                'verification_id_card',
                'verification_notes',
                'verification_applied_at',
                'subscription_tier',
                'subscription_expires_at',
            ]);
        });

        Schema::dropIfExists('user_notifications');
        Schema::dropIfExists('user_follows');
    }
};
