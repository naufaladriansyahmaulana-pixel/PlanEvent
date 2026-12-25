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
            $table->foreignId('event_ticket_id')->nullable()->after('event_id')->constrained('event_tickets')->nullOnDelete();
            $table->string('ticket_name')->nullable()->after('event_ticket_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->dropForeign(['event_ticket_id']);
            $table->dropColumn(['event_ticket_id', 'ticket_name']);
        });
    }
};
