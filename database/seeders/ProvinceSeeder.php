<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProvinceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $path = database_path('../TinhThanh/provinces.sql');
        if (!file_exists($path)) { return; }

        // Chỉ thực thi các câu INSERT, bỏ qua CREATE/ALTER/TRANSACTION
        $sql = file_get_contents($path);
        preg_match_all('/INSERT\s+INTO\s+`provinces`[\s\S]*?;\s*/i', $sql, $matches);

        if (!empty($matches[0])) {
            DB::statement('SET FOREIGN_KEY_CHECKS=0');
            DB::table('provinces')->truncate();
            foreach ($matches[0] as $insert) {
                DB::unprepared($insert);
            }
            DB::statement('SET FOREIGN_KEY_CHECKS=1');
        }
    }
}
