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
            if (!Schema::hasColumn('consultations', 'subject')) {
                $table->string('subject')->after('customer_id')->nullable();
            }
            if (!Schema::hasColumn('consultations', 'details')) {
                $table->text('details')->after('subject')->nullable();
            }
            if (!Schema::hasColumn('consultations', 'preferred_date')) {
                $table->date('preferred_date')->after('details')->nullable();
            }
            if (!Schema::hasColumn('consultations', 'preferred_contact')) {
                $table->string('preferred_contact')->after('preferred_date')->nullable();
            }
            // Drop old columns if they exist and are not being used
            if (Schema::hasColumn('consultations', 'message')) {
                $table->dropColumn('message');
            }
            if (Schema::hasColumn('consultations', 'preferred_at')) {
                $table->dropColumn('preferred_at');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('consultations', function (Blueprint $table) {
            if (Schema::hasColumn('consultations', 'subject')) {
                $table->dropColumn('subject');
            }
            if (Schema::hasColumn('consultations', 'details')) {
                $table->dropColumn('details');
            }
            if (Schema::hasColumn('consultations', 'preferred_date')) {
                $table->dropColumn('preferred_date');
            }
            if (Schema::hasColumn('consultations', 'preferred_contact')) {
                $table->dropColumn('preferred_contact');
            }
            if (!Schema::hasColumn('consultations', 'message')) {
                $table->text('message')->nullable();
            }
            if (!Schema::hasColumn('consultations', 'preferred_at')) {
                $table->datetime('preferred_at')->nullable();
            }
        });
    }
};
