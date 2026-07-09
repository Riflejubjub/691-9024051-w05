<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {

        /*
        |--------------------------------------------------------------------------
        | Organizations
        |--------------------------------------------------------------------------
        */

        DB::table('organizations')->insert([
            [
                'organization_name' => 'มหาวิทยาลัยบูรพา',
                'address' => 'ชลบุรี',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'organization_name' => 'คณะวิทยาการสารสนเทศ',
                'address' => 'บางแสน',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'organization_name' => 'ชมรม IT',
                'address' => 'อาคารเรียน',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);



        /*
        |--------------------------------------------------------------------------
        | Communities
        |--------------------------------------------------------------------------
        */

        DB::table('communities')->insert([
    [
        'community_name' => 'ชุมชนบางแสน',
        'province' => 'ชลบุรี',
        'created_at' => now(),
        'updated_at' => now()
    ],
    [
        'community_name' => 'ชุมชนแสนสุข',
        'province' => 'ชลบุรี',
        'created_at' => now(),
        'updated_at' => now()
    ],
    [
        'community_name' => 'ชุมชนเมืองใหม่',
        'province' => 'ระยอง',
        'created_at' => now(),
        'updated_at' => now()
    ]
]);



        /*
|--------------------------------------------------------------------------
| Titles
|--------------------------------------------------------------------------
*/

DB::table('titles')->insert([
    [
        'title_name' => 'นาย',
        'created_at' => now(),
        'updated_at' => now()
    ],
    [
        'title_name' => 'นางสาว',
        'created_at' => now(),
        'updated_at' => now()
    ],
    [
        'title_name' => 'ดร.',
        'created_at' => now(),
        'updated_at' => now()
    ]
]);



        /*
|--------------------------------------------------------------------------
| Staff
|--------------------------------------------------------------------------
*/

DB::table('staff')->insert([
    [
        'staff_name' => 'สมชาย ใจดี',
        'phone' => '0811111111',
        'title_id' => 1,
        'organization_id' => 1,
        'created_at' => now(),
        'updated_at' => now()
    ],
    [
        'staff_name' => 'สุดา มั่นคง',
        'phone' => '0822222222',
        'title_id' => 2,
        'organization_id' => 2,
        'created_at' => now(),
        'updated_at' => now()
    ],
    [
        'staff_name' => 'กิตติพงษ์ แก้วดี',
        'phone' => '0833333333',
        'title_id' => 3,
        'organization_id' => 3,
        'created_at' => now(),
        'updated_at' => now()
    ]
]);


        /*
        |--------------------------------------------------------------------------
        | Activities
        |--------------------------------------------------------------------------
        */

       DB::table('activities')->insert([
    [
        'activity_name' => 'กิจกรรมปลูกต้นไม้',
        'activity_date' => '2026-07-01',
        'location' => 'มหาวิทยาลัยบูรพา',
        'created_at' => now(),
        'updated_at' => now()
    ],
    [
        'activity_name' => 'อบรม Laravel',
        'activity_date' => '2026-07-02',
        'location' => 'คณะวิทยาการสารสนเทศ',
        'created_at' => now(),
        'updated_at' => now()
    ],
    [
        'activity_name' => 'แข่งขันกีฬา',
        'activity_date' => '2026-07-03',
        'location' => 'สนามกีฬา',
        'created_at' => now(),
        'updated_at' => now()
    ]
]);
    }
}