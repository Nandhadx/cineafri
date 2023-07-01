<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyUsers extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username', 150)->unique()->after('name');
            $table->string('name', 100)->change();
            $table->string('email', 100)->change();
            $table->tinyInteger('is_company')->default(0)->comment('0 = NO, 1 = YES')->after('password');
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
            $table->dropColumn(['username', 'is_company']);
            $table->string('name', 40)->change();
            $table->string('email', 60)->change();
        });
    }
}
