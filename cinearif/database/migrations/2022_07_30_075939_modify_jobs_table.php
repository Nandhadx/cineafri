<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyJobsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('film_jobs', function (Blueprint $table) {
            $table->string('other_skill_name', 33)->nullable()->after('skill');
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
            $table->dropColumn('other_skill_name');
        });
    }
}
