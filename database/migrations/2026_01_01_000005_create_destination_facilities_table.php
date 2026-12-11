<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDestinationFacilitiesTable extends Migration
{
    public function up()
    {
        Schema::create('destination_facilities', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('destination_id');
            $table->unsignedBigInteger('facility_id');
            $table->timestamps();

            $table->foreign('destination_id')
                ->references('destination_id')
                ->on('destinations')
                ->onDelete('cascade');

            $table->foreign('facility_id')
                ->references('facility_id')
                ->on('facilities')
                ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('destination_facilities');
    }
}
