<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReservationsTable extends Migration
{
    public function up()
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->bigIncrements('reservation_id');
            $table->unsignedInteger('visitor_count');
            $table->decimal('total_amount', 10, 2);
            $table->string('reservation_status', 30)->default('pending');
            $table->dateTime('booking_date');
            $table->string('booking_reference', 40)->unique()->nullable();
            $table->unsignedBigInteger('slot_id');
            $table->unsignedBigInteger('destination_id');
            $table->unsignedBigInteger('user_id');
            $table->timestamps();

            $table->foreign('slot_id')
                ->references('slot_id')
                ->on('time_slots')
                ->onDelete('cascade');

            $table->foreign('destination_id')
                ->references('destination_id')
                ->on('destinations')
                ->onDelete('cascade');

            $table->foreign('user_id')
                ->references('user_id')
                ->on('users')
                ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('reservations');
    }
}
