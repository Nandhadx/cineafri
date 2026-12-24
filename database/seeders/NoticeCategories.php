<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NoticeCategories extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('collection_notice_category')->insert([
            ['id' => 1, 'categoryName' => 'Collaboration'],
            ['id' => 2, 'categoryName' => 'Competitions'],
            ['id' => 3, 'categoryName' => 'Courses'],
            ['id' => 4, 'categoryName' => 'Festivals'],
            ['id' => 5, 'categoryName' => 'For Sale & Wanted'],
            ['id' => 6, 'categoryName' => 'MasterClasses'],
            ['id' => 7, 'categoryName' => 'Opportunities'],
            ['id' => 8, 'categoryName' => 'Outreach / Charity'],
            ['id' => 9, 'categoryName' => 'Premieres'],
            ['id' => 10, 'categoryName' => 'Screenings'],
            ['id' => 11, 'categoryName' => 'Workshop'],
            ['id' => 12, 'categoryName' => 'Conferences'],
            ['id' => 13, 'categoryName' => 'Seminars'],
        ], ['id'], ['categoryName']);
    }
}
