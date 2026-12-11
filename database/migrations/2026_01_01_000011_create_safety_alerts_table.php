<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSafetyAlertsTable extends Migration
{
    public function up()
    {
        Schema::create('safety_alerts', function (Blueprint $table) {
            $table->bigIncrements('alert_id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('destination_id')->nullable();
            $table->string('title');
            $table->string('severity', 30);
            $table->text('message');
            $table->text('policy_update')->nullable();
            $table->string('status', 30)->default('active');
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
        Schema::dropIfExists('safety_alerts');
    }
}
