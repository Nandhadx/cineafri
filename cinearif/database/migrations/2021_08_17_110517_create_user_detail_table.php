<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUserDetailTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('user_detail', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('image', 20)->nullable();
            $table->string('contact_name', 50)->nullable();
            $table->text('skills')->nullable();
            $table->string('skill_level', 12)->nullable();
            $table->text('services')->nullable();
            $table->text('resume')->nullable();
            $table->text('websites')->nullable();
            $table->text('preferred_project_type')->nullable()->comment('1 = Paid, 2 = Deferred, 3 = Profit Share, 4 = Low-Pay, 5 = Expenses Only');
            $table->tinyInteger('country');
            $table->text('address')->nullable();
            $table->string('city_or_province', 50)->nullable();
            $table->integer('postal_code')->nullable();
            $table->string('telephone', 15)->nullable();
            $table->text('equipment')->nullable();
            $table->text('video_links')->nullable();
            $table->string('audio_clips', 20)->nullable();
            $table->string('graphic', 20)->nullable();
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
        Schema::dropIfExists('user_detail');
    }
}
