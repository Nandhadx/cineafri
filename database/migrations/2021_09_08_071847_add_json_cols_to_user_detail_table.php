<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddJsonColsToUserDetailTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('user_detail', function (Blueprint $table) {
            $table->json('skills')->nullable()->change();
            $table->json('services')->nullable()->change();
            $table->json('websites')->nullable()->change();
            $table->json('preferred_project_type')->nullable()->comment('1 = Paid, 2 = Deferred, 3 = Profit Share, 4 = Low-Pay, 5 = Expenses Only')->change();
            $table->json('video_links')->nullable()->change();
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
            $table->text('skills')->nullable()->change();
            $table->text('services')->nullable()->change();
            $table->text('websites')->nullable()->change();
            $table->text('preferred_project_type')->nullable()->comment('1 = Paid, 2 = Deferred, 3 = Profit Share, 4 = Low-Pay, 5 = Expenses Only')->change();
            $table->text('video_links')->nullable()->change();
        });
    }
}
