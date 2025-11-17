<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('funerals', function (Blueprint $table) {
            $table->id();
            $table->string('deceased_name');
            $table->foreignId('customer_id')->nullable()->constrained()->nullOnDelete();
            $table->date('date_of_death')->nullable();
            $table->date('burial_date')->nullable();
            $table->string('location')->nullable();
            $table->text('notes')->nullable();
            $table->string('status')->default('scheduled');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('funerals');
    }
};
