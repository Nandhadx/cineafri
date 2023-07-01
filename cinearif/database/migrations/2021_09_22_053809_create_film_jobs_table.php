<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFilmJobsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('film_jobs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('title', 225);
            $table->string('slug', 255)->unique();
            $table->text('description');
            $table->text('synopsis');
            $table->integer('skill');
            $table->integer('country');
            $table->string('location', 100);
            $table->tinyInteger('duration')->comment('1 = One Off, 2 = On-going, 3 = Permanent');
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->json('fee_type');
            $table->string('contact_name', 40);
            $table->string('contact_email', 60);
            $table->string('contact_telephone', 15);
            $table->tinyInteger('show_email')->default(0);
            $table->tinyInteger('show_tel')->default(0);
            $table->string('director', 40)->nullable();
            $table->string('company', 50)->nullable();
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
        Schema::dropIfExists('film_jobs');
    }
}
