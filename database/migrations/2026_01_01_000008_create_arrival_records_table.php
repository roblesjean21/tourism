<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateArrivalRecordsTable extends Migration
{
    public function up()
    {
        Schema::create('arrival_records', function (Blueprint $table) {
            $table->bigIncrements('arrival_id');
            $table->unsignedInteger('actual_visitors');
            $table->dateTime('arrival_time');
            $table->string('arrival_status', 30)->default('checked_in');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('reservation_id')->nullable();
            $table->unsignedBigInteger('destination_id')->nullable();
            $table->timestamps();

            $table->foreign('user_id')
                ->references('user_id')
                ->on('users')
                ->onDelete('cascade');

            $table->foreign('reservation_id')
                ->references('reservation_id')
                ->on('reservations')
                ->onDelete('set null');

            $table->foreign('destination_id')
                ->references('destination_id')
                ->on('destinations')
                ->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::dropIfExists('arrival_records');
    }
}
