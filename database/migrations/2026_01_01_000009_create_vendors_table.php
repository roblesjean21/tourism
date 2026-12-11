<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVendorsTable extends Migration
{
    public function up()
    {
        Schema::create('vendors', function (Blueprint $table) {
            $table->bigIncrements('vendor_id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('destination_id')->nullable();
            $table->string('business_name');
            $table->string('category', 60);
            $table->text('products_services');
            $table->string('contact_number', 40);
            $table->string('status', 30)->default('pending');
            $table->timestamps();

            $table->foreign('user_id')
                ->references('user_id')
                ->on('users')
                ->onDelete('cascade');

            $table->foreign('destination_id')
                ->references('destination_id')
                ->on('destinations')
                ->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::dropIfExists('vendors');
    }
}
