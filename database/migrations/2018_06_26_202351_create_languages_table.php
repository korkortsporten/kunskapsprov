<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLanguagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('languages', function (Blueprint $table) {
            $table->increments('id');
            $table->string('language');
            $table->string('image')->nullable();
            // $table->string('question_text_plural')->defualt('frågor');
            // $table->string('question_text')->defualt('fråga');
            // $table->string('correct_text')->defualt('rätt');
            // $table->string('of_text')->defualt('av');
            // $table->string('explanation_text')->defualt('förklaring');
            // $table->string('next_question_text')->defualt('nästa fråga');
            // $table->string('time_text')->defualt('återstående tid');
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
        Schema::dropIfExists('languages');
    }
}
