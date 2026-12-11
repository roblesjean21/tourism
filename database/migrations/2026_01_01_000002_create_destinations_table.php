<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDestinationsTable extends Migration
{
    public function up()
    {
        Schema::create('destinations', function (Blueprint $table) {
            $table->bigIncrements('destination_id');
            $table->string('destination_name');
            $table->text('description');
            $table->string('location');
            $table->decimal('price', 10, 2)->default(0);
            $table->unsignedInteger('capacity');
            $table->string('status', 30)->default('available');
            $table->string('category', 60)->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('destinations');
    }
}
