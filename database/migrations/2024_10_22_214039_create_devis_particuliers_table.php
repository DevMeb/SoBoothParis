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
        Schema::create('devis_particuliers', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email');
            $table->string('phone');
            $table->integer('guests_number');
            $table->string('event_location');
            $table->date('event_date');
            $table->string('room_name');
            $table->string('address');
            $table->string('city');
            $table->string('postal_code');
            $table->time('start_time');
            $table->string('objective')->nullable();
            $table->string('event_type');
            $table->text('special_request')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('devis_particuliers');
    }
};
