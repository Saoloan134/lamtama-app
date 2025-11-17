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
        Schema::table('consultations', function (Blueprint $table) {
            if (!Schema::hasColumn('consultations', 'assigned_staff_id')) {
                $table->foreignId('assigned_staff_id')->nullable()->constrained('users')->nullOnDelete();
            }
            if (!Schema::hasColumn('consultations', 'notes')) {
                $table->text('notes')->nullable();
            }
            if (!Schema::hasColumn('consultations', 'scheduled_at')) {
                $table->dateTime('scheduled_at')->nullable();
            }
            if (!Schema::hasColumn('consultations', 'completed_at')) {
                $table->dateTime('completed_at')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('consultations', function (Blueprint $table) {
            if (Schema::hasColumn('consultations', 'assigned_staff_id')) {
                $table->dropForeignIdFor('User');
                $table->dropColumn('assigned_staff_id');
            }
            if (Schema::hasColumn('consultations', 'notes')) {
                $table->dropColumn('notes');
            }
            if (Schema::hasColumn('consultations', 'scheduled_at')) {
                $table->dropColumn('scheduled_at');
            }
            if (Schema::hasColumn('consultations', 'completed_at')) {
                $table->dropColumn('completed_at');
            }
        });
    }
};
