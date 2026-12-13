<?php

namespace App\Http\Controllers;

use App\Models\BaiKiemTra;
use App\Models\BaiLam;
use App\Models\CauHoi;
use App\Models\HocPhan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request): View
    {
        $tuKhoa = $request->query('q');
        $tuKhoa = is_string($tuKhoa) ? trim($tuKhoa) : '';

        $tinChiRaw = $request->query('tin_chi');
        $tinChi = is_string($tinChiRaw) && ctype_digit(trim($tinChiRaw))
            ? (int) trim($tinChiRaw)
            : null;
        if ($tinChi !== null && $tinChi <= 0) {
            $tinChi = null;
        }

        $giangVienRaw = $request->query('giang_vien');
        $giangVienId = is_string($giangVienRaw) && ctype_digit(trim($giangVienRaw))
            ? (int) trim($giangVienRaw)
            : null;
        if ($giangVienId !== null && $giangVienId <= 0) {
            $giangVienId = null;
        }

        $dsSapXepHopLe = ['mac_dinh', 'ten_asc', 'ten_desc', 'tin_chi_desc', 'chuong_desc'];
        $sapXepRaw = $request->query('sap_xep');
        $sapXep = is_string($sapXepRaw) && in_array($sapXepRaw, $dsSapXepHopLe, true)
            ? $sapXepRaw
            : 'mac_dinh';

        $user = $request->user();

        $dsTinChi = HocPhan::query()
            ->trongPhamViNguoiDung($user)
            ->whereNotNull('so_tin_chi')
            ->select('so_tin_chi')
            ->distinct()
            ->orderBy('so_tin_chi')
            ->pluck('so_tin_chi');

        $dsGiangVienLoc = User::query()
            ->whereIn(
                'id',
                HocPhan::query()
                    ->trongPhamViNguoiDung($user)
                    ->select('giang_vien_id')
                    ->whereNotNull('giang_vien_id')
            )
            ->orderBy('ho_ten')
            ->get(['id', 'ho_ten']);

        $query = HocPhan::query()
            ->trongPhamViNguoiDung($user)
            ->withCount('chuongs')
            ->with([
                'lops' => function ($q) use ($user): void {
                    if ($user !== null && $user->laSinhVien()) {
                        $q->whereHas('sinhViens', fn ($sq) => $sq->where('nguoi_dung.id', $user->id));
                    } elseif ($user !== null && $user->laGiangVien()) {
                        $q->where('giang_vien_id', $user->id);
                    }
                    $q->orderBy('ma_lop');
                },
            ])
            ->orderBy('thu_tu')
            ->orderBy('id');

        if ($tinChi !== null) {
            $query->where('so_tin_chi', $tinChi);
        }

        if ($giangVienId !== null) {
            $query->where('giang_vien_id', $giangVienId);
        }

        $tatCaKhongPhanTrang = $query->get();

        if ($tuKhoa !== '') {
            $tatCaKhongPhanTrang = $tatCaKhongPhanTrang
                ->filter(fn (HocPhan $hp): bool => $hp->khopTuKhoa($tuKhoa, true))
                ->values();
        }

        $tatCaKhongPhanTrang = match ($sapXep) {
            'ten_asc' => $tatCaKhongPhanTrang->sortBy(
                fn (HocPhan $hp): string => HocPhan::chuanHoaTimKiem($hp->ten) . '|' . str_pad((string) $hp->id, 6, '0', STR_PAD_LEFT),
                SORT_NATURAL
            )->values(),
            'ten_desc' => $tatCaKhongPhanTrang->sortByDesc(
                fn (HocPhan $hp): string => HocPhan::chuanHoaTimKiem($hp->ten) . '|' . str_pad((string) $hp->id, 6, '0', STR_PAD_LEFT),
                SORT_NATURAL
            )->values(),
            'tin_chi_desc' => $tatCaKhongPhanTrang->sortBy(
                fn (HocPhan $hp): string => str_pad((string) (999 - (int) $hp->so_tin_chi), 4, '0', STR_PAD_LEFT) . '|' . str_pad((string) $hp->thu_tu, 6, '0', STR_PAD_LEFT)
            )->values(),
            'chuong_desc' => $tatCaKhongPhanTrang->sortBy(
                fn (HocPhan $hp): string => str_pad((string) (9999 - (int) $hp->chuongs_count), 5, '0', STR_PAD_LEFT) . '|' . str_pad((string) $hp->thu_tu, 6, '0', STR_PAD_LEFT)
            )->values(),
            default => $tatCaKhongPhanTrang->values(),
        };

        $moiTrang = 8;
        $trangRaw = $request->query('page');
        $trangHienTai = is_string($trangRaw) && ctype_digit($trangRaw) && (int) $trangRaw >= 1
            ? (int) $trangRaw
            : 1;
        $tongSoTrang = max(1, (int) ceil($tatCaKhongPhanTrang->count() / $moiTrang));
        if ($trangHienTai > $tongSoTrang) {
            $trangHienTai = $tongSoTrang;
        }

        $dsHocPhan = new LengthAwarePaginator(
            $tatCaKhongPhanTrang->forPage($trangHienTai, $moiTrang)->values(),
            $tatCaKhongPhanTrang->count(),
            $moiTrang,
            $trangHienTai,
            [
                'path' => Paginator::resolveCurrentPath(),
                'pageName' => 'page',
            ]
        );
        $dsHocPhan->withQueryString()->fragment('danh-muc-hoc-phan');

        $tongCauHoi = CauHoi::count();
        $tongBaiKiemTra = BaiKiemTra::count();

        return view('trang-chu', [
            'dsHocPhan' => $dsHocPhan,
            'tuKhoa' => $tuKhoa,
            'tinChi' => $tinChi,
            'giangVienId' => $giangVienId,
            'sapXep' => $sapXep,
            'dsTinChi' => $dsTinChi,
            'dsGiangVienLoc' => $dsGiangVienLoc,
            'tongCauHoi' => $tongCauHoi,
            'tongBaiKiemTra' => $tongBaiKiemTra,
        ]);
    }

    public function hocPhan(Request $request, string $slug): View
    {
        $hocPhan = HocPhan::with([
            'giangVien',
            'chuongs' => fn ($q) => $q->withCount(['cauHois', 'taiLieus']),
            'lops.baiKiemTras.lop',
            'lops.sinhViens',
        ])->where('slug', $slug)->firstOrFail();

        $user = $request->user();
        abort_unless(
            $hocPhan->kiemTraNguoiDungThuocHocPhan($user),
            403,
            'Bạn chưa được phân vào lớp học phần nào của môn này.'
        );

        $coQuyenQuanLy = $user !== null && (
            $user->laQuanTri()
            || ($user->laGiangVien() && (
                $hocPhan->giang_vien_id === $user->id
                || $hocPhan->lops->contains('giang_vien_id', $user->id)
            ))
        );

        $dsLopHienThi = $hocPhan->dsLopHienThiCho($user);
        $dsBaiKT = $dsLopHienThi->flatMap->baiKiemTras->values();

        $mucRaw = $request->query('muc');
        $mucMap = [
            'bai-giang' => 'tai-lieu',
            'tai-lieu' => 'tai-lieu',
            'bai-kiem-tra' => 'bai-kiem-tra',
            'ket-qua' => 'diem-so',
            'diem-so' => 'diem-so',
        ];
        $muc = is_string($mucRaw) && isset($mucMap[$mucRaw])
            ? $mucMap[$mucRaw]
            : 'tat-ca';

        $dsBaiKTIds = $dsBaiKT->pluck('id');
        $dsDiemCaNhan = collect();
        $dsDiemLop = collect();

        if ($user !== null && $dsBaiKTIds->isNotEmpty()) {
            $dsDiemCaNhan = BaiLam::with(['baiKiemTra.lop'])
                ->where('sinh_vien_id', $user->id)
                ->whereIn('bai_kiem_tra_id', $dsBaiKTIds)
                ->orderByDesc('bat_dau')
                ->orderByDesc('lan_thu')
                ->get();

            if ($coQuyenQuanLy) {
                $dsDiemLop = BaiLam::with(['sinhVien', 'baiKiemTra.lop'])
                    ->whereIn('bai_kiem_tra_id', $dsBaiKTIds)
                    ->orderByDesc('nop_luc')
                    ->orderByDesc('bat_dau')
                    ->get();
            }
        }

        return view('hoc-phan', [
            'hocPhan' => $hocPhan,
            'muc' => $muc,
            'dsLopHienThi' => $dsLopHienThi,
            'dsBaiKT' => $dsBaiKT,
            'dsDiemCaNhan' => $dsDiemCaNhan,
            'dsDiemLop' => $dsDiemLop,
            'coQuyenQuanLy' => $coQuyenQuanLy,
        ]);
    }

    public function chuong(Request $request, string $slug, int $thuTu): View
    {
        $hocPhan = HocPhan::with([
            'giangVien',
            'chuongs' => fn ($q) => $q->withCount('cauHois')->with('taiLieus'),
            'lops.baiKiemTras',
            'lops.sinhViens',
        ])->where('slug', $slug)->firstOrFail();

        $user = $request->user();
        abort_unless(
            $hocPhan->kiemTraNguoiDungThuocHocPhan($user),
            403,
            'Bạn chưa được phân vào lớp học phần nào của môn này.'
        );

        $chuong = $hocPhan->chuongs->firstWhere('thu_tu', $thuTu);
        abort_if($chuong === null, 404);

        $coQuyenQuanLy = $user !== null && (
            $user->laQuanTri()
            || ($user->laGiangVien() && (
                $hocPhan->giang_vien_id === $user->id
                || $hocPhan->lops->contains('giang_vien_id', $user->id)
            ))
        );

        return view('chuong-tai-lieu', [
            'hocPhan' => $hocPhan,
            'chuong' => $chuong,
            'dsBaiKT' => $hocPhan->dsLopHienThiCho($user)->flatMap->baiKiemTras->values(),
            'coQuyenQuanLy' => $coQuyenQuanLy,
        ]);
    }
}
