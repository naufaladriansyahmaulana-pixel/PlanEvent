<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Alter status column from enum to varchar to support pending_review, rejected, etc. (MySQL only; SQLite handles dynamically)
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE events MODIFY COLUMN status VARCHAR(30) NOT NULL DEFAULT 'draft'");
        }

        Schema::table('events', function (Blueprint $table) {
            $table->json('legal_documents')->nullable()->after('status');
            $table->string('pic_name', 150)->nullable()->after('legal_documents');
            $table->string('pic_phone', 50)->nullable()->after('pic_name');
            $table->text('submission_notes')->nullable()->after('pic_phone');
            $table->string('rejection_reason', 191)->nullable()->after('submission_notes');
            $table->text('rejection_notes')->nullable()->after('rejection_reason');
            $table->foreignId('verified_by')->nullable()->after('rejection_notes')->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable()->after('verified_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropForeign(['verified_by']);
            $table->dropColumn([
                'legal_documents',
                'pic_name',
                'pic_phone',
                'submission_notes',
                'rejection_reason',
                'rejection_notes',
                'verified_by',
                'verified_at',
            ]);
        });
    }
};
