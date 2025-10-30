<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WardSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $path = database_path('../TinhThanh/wards.sql');
        if (!file_exists($path)) { return; }

        $sql = file_get_contents($path);
        preg_match_all('/INSERT\s+INTO\s+`wards`[\s\S]*?;\s*/i', $sql, $matches);

        if (!empty($matches[0])) {
            DB::statement('SET FOREIGN_KEY_CHECKS=0');
            DB::table('wards')->truncate();
            foreach ($matches[0] as $insert) {
                DB::unprepared($insert);
            }
            DB::statement('SET FOREIGN_KEY_CHECKS=1');
        }
    }
}
