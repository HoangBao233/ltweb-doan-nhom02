<?php

namespace Database\Seeders;

use App\Models\BaiKiemTra;
use App\Models\BaiLam;
use App\Models\CauHoi;
use App\Models\ChiTietBaiLam;
use App\Models\User;
use Illuminate\Database\Seeder;

class ThongKeMauSeeder extends Seeder
{
    /**
     * Bổ sung dữ liệu lượt làm bài mẫu đa dạng mức điểm qua nhiều ngày để trực quan hóa biểu đồ & thống kê câu hỏi.
     */
    public function run(): void
    {
        $dsBaiKT = BaiKiemTra::with(['lop.sinhViens', 'maTrans'])->get();
        if ($dsBaiKT->isEmpty()) {
            return;
        }

        // Kịch bản tỷ lệ chọn đúng của từng sinh viên để tạo phổ điểm tự nhiên (từ 3.33 đến 10.0)
        $kichBanTheoEmail = [
            'bao@ued.vn' => ['xac_suat_dung' => 100, 'ngay_truoc' => 5, 'roi_tab' => 0],
            'tan@ued.vn' => ['xac_suat_dung' => 85,  'ngay_truoc' => 4, 'roi_tab' => 0],
            'chau@ued.vn' => ['xac_suat_dung' => 70, 'ngay_truoc' => 3, 'roi_tab' => 1],
            'thinh@ued.vn' => ['xac_suat_dung' => 95, 'ngay_truoc' => 2, 'roi_tab' => 0],
            'lan@ued.vn' => ['xac_suat_dung' => 55,  'ngay_truoc' => 1, 'roi_tab' => 2],
            'an@ued.vn' => ['xac_suat_dung' => 30,   'ngay_truoc' => 0, 'roi_tab' => 3],
        ];

        foreach ($dsBaiKT as $baiKT) {
            if (BaiLam::where('bai_kiem_tra_id', $baiKT->id)->exists()) {
                continue;
            }

            $cauHois = collect();
            foreach ($baiKT->maTrans as $mt) {
                $chon = CauHoi::with('luaChons')
                    ->where('chuong_id', $mt->chuong_id)
                    ->where('muc_do', $mt->muc_do)
                    ->orderBy('id')
                    ->limit($mt->so_cau)
                    ->get();
                $cauHois = $cauHois->concat($chon);
            }

            if ($cauHois->isEmpty()) {
                continue;
            }

            foreach ($baiKT->lop->sinhViens as $idxSv => $sv) {
                /** @var User $sv */
                $cauHinh = $kichBanTheoEmail[$sv->email] ?? [
                    'xac_suat_dung' => 65,
                    'ngay_truoc' => $idxSv % 5,
                    'roi_tab' => 0,
                ];

                $batDau = now()->subDays($cauHinh['ngay_truoc'])->subMinutes(22);
                $nopLuc = $batDau->copy()->addMinutes(12 + ($idxSv % 10));

                $baiLam = BaiLam::create([
                    'bai_kiem_tra_id' => $baiKT->id,
                    'sinh_vien_id' => $sv->id,
                    'lan_thu' => 1,
                    'trang_thai' => 'da_nop',
                    'bat_dau' => $batDau,
                    'han_nop' => $batDau->copy()->addMinutes($baiKT->thoi_gian_phut),
                    'nop_luc' => $nopLuc,
                    'tong_so_cau' => $cauHois->count(),
                    'so_cau_dung' => 0,
                    'diem' => 0,
                    'so_lan_roi_trang' => $cauHinh['roi_tab'],
                ]);

                $soCauDung = 0;

                foreach ($cauHois->values() as $thuTu => $ch) {
                    $thuTuLuaChon = $ch->luaChons->pluck('id')->map(fn ($id) => (int) $id)->all();
                    $dapAnDung = $ch->luaChons->where('la_dap_an', true)->pluck('id')->map(fn ($id) => (int) $id)->values()->all();
                    $dapAnSai = $ch->luaChons->where('la_dap_an', false)->pluck('id')->map(fn ($id) => (int) $id)->values()->all();

                    // Quyết định đúng/sai có chủ đích: câu càng về sau (vận dụng) tỷ lệ sai càng cao hơn
                    $nguong = $cauHinh['xac_suat_dung'] - ($thuTu * 15);
                    $lamDung = ($nguong >= 50);

                    if ($lamDung && $dapAnDung !== []) {
                        $daChon = $dapAnDung;
                        $soCauDung++;
                    } else {
                        // Cố tình ưu tiên chọn phương án nhiễu đầu tiên để làm nổi bật thống kê "phương án sai phổ biến"
                        $daChon = $dapAnSai !== [] ? [$dapAnSai[0]] : [];
                        $lamDung = false;
                    }

                    ChiTietBaiLam::create([
                        'bai_lam_id' => $baiLam->id,
                        'cau_hoi_id' => $ch->id,
                        'thu_tu_cau' => $thuTu + 1,
                        'thu_tu_lua_chon' => $thuTuLuaChon,
                        'lua_chon_da_chon' => $daChon,
                        'dung' => $lamDung,
                    ]);
                }

                $tongCau = $cauHois->count();
                $baiLam->so_cau_dung = $soCauDung;
                $baiLam->diem = $tongCau > 0 ? round(($soCauDung / $tongCau) * 10, 2) : 0.0;
                $baiLam->save();
            }
        }
    }
}

