<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('payments', 'khqr_payload')) {
            Schema::table('payments', function (Blueprint $table) {
                $table->text('khqr_payload')->nullable()->after('transaction_ref');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('payments', 'khqr_payload')) {
            Schema::table('payments', function (Blueprint $table) {
                $table->dropColumn('khqr_payload');
            });
        }
    }
};
