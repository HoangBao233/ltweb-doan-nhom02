<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('nguoi_dung') && Schema::hasColumn('nguoi_dung', 'email_khoi_phuc')) {
            if (! $this->laMySqlHoacMariaDb() || ! $this->coIndexTrenCot('nguoi_dung', ['email_khoi_phuc'])) {
                Schema::table('nguoi_dung', function (Blueprint $table) {
                    $table->index('email_khoi_phuc', 'idx_nguoi_dung_email_khoi_phuc');
                });
            }
        }

        if (! $this->laMySqlHoacMariaDb()) {
            return;
        }

        // 1. Bảo đảm các khóa UNIQUE nghiệp vụ (chống trùng dữ liệu, chuẩn hóa 3NF)
        $dsUnique = [
            ['hoc_phan', ['ma_hp'], 'uq_hoc_phan_ma_hp'],
            ['hoc_phan', ['slug'], 'uq_hoc_phan_slug'],
            ['chuong', ['hoc_phan_id', 'thu_tu'], 'uq_chuong_hoc_phan_thu_tu'],
            ['lop', ['ma_lop'], 'uq_lop_ma_lop'],
            ['lop_sinh_vien', ['lop_id', 'sinh_vien_id'], 'uq_lop_sinh_vien_cap'],
            ['ma_tran', ['bai_kiem_tra_id', 'chuong_id', 'muc_do'], 'uq_ma_tran_bkt_chuong_muc_do'],
            ['bai_lam', ['bai_kiem_tra_id', 'sinh_vien_id', 'lan_thu'], 'uq_bai_lam_lan_thu'],
            ['chi_tiet_bai_lam', ['bai_lam_id', 'cau_hoi_id'], 'uq_chi_tiet_bai_lam_cau_hoi'],
            ['chi_tiet_bai_lam', ['bai_lam_id', 'thu_tu_cau'], 'uq_chi_tiet_bai_lam_thu_tu'],
        ];

        foreach ($dsUnique as [$bang, $cacCot, $tenIndex]) {
            if (Schema::hasTable($bang) && ! $this->coUniqueTrenCot($bang, $cacCot)) {
                Schema::table($bang, function (Blueprint $table) use ($cacCot, $tenIndex) {
                    $table->unique($cacCot, $tenIndex);
                });
            }
        }

        // 2. Bảo đảm đầy đủ khóa ngoại giữa các bảng LTW11
        $dsKhoaNgoai = [
            ['hoc_phan', 'giang_vien_id', 'nguoi_dung', 'fk_hp_giang_vien'],
            ['chuong', 'hoc_phan_id', 'hoc_phan', 'fk_chuong_hoc_phan'],
            ['cau_hoi', 'chuong_id', 'chuong', 'fk_ch_chuong'],
            ['cau_hoi', 'giang_vien_id', 'nguoi_dung', 'fk_ch_giang_vien'],
            ['lua_chon', 'cau_hoi_id', 'cau_hoi', 'fk_lc_cau_hoi'],
            ['lop', 'hoc_phan_id', 'hoc_phan', 'fk_lop_hoc_phan'],
            ['lop', 'giang_vien_id', 'nguoi_dung', 'fk_lop_giang_vien'],
            ['lop_sinh_vien', 'lop_id', 'lop', 'fk_lsv_lop'],
            ['lop_sinh_vien', 'sinh_vien_id', 'nguoi_dung', 'fk_lsv_sinh_vien'],
            ['bai_kiem_tra', 'lop_id', 'lop', 'fk_bkt_lop'],
            ['bai_kiem_tra', 'giang_vien_id', 'nguoi_dung', 'fk_bkt_giang_vien'],
            ['ma_tran', 'bai_kiem_tra_id', 'bai_kiem_tra', 'fk_mt_bai_kiem_tra'],
            ['ma_tran', 'chuong_id', 'chuong', 'fk_mt_chuong'],
            ['bai_lam', 'bai_kiem_tra_id', 'bai_kiem_tra', 'fk_bl_bai_kiem_tra'],
            ['bai_lam', 'sinh_vien_id', 'nguoi_dung', 'fk_bl_sinh_vien'],
            ['chi_tiet_bai_lam', 'bai_lam_id', 'bai_lam', 'fk_ctbl_bai_lam'],
            ['chi_tiet_bai_lam', 'cau_hoi_id', 'cau_hoi', 'fk_ctbl_cau_hoi'],
        ];

        foreach ($dsKhoaNgoai as [$bang, $cot, $bangDich, $tenFk]) {
            if (
                Schema::hasTable($bang)
                && Schema::hasTable($bangDich)
                && Schema::hasColumn($bang, $cot)
                && ! $this->coKhoaNgoai($bang, $cot, $bangDich)
            ) {
                Schema::table($bang, function (Blueprint $table) use ($cot, $bangDich, $tenFk) {
                    $table->foreign($cot, $tenFk)->references('id')->on($bangDich);
                });
            }
        }

        // 3. Bảo đảm chỉ mục phục vụ sinh đề ngẫu nhiên theo ma trận (chuong_id, muc_do)
        if (Schema::hasTable('cau_hoi') && ! $this->coIndexTrenCot('cau_hoi', ['chuong_id', 'muc_do'])) {
            Schema::table('cau_hoi', function (Blueprint $table) {
                $table->index(['chuong_id', 'muc_do'], 'idx_cau_hoi_chuong_muc_do');
            });
        }

        // 3. Bổ sung các ràng buộc CHECK toàn vẹn miền giá trị cho CSDL LTW11
        $dsCheck = [
            ['hoc_phan', 'chk_hoc_phan_tin_chi', 'so_tin_chi >= 1 AND so_tin_chi <= 10'],
            ['hoc_phan', 'chk_hoc_phan_thu_tu', 'thu_tu >= 1'],
            ['chuong', 'chk_chuong_thu_tu', 'thu_tu >= 1'],
            ['lua_chon', 'chk_lua_chon_thu_tu', 'thu_tu >= 1'],
            ['bai_kiem_tra', 'chk_bkt_thoi_gian_phut', 'thoi_gian_phut >= 1'],
            ['bai_kiem_tra', 'chk_bkt_so_lan_toi_da', 'so_lan_toi_da >= 1'],
            ['bai_kiem_tra', 'chk_bkt_moc_thoi_gian', 'dong_luc > mo_luc'],
            ['ma_tran', 'chk_ma_tran_so_cau', 'so_cau >= 0'],
            ['bai_lam', 'chk_bai_lam_lan_thu', 'lan_thu >= 1'],
            ['bai_lam', 'chk_bai_lam_so_cau_dung', 'so_cau_dung >= 0'],
            ['bai_lam', 'chk_bai_lam_tong_so_cau', 'tong_so_cau >= 0'],
            ['bai_lam', 'chk_bai_lam_roi_trang', 'so_lan_roi_trang >= 0'],
            ['bai_lam', 'chk_bai_lam_diem', 'diem IS NULL OR (diem >= 0 AND diem <= 10)'],
            ['chi_tiet_bai_lam', 'chk_ctbl_thu_tu_cau', 'thu_tu_cau >= 1'],
        ];

        foreach ($dsCheck as [$bang, $tenCheck, $bieuThuc]) {
            if (Schema::hasTable($bang) && ! $this->coCheckConstraint($bang, $tenCheck)) {
                DB::statement("ALTER TABLE `{$bang}` ADD CONSTRAINT `{$tenCheck}` CHECK ({$bieuThuc})");
            }
        }
    }

    public function down(): void
    {
        if (! $this->laMySqlHoacMariaDb()) {
            return;
        }

        $dsCheck = [
            ['hoc_phan', 'chk_hoc_phan_tin_chi'],
            ['hoc_phan', 'chk_hoc_phan_thu_tu'],
            ['chuong', 'chk_chuong_thu_tu'],
            ['lua_chon', 'chk_lua_chon_thu_tu'],
            ['bai_kiem_tra', 'chk_bkt_thoi_gian_phut'],
            ['bai_kiem_tra', 'chk_bkt_so_lan_toi_da'],
            ['bai_kiem_tra', 'chk_bkt_moc_thoi_gian'],
            ['ma_tran', 'chk_ma_tran_so_cau'],
            ['bai_lam', 'chk_bai_lam_lan_thu'],
            ['bai_lam', 'chk_bai_lam_so_cau_dung'],
            ['bai_lam', 'chk_bai_lam_tong_so_cau'],
            ['bai_lam', 'chk_bai_lam_roi_trang'],
            ['bai_lam', 'chk_bai_lam_diem'],
            ['chi_tiet_bai_lam', 'chk_ctbl_thu_tu_cau'],
        ];

        foreach ($dsCheck as [$bang, $tenCheck]) {
            if (Schema::hasTable($bang) && $this->coCheckConstraint($bang, $tenCheck)) {
                DB::statement("ALTER TABLE `{$bang}` DROP CONSTRAINT `{$tenCheck}`");
            }
        }

        $dsIndexTen = [
            ['nguoi_dung', 'idx_nguoi_dung_email_khoi_phuc'],
            ['cau_hoi', 'idx_cau_hoi_chuong_muc_do'],
            ['hoc_phan', 'uq_hoc_phan_ma_hp'],
            ['hoc_phan', 'uq_hoc_phan_slug'],
            ['chuong', 'uq_chuong_hoc_phan_thu_tu'],
            ['lop', 'uq_lop_ma_lop'],
            ['lop_sinh_vien', 'uq_lop_sinh_vien_cap'],
            ['ma_tran', 'uq_ma_tran_bkt_chuong_muc_do'],
            ['bai_lam', 'uq_bai_lam_lan_thu'],
            ['chi_tiet_bai_lam', 'uq_chi_tiet_bai_lam_cau_hoi'],
            ['chi_tiet_bai_lam', 'uq_chi_tiet_bai_lam_thu_tu'],
        ];

        foreach ($dsIndexTen as [$bang, $tenIndex]) {
            if (Schema::hasTable($bang) && $this->coTenIndex($bang, $tenIndex)) {
                DB::statement("ALTER TABLE `{$bang}` DROP INDEX `{$tenIndex}`");
            }
        }
    }

    private function laMySqlHoacMariaDb(): bool
    {
        return in_array(DB::getDriverName(), ['mysql', 'mariadb'], true);
    }

    private function coTenIndex(string $bang, string $tenIndex): bool
    {
        $rows = DB::select(
            'SELECT 1 FROM information_schema.STATISTICS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND INDEX_NAME = ? LIMIT 1',
            [$bang, $tenIndex]
        );

        return $rows !== [];
    }

    private function coUniqueTrenCot(string $bang, array $cacCot): bool
    {
        $chuoiCot = strtolower(implode(',', $cacCot));
        $rows = DB::select(
            "SELECT INDEX_NAME, GROUP_CONCAT(COLUMN_NAME ORDER BY SEQ_IN_INDEX SEPARATOR ',') AS cols
             FROM information_schema.STATISTICS
             WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND NON_UNIQUE = 0
             GROUP BY INDEX_NAME",
            [$bang]
        );

        foreach ($rows as $row) {
            if (strtolower((string) $row->cols) === $chuoiCot) {
                return true;
            }
        }

        return false;
    }

    private function coIndexTrenCot(string $bang, array $cacCot): bool
    {
        $chuoiCot = strtolower(implode(',', $cacCot));
        $rows = DB::select(
            "SELECT INDEX_NAME, GROUP_CONCAT(COLUMN_NAME ORDER BY SEQ_IN_INDEX SEPARATOR ',') AS cols
             FROM information_schema.STATISTICS
             WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?
             GROUP BY INDEX_NAME",
            [$bang]
        );

        foreach ($rows as $row) {
            if (strtolower((string) $row->cols) === $chuoiCot) {
                return true;
            }
        }

        return false;
    }

    private function coKhoaNgoai(string $bang, string $cot, string $bangDich): bool
    {
        $rows = DB::select(
            "SELECT 1 FROM information_schema.KEY_COLUMN_USAGE
             WHERE TABLE_SCHEMA = DATABASE()
               AND TABLE_NAME = ?
               AND COLUMN_NAME = ?
               AND REFERENCED_TABLE_NAME = ?
             LIMIT 1",
            [$bang, $cot, $bangDich]
        );

        return $rows !== [];
    }

    private function coCheckConstraint(string $bang, string $tenCheck): bool
    {
        $rows = DB::select(
            "SELECT 1 FROM information_schema.TABLE_CONSTRAINTS
             WHERE CONSTRAINT_SCHEMA = DATABASE()
               AND TABLE_NAME = ?
               AND CONSTRAINT_NAME = ?
               AND CONSTRAINT_TYPE = 'CHECK'
             LIMIT 1",
            [$bang, $tenCheck]
        );

        return $rows !== [];
    }
};
