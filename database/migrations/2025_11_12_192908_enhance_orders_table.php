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
        Schema::table('orders', function (Blueprint $table) {
            $table->decimal('subtotal', 12, 2)->default(0)->after('total_price');
            $table->decimal('discount', 12, 2)->default(0)->after('subtotal');
            $table->string('location_address')->nullable()->after('notes');
            $table->decimal('latitude', 10, 8)->nullable()->after('location_address');
            $table->decimal('longitude', 11, 8)->nullable()->after('latitude');
            $table->string('payment_method')->nullable()->after('longitude');
            $table->string('payment_status')->default('pending')->after('payment_method');
            $table->datetime('verified_at')->nullable()->after('payment_status');
            $table->foreignId('verified_by_id')->nullable()->constrained('users')->nullOnDelete()->after('verified_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['subtotal', 'discount', 'location_address', 'latitude', 'longitude', 'payment_method', 'payment_status', 'verified_at', 'verified_by_id']);
        });
    }
};
