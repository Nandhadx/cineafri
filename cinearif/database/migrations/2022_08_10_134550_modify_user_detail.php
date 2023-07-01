<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyUserDetail extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('user_detail', function (Blueprint $table) {
            $table->after('video_links', function ($table) {
                $table->date('dob')->nullable();
                $table->tinyInteger('is_adult')->default(1);
                $table->string('guardian_name', 40)->nullable();
                $table->date('guardian_dob')->nullable();
                $table->string('guardian_relation', 40)->nullable();
                $table->string('guardian_address', 150)->nullable();
                $table->string('guardian_telephone', 15)->nullable();
                $table->string('guardian_email', 100)->nullable();
                $table->string('guardian_passport', 20)->nullable();
            });
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('user_detail', function (Blueprint $table) {
            $table->dropColumn(['dob', 'is_adult', 'guardian_name', 'guardian_dob', 'guardian_relation', 'guardian_address', 'guardian_telephone', 'guardian_email', 'guardian_passport']);
        });
    }
}
