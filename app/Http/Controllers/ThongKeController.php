<?php

namespace App\Http\Controllers;

use App\Models\BaiKiemTra;
use App\Models\BaiLam;
use App\Models\CauHoi;
use App\Models\ChiTietBaiLam;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ThongKeController extends Controller
{
    /**
     * Trang tổng quan thống kê (Dashboard): lọc theo khoảng ngày, chỉ số tổng hợp và dữ liệu biểu đồ GROUP BY.
     */
    public function tongQuan(Request $request): View
    {
        $user = $request->user();

        $macDinhTu = now()->subDays(29)->toDateString();
        $macDinhDen = now()->toDateString();

        $tuNgayRaw = is_string($request->query('tu_ngay')) ? trim($request->query('tu_ngay')) : $macDinhTu;
        $denNgayRaw = is_string($request->query('den_ngay')) ? trim($request->query('den_ngay')) : $macDinhDen;

        try {
            $tuNgay = Carbon::createFromFormat('Y-m-d', $tuNgayRaw)->startOfDay();
        } catch (\Throwable) {
            $tuNgay = Carbon::parse($macDinhTu)->startOfDay();
        }

        try {
            $denNgay = Carbon::createFromFormat('Y-m-d', $denNgayRaw)->endOfDay();
        } catch (\Throwable) {
            $denNgay = Carbon::parse($macDinhDen)->endOfDay();
        }

        if ($tuNgay->greaterThan($denNgay)) {
            [$tuNgay, $denNgay] = [$denNgay->copy()->startOfDay(), $tuNgay->copy()->endOfDay()];
        }

        // Danh sách bài kiểm tra thuộc phạm vi quyền của người dùng
        $baiKiemTraQuery = BaiKiemTra::with(['lop.hocPhan'])
            ->orderByDesc('mo_luc');

        if (! $user->laQuanTri()) {
            $baiKiemTraQuery->where('giang_vien_id', $user->id);
        }

        $dsBaiKiemTra = $baiKiemTraQuery->get();
        $dsBaiKiemTraIds = $dsBaiKiemTra->pluck('id');

        // Cơ sở truy vấn các bài làm đã chấm trong khoảng ngày
        $coSoBaiLam = BaiLam::query()
            ->whereIn('bai_kiem_tra_id', $dsBaiKiemTraIds)
            ->whereIn('trang_thai', ['da_nop', 'het_gio'])
            ->whereNotNull('diem')
            ->whereBetween(DB::raw('COALESCE(nop_luc, bat_dau)'), [$tuNgay, $denNgay]);

        $tongLuotCham = (clone $coSoBaiLam)->count();
        $diemTrungBinh = $tongLuotCham > 0
            ? round((float) (clone $coSoBaiLam)->avg('diem'), 2)
            : null;
        $soLuotDat = $tongLuotCham > 0
            ? (clone $coSoBaiLam)->where('diem', '>=', 5)->count()
            : 0;
        $tyLeDat = $tongLuotCham > 0
            ? round(($soLuotDat / $tongLuotCham) * 100, 1)
            : 0.0;
        $soBaiCanhBaoRoiTab = $tongLuotCham > 0
            ? (clone $coSoBaiLam)->where('so_lan_roi_trang', '>=', 2)->count()
            : 0;

        // Biểu đồ 1: Phổ điểm chia 5 mức bằng SQL GROUP BY
        $phoDiemRows = (clone $coSoBaiLam)
            ->selectRaw("
                CASE
                    WHEN diem < 4.0 THEN 'yeu'
                    WHEN diem < 5.0 THEN 'tb_yeu'
                    WHEN diem < 6.5 THEN 'trung_binh'
                    WHEN diem < 8.0 THEN 'kha'
                    ELSE 'gioi'
                END AS muc_diem,
                COUNT(*) AS so_luong
            ")
            ->groupBy('muc_diem')
            ->pluck('so_luong', 'muc_diem');

        $bieuDoPhoDiem = [
            'labels' => ['< 4.0 (Yếu)', '4.0 – 4.9', '5.0 – 6.4 (Đạt)', '6.5 – 7.9 (Khá)', '8.0 – 10 (Giỏi)'],
            'values' => [
                (int) ($phoDiemRows['yeu'] ?? 0),
                (int) ($phoDiemRows['tb_yeu'] ?? 0),
                (int) ($phoDiemRows['trung_binh'] ?? 0),
                (int) ($phoDiemRows['kha'] ?? 0),
                (int) ($phoDiemRows['gioi'] ?? 0),
            ],
        ];

        // Biểu đồ 2: Xu hướng lượt nộp bài & điểm trung bình theo ngày bằng SQL GROUP BY
        $theoNgayRows = (clone $coSoBaiLam)
            ->selectRaw('DATE(COALESCE(nop_luc, bat_dau)) AS ngay, COUNT(*) AS so_luot, ROUND(AVG(diem), 2) AS diem_tb')
            ->groupBy(DB::raw('DATE(COALESCE(nop_luc, bat_dau))'))
            ->orderBy('ngay')
            ->get();

        $bieuDoTheoNgay = [
            'labels' => $theoNgayRows->map(fn ($r) => Carbon::parse($r->ngay)->format('d/m'))->values()->all(),
            'counts' => $theoNgayRows->map(fn ($r) => (int) $r->so_luot)->values()->all(),
            'averages' => $theoNgayRows->map(fn ($r) => (float) $r->diem_tb)->values()->all(),
        ];

        // Thống kê tóm tắt theo từng bài kiểm tra trong khoảng ngày
        $thongKeTheoBai = (clone $coSoBaiLam)
            ->selectRaw('bai_kiem_tra_id, COUNT(*) AS so_luot, ROUND(AVG(diem), 2) AS diem_tb, MAX(diem) AS diem_cao_nhat, MIN(diem) AS diem_thap_nhat')
            ->groupBy('bai_kiem_tra_id')
            ->get()
            ->keyBy('bai_kiem_tra_id');

        return view('tai-khoan.thong-ke', [
            'user' => $user,
            'tuNgay' => $tuNgay->toDateString(),
            'denNgay' => $denNgay->toDateString(),
            'chiSo' => [
                'tong_luot_cham' => $tongLuotCham,
                'diem_trung_binh' => $diemTrungBinh,
                'so_luot_dat' => $soLuotDat,
                'ty_le_dat' => $tyLeDat,
                'canh_bao_roi_tab' => $soBaiCanhBaoRoiTab,
            ],
            'bieuDoPhoDiem' => $bieuDoPhoDiem,
            'bieuDoTheoNgay' => $bieuDoTheoNgay,
            'dsBaiKiemTra' => $dsBaiKiemTra,
            'thongKeTheoBai' => $thongKeTheoBai,
        ]);
    }

    /**
     * Phân tích chuyên sâu 1 bài kiểm tra: bảng điểm lớp & thống kê từng câu hỏi (tỷ lệ đúng, phương án nhiễu, độ phân biệt).
     */
    public function chiTietBaiKiemTra(Request $request, BaiKiemTra $baiKiemTra): View
    {
        $user = $request->user();
        $this->kiemTraQuyenXemThongKe($user, $baiKiemTra);

        $baiKiemTra->load(['lop.hocPhan', 'lop.sinhViens', 'maTrans.chuong']);

        $dsBaiLamDaCham = BaiLam::with('sinhVien')
            ->where('bai_kiem_tra_id', $baiKiemTra->id)
            ->whereIn('trang_thai', ['da_nop', 'het_gio'])
            ->whereNotNull('diem')
            ->orderByDesc('diem')
            ->orderBy('nop_luc')
            ->get();

        // Tổng hợp bảng điểm theo từng sinh viên trong lớp
        $bangDiemSinhVien = $this->tongHopBangDiemLop($baiKiemTra, $dsBaiLamDaCham);

        // Phân tích từng câu hỏi bằng GROUP BY + thống kê phương án sai phổ biến & độ phân biệt
        $phanTichCauHoi = $this->phanTichChatLuongCauHoi($baiKiemTra, $dsBaiLamDaCham);

        $tongLuotCham = $dsBaiLamDaCham->count();
        $diemTB = $tongLuotCham > 0 ? round((float) $dsBaiLamDaCham->avg('diem'), 2) : null;
        $diemCaoNhat = $tongLuotCham > 0 ? (float) $dsBaiLamDaCham->max('diem') : null;
        $tyLeDat = $tongLuotCham > 0
            ? round(($dsBaiLamDaCham->where('diem', '>=', 5)->count() / $tongLuotCham) * 100, 1)
            : 0.0;

        // Dữ liệu biểu đồ phổ điểm riêng của bài kiểm tra này
        $phoDiemBai = [
            'labels' => ['< 4.0', '4.0 – 4.9', '5.0 – 6.4', '6.5 – 7.9', '8.0 – 10'],
            'values' => [
                $dsBaiLamDaCham->filter(fn ($b) => (float) $b->diem < 4.0)->count(),
                $dsBaiLamDaCham->filter(fn ($b) => (float) $b->diem >= 4.0 && (float) $b->diem < 5.0)->count(),
                $dsBaiLamDaCham->filter(fn ($b) => (float) $b->diem >= 5.0 && (float) $b->diem < 6.5)->count(),
                $dsBaiLamDaCham->filter(fn ($b) => (float) $b->diem >= 6.5 && (float) $b->diem < 8.0)->count(),
                $dsBaiLamDaCham->filter(fn ($b) => (float) $b->diem >= 8.0)->count(),
            ],
        ];

        return view('tai-khoan.thong-ke-bai-kiem-tra', [
            'user' => $user,
            'baiKiemTra' => $baiKiemTra,
            'hocPhan' => $baiKiemTra->lop->hocPhan,
            'chiSoBai' => [
                'si_so_lop' => $baiKiemTra->lop->sinhViens->count(),
                'so_sv_da_thi' => $dsBaiLamDaCham->pluck('sinh_vien_id')->unique()->count(),
                'tong_luot_cham' => $tongLuotCham,
                'diem_trung_binh' => $diemTB,
                'diem_cao_nhat' => $diemCaoNhat,
                'ty_le_dat' => $tyLeDat,
            ],
            'phoDiemBai' => $phoDiemBai,
            'bangDiemSinhVien' => $bangDiemSinhVien,
            'phanTichCauHoi' => $phanTichCauHoi,
        ]);
    }

    /**
     * Xuất bảng điểm lớp ra tệp CSV chuẩn UTF-8 BOM (mở trực tiếp bằng Excel không lỗi tiếng Việt, chống CSV Injection).
     */
    public function xuatBangDiemCsv(Request $request, BaiKiemTra $baiKiemTra): StreamedResponse
    {
        $user = $request->user();
        $this->kiemTraQuyenXemThongKe($user, $baiKiemTra);

        $baiKiemTra->load(['lop.hocPhan', 'lop.sinhViens']);

        $dsBaiLamDaCham = BaiLam::with('sinhVien')
            ->where('bai_kiem_tra_id', $baiKiemTra->id)
            ->whereIn('trang_thai', ['da_nop', 'het_gio'])
            ->whereNotNull('diem')
            ->orderByDesc('diem')
            ->get();

        $bangDiem = $this->tongHopBangDiemLop($baiKiemTra, $dsBaiLamDaCham);
        $maLop = preg_replace('/[^A-Za-z0-9_-]/', '_', (string) ($baiKiemTra->lop->ma_lop ?? 'lop'));
        $tenTep = sprintf('bang-diem-%s-bai-%d-%s.csv', $maLop, $baiKiemTra->id, now()->format('Ymd-His'));

        return response()->streamDownload(function () use ($baiKiemTra, $bangDiem): void {
            $out = fopen('php://output', 'w');
            if ($out === false) {
                return;
            }

            // Ghi BOM UTF-8 để Microsoft Excel nhận diện đúng bảng mã tiếng Việt
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, [
                'STT',
                'Mã sinh viên',
                'Họ và tên',
                'Email',
                'Lớp học phần',
                'Bài kiểm tra',
                'Số lượt làm',
                'Điểm cao nhất',
                'Điểm lần cuối',
                'Số câu đúng (lần cao nhất)',
                'Tổng lần rời tab',
                'Nộp lúc',
                'Xếp loại',
            ]);

            foreach ($bangDiem as $idx => $dong) {
                /** @var User $sv */
                $sv = $dong['sinh_vien'];
                /** @var BaiLam|null $totNhat */
                $totNhat = $dong['bai_tot_nhat'];

                fputcsv($out, [
                    $idx + 1,
                    $this->lamSachOExcel((string) ($sv->ma_so ?: '—')),
                    $this->lamSachOExcel((string) $sv->ho_ten),
                    $this->lamSachOExcel((string) $sv->email),
                    $this->lamSachOExcel((string) ($baiKiemTra->lop->ma_lop . ' - ' . $baiKiemTra->lop->ten_lop)),
                    $this->lamSachOExcel((string) $baiKiemTra->tieu_de),
                    $dong['so_luot'],
                    $dong['diem_cao_nhat'] !== null ? number_format((float) $dong['diem_cao_nhat'], 2, '.', '') : 'Chưa thi',
                    $dong['diem_lan_cuoi'] !== null ? number_format((float) $dong['diem_lan_cuoi'], 2, '.', '') : '—',
                    $totNhat ? ($totNhat->so_cau_dung . '/' . $totNhat->tong_so_cau) : '—',
                    $dong['tong_roi_tab'],
                    $totNhat && $totNhat->nop_luc ? $totNhat->nop_luc->format('d/m/Y H:i:s') : '—',
                    $dong['xep_loai'],
                ]);
            }

            fclose($out);
        }, $tenTep, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Đảm bảo chỉ Quản trị viên hoặc Giảng viên phụ trách bài kiểm tra mới được xem thống kê / xuất điểm.
     */
    private function kiemTraQuyenXemThongKe(User $user, BaiKiemTra $baiKiemTra): void
    {
        $hopLe = $user->laQuanTri()
            || ($user->laGiangVien() && $baiKiemTra->giang_vien_id === $user->id);

        abort_unless($hopLe, 403, 'Bạn không có quyền truy cập thống kê của bài kiểm tra này.');
    }

    /**
     * Tổng hợp bảng điểm của tất cả sinh viên ghi danh trong lớp (kể cả sinh viên chưa dự thi).
     *
     * @param  \Illuminate\Support\Collection<int, BaiLam>  $dsBaiLamDaCham
     * @return array<int, array<string, mixed>>
     */
    private function tongHopBangDiemLop(BaiKiemTra $baiKiemTra, $dsBaiLamDaCham): array
    {
        $nhomTheoSv = $dsBaiLamDaCham->groupBy('sinh_vien_id');
        $dsSinhVien = $baiKiemTra->lop->sinhViens->keyBy('id');

        // Bổ sung cả những người làm bài ngoài danh sách (VD giảng viên/admin test thử đề)
        foreach ($dsBaiLamDaCham as $bl) {
            if ($bl->sinhVien && ! $dsSinhVien->has($bl->sinh_vien_id)) {
                $dsSinhVien->put($bl->sinh_vien_id, $bl->sinhVien);
            }
        }

        $ketQua = [];
        foreach ($dsSinhVien as $svId => $sv) {
            $cacLan = $nhomTheoSv->get($svId, collect());
            $baiTotNhat = $cacLan->sortByDesc(fn (BaiLam $b) => (float) $b->diem)->first();
            $baiLanCuoi = $cacLan->sortByDesc('lan_thu')->first();

            $diemCaoNhat = $baiTotNhat ? (float) $baiTotNhat->diem : null;
            $diemLanCuoi = $baiLanCuoi ? (float) $baiLanCuoi->diem : null;

            $ketQua[] = [
                'sinh_vien' => $sv,
                'so_luot' => $cacLan->count(),
                'bai_tot_nhat' => $baiTotNhat,
                'diem_cao_nhat' => $diemCaoNhat,
                'diem_lan_cuoi' => $diemLanCuoi,
                'tong_roi_tab' => (int) $cacLan->sum('so_lan_roi_trang'),
                'xep_loai' => $this->xepLoaiDiem($diemCaoNhat),
            ];
        }

        usort($ketQua, function (array $a, array $b): int {
            if ($a['diem_cao_nhat'] === null && $b['diem_cao_nhat'] === null) {
                return strcmp((string) $a['sinh_vien']->ho_ten, (string) $b['sinh_vien']->ho_ten);
            }
            if ($a['diem_cao_nhat'] === null) {
                return 1;
            }
            if ($b['diem_cao_nhat'] === null) {
                return -1;
            }

            return $b['diem_cao_nhat'] <=> $a['diem_cao_nhat'];
        });

        return $ketQua;
    }

    /**
     * Thống kê tỷ lệ đúng theo GROUP BY cau_hoi_id, tìm phương án sai bị chọn nhiều nhất và tính độ phân biệt.
     *
     * @param  \Illuminate\Support\Collection<int, BaiLam>  $dsBaiLamDaCham
     * @return array<int, array<string, mixed>>
     */
    private function phanTichChatLuongCauHoi(BaiKiemTra $baiKiemTra, $dsBaiLamDaCham): array
    {
        if ($dsBaiLamDaCham->isEmpty()) {
            return [];
        }

        $baiLamIds = $dsBaiLamDaCham->pluck('id');

        // 1. Truy vấn tổng hợp GROUP BY cau_hoi_id đúng chuẩn đặc tả LTW11
        $thongKeGop = ChiTietBaiLam::query()
            ->whereIn('bai_lam_id', $baiLamIds)
            ->selectRaw('cau_hoi_id, COUNT(*) AS tong_luot, SUM(CASE WHEN dung = 1 THEN 1 ELSE 0 END) AS so_luot_dung')
            ->groupBy('cau_hoi_id')
            ->get()
            ->keyBy('cau_hoi_id');

        if ($thongKeGop->isEmpty()) {
            return [];
        }

        // Chia nhóm 27% điểm cao và 27% điểm thấp (tối thiểu 1 bài mỗi nhóm khi có từ 3 bài trở lên) để tính Độ phân biệt
        $daSapXepDiem = $dsBaiLamDaCham->sortByDesc(fn (BaiLam $b) => (float) $b->diem)->values();
        $n = $daSapXepDiem->count();
        $kichThuocNhom = $n >= 3 ? max(1, (int) round($n * 0.27)) : 0;
        $nhomCaoIds = $kichThuocNhom > 0 ? $daSapXepDiem->take($kichThuocNhom)->pluck('id')->all() : [];
        $nhomThapIds = $kichThuocNhom > 0 ? $daSapXepDiem->slice($n - $kichThuocNhom)->pluck('id')->all() : [];

        $dsCauHoi = CauHoi::with(['luaChons', 'chuong'])
            ->whereIn('id', $thongKeGop->keys())
            ->get()
            ->keyBy('id');

        $tatCaChiTiet = ChiTietBaiLam::query()
            ->whereIn('bai_lam_id', $baiLamIds)
            ->get()
            ->groupBy('cau_hoi_id');

        $ketQua = [];

        foreach ($thongKeGop as $cauHoiId => $gop) {
            $cauHoi = $dsCauHoi->get($cauHoiId);
            if (! $cauHoi) {
                continue;
            }

            $tongLuot = (int) $gop->tong_luot;
            $soLuotDung = (int) $gop->so_luot_dung;
            $tyLeDung = $tongLuot > 0 ? round(($soLuotDung / $tongLuot) * 100, 1) : 0.0;

            $chiTietsCau = $tatCaChiTiet->get($cauHoiId, collect());
            $demLuaChon = [];
            $dungNhomCao = 0;
            $tongNhomCao = 0;
            $dungNhomThap = 0;
            $tongNhomThap = 0;

            foreach ($chiTietsCau as $ct) {
                foreach (($ct->lua_chon_da_chon ?? []) as $lcId) {
                    $lcIdInt = (int) $lcId;
                    $demLuaChon[$lcIdInt] = ($demLuaChon[$lcIdInt] ?? 0) + 1;
                }

                if ($kichThuocNhom > 0) {
                    if (in_array($ct->bai_lam_id, $nhomCaoIds, true)) {
                        $tongNhomCao++;
                        if ($ct->dung) {
                            $dungNhomCao++;
                        }
                    } elseif (in_array($ct->bai_lam_id, $nhomThapIds, true)) {
                        $tongNhomThap++;
                        if ($ct->dung) {
                            $dungNhomThap++;
                        }
                    }
                }
            }

            // Tìm phương án SAI bị sinh viên chọn nhiều nhất
            $phuongAnSaiPhoBien = null;
            $soLanChonSaiMax = 0;

            foreach ($cauHoi->luaChons as $lc) {
                if ($lc->la_dap_an) {
                    continue;
                }
                $soLan = $demLuaChon[$lc->id] ?? 0;
                if ($soLan > $soLanChonSaiMax) {
                    $soLanChonSaiMax = $soLan;
                    $phuongAnSaiPhoBien = [
                        'noi_dung' => $lc->noi_dung,
                        'so_luot' => $soLan,
                        'ty_le' => $tongLuot > 0 ? round(($soLan / $tongLuot) * 100, 1) : 0.0,
                    ];
                }
            }

            // Tính chỉ số phân biệt D = P_cao - P_thap (-1.00 đến +1.00)
            $doPhanBiet = null;
            if ($tongNhomCao > 0 && $tongNhomThap > 0) {
                $doPhanBiet = round(($dungNhomCao / $tongNhomCao) - ($dungNhomThap / $tongNhomThap), 2);
            }

            $ketQua[] = [
                'cau_hoi' => $cauHoi,
                'tong_luot' => $tongLuot,
                'so_luot_dung' => $soLuotDung,
                'ty_le_dung' => $tyLeDung,
                'phuong_an_sai_pho_bien' => $phuongAnSaiPhoBien,
                'do_phan_biet' => $doPhanBiet,
                'danh_gia' => $this->danhGiaChatLuongCau($tyLeDung, $doPhanBiet),
            ];
        }

        // Sắp xếp câu khó / tỷ lệ đúng thấp lên đầu để giảng viên dễ phát hiện lỗ hổng kiến thức
        usort($ketQua, fn (array $a, array $b): int => $a['ty_le_dung'] <=> $b['ty_le_dung']);

        return $ketQua;
    }

    /**
     * Gắn nhãn chất lượng câu hỏi dựa trên Độ khó (% đúng) và Độ phân biệt (D).
     *
     * @return array{nhan: string, kieu: string}
     */
    private function danhGiaChatLuongCau(float $tyLeDung, ?float $doPhanBiet): array
    {
        if ($doPhanBiet !== null && $doPhanBiet < 0) {
            return ['nhan' => 'Cần rà soát đáp án', 'kieu' => 'canh-bao'];
        }
        if ($tyLeDung < 35.0) {
            return ['nhan' => 'Câu khó', 'kieu' => 'kho'];
        }
        if ($tyLeDung > 80.0) {
            return ['nhan' => 'Câu dễ', 'kieu' => 'de'];
        }

        return ['nhan' => 'Phân hóa tốt', 'kieu' => 'tot'];
    }

    private function xepLoaiDiem(?float $diem): string
    {
        if ($diem === null) {
            return 'Chưa dự thi';
        }
        if ($diem >= 8.0) {
            return 'Giỏi';
        }
        if ($diem >= 6.5) {
            return 'Khá';
        }
        if ($diem >= 5.0) {
            return 'Đạt';
        }

        return 'Chưa đạt';
    }

    /**
     * Phòng chống CSV Formula Injection khi mở bằng Microsoft Excel / LibreOffice Calc.
     */
    private function lamSachOExcel(string $giaTri): string
    {
        $trimmed = ltrim($giaTri);
        if ($trimmed !== '' && in_array($trimmed[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'" . $giaTri;
        }

        return $giaTri;
    }
}

