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
        Schema::table('tickets', function (Blueprint $table) {
            $table->text('waiting_reason')->nullable()->after('status');
            $table->text('waiting_estimated_parts')->nullable()->after('waiting_reason');
            $table->timestamp('sla_paused_at')->nullable()->after('reopened_at');
            $table->unsignedInteger('sla_paused_seconds')->default(0)->after('sla_paused_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropColumn([
                'waiting_reason',
                'waiting_estimated_parts',
                'sla_paused_at',
                'sla_paused_seconds',
            ]);
        });
    }
};
