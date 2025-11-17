<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('testimonials', function (Blueprint $table) {
            if (!Schema::hasColumn('testimonials', 'status')) {
                $table->string('status')->default('pending')->after('rating');
            }
            if (!Schema::hasColumn('testimonials', 'customer_id')) {
                $table->foreignId('customer_id')->nullable()->after('id')->constrained('customers')->nullOnDelete();
            }
        });
    }

    public function down()
    {
        Schema::table('testimonials', function (Blueprint $table) {
            if (Schema::hasColumn('testimonials', 'status')) {
                $table->dropColumn('status');
            }
            if (Schema::hasColumn('testimonials', 'customer_id')) {
                $table->dropConstrainedForeignId('customer_id');
            }
        });
    }
};
