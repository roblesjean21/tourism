<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDestinationImagesTable extends Migration
{
    public function up()
    {
        Schema::create('destination_images', function (Blueprint $table) {
            $table->bigIncrements('image_id');
            $table->string('image_path');
            $table->unsignedBigInteger('destination_id');
            $table->timestamps();

            $table->foreign('destination_id')
                ->references('destination_id')
                ->on('destinations')
                ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('destination_images');
    }
}
