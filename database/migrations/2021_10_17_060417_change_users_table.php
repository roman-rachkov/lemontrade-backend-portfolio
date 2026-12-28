<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            // NDA: commercial and referral schema omitted.
            $table->text('phone')->nullable();
            $table->date('birthday')->nullable();
            $table->string('address_1')->nullable();
            $table->string('address_2')->nullable();
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('patronymic')->nullable();
            $table->string('phone_code')->nullable();
            $table->string('inn')->nullable();
            $table->boolean('verified')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            // NDA: commercial and referral schema omitted.
            $table->removeColumn('phone');
            $table->removeColumn('birthday');
            $table->removeColumn('address_1');
            $table->removeColumn('address_2');
            $table->removeColumn('birth_place');
            $table->removeColumn('first_name');
            $table->removeColumn('second_name');
            $table->removeColumn('phone_code');
            $table->removeColumn('verified');
        });
    }
}
