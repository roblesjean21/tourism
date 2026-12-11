<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTourismReportsTable extends Migration
{
    public function up()
    {
        Schema::create('tourism_reports', function (Blueprint $table) {
            $table->bigIncrements('report_id');
            $table->unsignedBigInteger('generated_by');
            $table->string('report_type', 60);
            $table->string('title');
            $table->date('period_start');
            $table->date('period_end');
            $table->text('summary_json');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('generated_by')
                ->references('user_id')
                ->on('users')
                ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('tourism_reports');
    }
}
