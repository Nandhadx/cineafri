<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyFilmAndTvTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('film_jobs', function (Blueprint $table) {
            $table->tinyInteger('is_inactive')->default(0)->comment('0 = active, 1 = inactive')->after('company');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('film_jobs', function (Blueprint $table) {
            $table->dropColumn('is_inactive');
        });
    }
}
