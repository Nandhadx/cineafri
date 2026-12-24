<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VideoTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('collection_video_types')->insert([
            ['id' => 1, 'typeName' => 'Fiction Feature'],
            ['id' => 2, 'typeName' => 'Fiction Short'],
            ['id' => 3, 'typeName' => 'Documentary Feature'],
            ['id' => 4, 'typeName' => 'Documentary Short'],
            ['id' => 5, 'typeName' => 'Media Art /Installation'],
            ['id' => 6, 'typeName' => 'Music Video'],
            ['id' => 7, 'typeName' => 'Commercial'],
            ['id' => 8, 'typeName' => 'Public Information'],
            ['id' => 9, 'typeName' => 'Trailer'],
        ], ['id'], ['typeName']);
    }
}
