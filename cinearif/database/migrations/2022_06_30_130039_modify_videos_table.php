<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyVideosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('videos', function (Blueprint $table) {
            DB::statement('ALTER TABLE `videos` CHANGE `type` `type` TINYINT(4) NOT NULL');
            $table->after('company', function ($table) {
                $table->string('editor', 60)->nullable();
                $table->string('soundman', 60)->nullable();
                $table->string('sound_post_or_design', 60)->nullable();
                $table->string('composer', 60)->nullable();
                $table->string('executive_producer', 60)->nullable();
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
        Schema::table('videos', function (Blueprint $table) {
            $table->dropColumn(['editor', 'soundman', 'sound_post_or_design', 'composer', 'executive_producer']);
            DB::statement("ALTER TABLE `videos` CHANGE `type` `type` TINYINT(4) NOT NULL COMMENT '1 = Features, 2 = Music, 3 = Shorts, 4 = Trailers, 5 = Commercials.'");
        });
    }
}
