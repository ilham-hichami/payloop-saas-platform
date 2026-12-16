<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            // ⏰ Suivi des rappels
            $table->timestamp('reminder_7_sent_at')->nullable()->after('end_date');
            $table->timestamp('reminder_3_sent_at')->nullable()->after('reminder_7_sent_at');
            $table->timestamp('reminder_1_sent_at')->nullable()->after('reminder_3_sent_at');
            $table->timestamp('expired_notified_at')->nullable()->after('reminder_1_sent_at');
        });
    }

    public function down(): void
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->dropColumn([
                'reminder_7_sent_at',
                'reminder_3_sent_at',
                'reminder_1_sent_at',
                'expired_notified_at',
            ]);
        });
    }
};