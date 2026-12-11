<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('nguoi_dung', 'ten_tai_khoan')) {
            Schema::table('nguoi_dung', function (Blueprint $table) {
                $table->string('ten_tai_khoan', 60)->nullable()->unique()->after('ma_so');
            });

            $daDung = [];
            $danhSach = DB::table('nguoi_dung')->orderBy('id')->get(['id', 'email', 'ma_so']);

            foreach ($danhSach as $row) {
                if (is_string($row->email) && trim($row->email) !== '') {
                    $goc = explode('@', mb_strtolower(trim($row->email)))[0];
                } elseif (is_string($row->ma_so) && trim($row->ma_so) !== '') {
                    $goc = mb_strtolower(trim($row->ma_so));
                } else {
                    $goc = 'user' . $row->id;
                }

                $goc = (string) preg_replace('/[^a-z0-9._-]/', '', $goc);
                if ($goc === '') {
                    $goc = 'user' . $row->id;
                }

                $tenTk = substr($goc, 0, 50);
                $dem = 1;
                while (isset($daDung[$tenTk])) {
                    $tenTk = substr($goc, 0, 45) . '_' . $dem;
                    $dem++;
                }

                $daDung[$tenTk] = true;
                DB::table('nguoi_dung')->where('id', $row->id)->update(['ten_tai_khoan' => $tenTk]);
            }

            Schema::table('nguoi_dung', function (Blueprint $table) {
                $table->string('ten_tai_khoan', 60)->nullable(false)->change();
                $table->string('email', 191)->nullable()->change();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('nguoi_dung', 'ten_tai_khoan')) {
            $conNull = DB::table('nguoi_dung')->whereNull('email')->get(['id', 'ten_tai_khoan']);
            foreach ($conNull as $row) {
                DB::table('nguoi_dung')
                    ->where('id', $row->id)
                    ->update(['email' => ($row->ten_tai_khoan ?: 'user' . $row->id) . '@local.invalid']);
            }

            Schema::table('nguoi_dung', function (Blueprint $table) {
                $table->string('email', 191)->nullable(false)->change();
                $table->dropUnique(['ten_tai_khoan']);
                $table->dropColumn('ten_tai_khoan');
            });
        }
    }
};
