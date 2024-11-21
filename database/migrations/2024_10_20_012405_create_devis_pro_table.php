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
        Schema::create('devis_pro', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email');
            $table->string('phone');
            $table->string('institution_name');
            $table->string('role');
            $table->string('event_location');
            $table->date('event_date');
            $table->string('address');
            $table->string('city');
            $table->string('postal_code');
            $table->integer('guests_number');
            $table->string('event_type');
            $table->time('start_time');
            $table->time('end_time');
            $table->string('service');
            $table->string('objective');
            $table->float('budget');
            $table->string('format');
            $table->text('special_request')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('devis_pro');
    }
};
