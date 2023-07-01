<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCastingAndAuditionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('casting_and_auditions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('title', 225);
            $table->string('slug', 255)->unique();
            $table->text('description')->nullable();
            $table->text('synopsis')->nullable();
            $table->text('details')->nullable();
            $table->integer('country');
            $table->string('city', 100);
            $table->date('date');
            $table->string('contact_name', 40);
            $table->string('contact_email', 60);
            $table->string('contact_telephone', 15);
            $table->string('director', 40);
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
        Schema::dropIfExists('casting_and_auditions');
    }
}
