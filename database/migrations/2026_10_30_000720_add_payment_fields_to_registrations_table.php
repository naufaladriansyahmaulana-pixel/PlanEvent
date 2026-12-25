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
        Schema::table('registrations', function (Blueprint $table) {
            $table->string('order_id', 100)->nullable()->unique()->after('status');
            $table->decimal('amount', 12, 2)->default(0)->after('order_id');
            $table->string('payment_status', 30)->default('pending')->after('amount'); // pending, settlement, failed, cancelled, free
            $table->string('snap_token', 255)->nullable()->after('payment_status');
            $table->string('payment_type', 50)->nullable()->after('snap_token');
            $table->timestamp('paid_at')->nullable()->after('payment_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->dropColumn([
                'order_id',
                'amount',
                'payment_status',
                'snap_token',
                'payment_type',
                'paid_at',
            ]);
        });
    }
};
