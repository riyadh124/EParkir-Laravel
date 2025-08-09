<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateParkingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('parkings', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_id')->unique();
            $table->string('vehicle_number');
            $table->string('zone');
            $table->string('location');
            $table->dateTime('check_in');
            $table->dateTime('check_out')->nullable();
            $table->integer('duration_hours')->nullable();
            $table->integer('total_payment')->nullable();
            $table->enum('status', ['in', 'out'])->default('in');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('parkings');
    }
}
