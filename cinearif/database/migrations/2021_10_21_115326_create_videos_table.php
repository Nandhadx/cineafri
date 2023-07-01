<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVideosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('videos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('title', 255);
            $table->string('slug', 255)->unique();
            $table->tinyInteger('type')->comment('1 = Features, 2 = Music, 3 = Shorts, 4 = Trailers, 5 = Commercials');
            $table->text('description');
            $table->text('url');
            $table->string('writer', 60)->nullable();
            $table->string('producer', 60)->nullable();
            $table->string('director', 60)->nullable();
            $table->string('company', 60)->nullable();
            $table->date('dop')->comment('Date Of Production')->nullable();
            $table->tinyInteger('is_inactive')->default(0)->comment('0 = active, 1 = inactive');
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
        Schema::dropIfExists('videos');
    }
}
