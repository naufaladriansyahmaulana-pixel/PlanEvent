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
        Schema::table('events', function (Blueprint $table) {
            $table->boolean('has_certificate')->default(false)->after('status');
            $table->string('certificate_template', 50)->nullable()->after('has_certificate');
            $table->timestamp('started_at')->nullable()->after('verified_at');
            $table->timestamp('completed_at')->nullable()->after('started_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn(['has_certificate', 'certificate_template', 'started_at', 'completed_at']);
        });
    }
};
