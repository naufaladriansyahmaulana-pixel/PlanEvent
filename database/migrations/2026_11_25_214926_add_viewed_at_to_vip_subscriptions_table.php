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
        Schema::table('vip_subscriptions', function (Blueprint $table) {
            $table->timestamp('viewed_at')->nullable()->after('paid_at');
        });

        // Mark existing records as viewed so old history doesn't trigger unread badge
        DB::table('vip_subscriptions')->update(['viewed_at' => now()]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vip_subscriptions', function (Blueprint $table) {
            $table->dropColumn('viewed_at');
        });
    }
};
