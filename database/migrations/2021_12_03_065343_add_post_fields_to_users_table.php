<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPostFieldsToUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['address_1', 'address_2']);
            $table->string('post_index')->nullable();
            $table->string('country');
            $table->string('state');
            $table->string('city');
            $table->string('street');
            $table->string('house');
            $table->string('building')->nullable();
            $table->string('appartaments');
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
            $table->dropColumn([
                'post_index',
                'country',
                'state',
                'city',
                'street',
                'house',
                'building',
                'appartaments',
            ]);
            $table->string('address_1')->nullable();
            $table->string('address_2')->nullable();
        });
    }
}
