<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        DB::table('rooms')->updateOrInsert(
            ['name' => 'General'],
            [
                'description' => 'Public global chat room for everyone.',
                'created_at' => $now,
                'updated_at' => $now,
            ]
        );
    }
}
