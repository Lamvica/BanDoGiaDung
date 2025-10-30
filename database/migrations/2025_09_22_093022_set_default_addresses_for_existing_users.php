<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class SetDefaultAddressesForExistingUsers extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Lấy danh sách user có địa chỉ
        $users = DB::table('user_addresses')
            ->select('user_id')
            ->groupBy('user_id')
            ->get();

        foreach ($users as $user) {
            // Lấy địa chỉ đầu tiên của user này
            $firstAddress = DB::table('user_addresses')
                ->where('user_id', $user->user_id)
                ->orderBy('id')
                ->first();

            if ($firstAddress) {
                // Đặt địa chỉ này làm mặc định
                DB::table('user_addresses')
                    ->where('id', $firstAddress->id)
                    ->update(['is_default' => true]);
            }
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Đặt tất cả địa chỉ về false
        DB::table('user_addresses')->update(['is_default' => false]);
    }
}