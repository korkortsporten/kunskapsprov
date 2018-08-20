<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddLanguageToPlansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('plans', function($table) {
            $table->unsignedInteger('language_id')->nullable()->after('id');
            $table->foreign('language_id')
                ->references('id')
                ->on('languages')
                ->onDelete('set null');

            // Languages
            $table->string('days_text')->nullable();
            $table->string('account_or_code_text')->nullable();
            $table->string('code_text')->nullable();
            $table->text('code_description_text')->nullable();
            $table->string('account_text')->nullable();
            $table->text('account_description_text')->nullable();
            $table->string('payment_text')->nullable();
            $table->string('payment_button_text')->nullable();
            $table->string('email_text')->nullable();
            $table->string('confirm_email_text')->nullable();
            $table->string('card_number_text')->nullable();
            $table->text('accept_terms_text')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('plans', function($table) {
            $table->dropColumn('language_id');
            $table->dropColumn('days_text');
            $table->dropColumn('account_or_code_text');
            $table->dropColumn('code_text');
            $table->dropColumn('code_description_text');
            $table->dropColumn('account_text');
            $table->dropColumn('account_description_text');
            $table->dropColumn('payment_text');
            $table->dropColumn('payment_button_text');
            $table->dropColumn('email_text');
            $table->dropColumn('confirm_email_text');
            $table->dropColumn('card_number_text');
            $table->dropColumn('accept_terms_text');
        });
    }
}
