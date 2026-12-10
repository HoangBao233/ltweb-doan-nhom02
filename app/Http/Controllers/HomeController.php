<?php

namespace App\Http\Controllers;

use App\Models\BaiKiemTra;
use App\Models\BaiLam;
use App\Models\CauHoi;
use App\Models\HocPhan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request): View
    {
        $tuKhoa = $request->query('q');
        $tuKhoa = is_string($tuKhoa) ? trim($tuKhoa) : '';

        $query = HocPhan::query()
            ->withCount('chuongs')
            ->orderBy('thu_tu');

        if ($tuKhoa !== '') {
            $safeLike = '%' . addcslashes($tuKhoa, '%_\\') . '%';
            $query->where(function ($q) use ($safeLike): void {
                $q->where('ten', 'like', $safeLike)
                  ->orWhere('ma_hp', 'like', $safeLike)
                  ->orWhere('mo_ta', 'like', $safeLike);
            });
        }

        $dsHocPhan = $query->get();
        $tongCauHoi = CauHoi::count();
        $tongBaiKiemTra = BaiKiemTra::count();

        return view('trang-chu', [
            'dsHocPhan' => $dsHocPhan,
            'tuKhoa' => $tuKhoa,
            'tongCauHoi' => $tongCauHoi,
            'tongBaiKiemTra' => $tongBaiKiemTra,
        ]);
    }

    public function hocPhan(Request $request, string $slug): View
    {
        $hocPhan = HocPhan::with([
            'giangVien',
            'chuongs' => fn ($q) => $q->withCount('cauHois'),
            'lops.baiKiemTras',
        ])->where('slug', $slug)->firstOrFail();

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

        $dsBaiKTIds = $hocPhan->lops->flatMap->baiKiemTras->pluck('id');
        $dsDiemCaNhan = collect();
        $dsDiemLop = collect();
        $user = $request->user();

        if ($user !== null && $dsBaiKTIds->isNotEmpty()) {
            $dsDiemCaNhan = BaiLam::with(['baiKiemTra.lop'])
                ->where('sinh_vien_id', $user->id)
                ->whereIn('bai_kiem_tra_id', $dsBaiKTIds)
                ->orderByDesc('bat_dau')
                ->orderByDesc('lan_thu')
                ->get();

            $laGiangVienMon = $user->laQuanTri()
                || ($user->laGiangVien() && (
                    $hocPhan->giang_vien_id === $user->id
                    || $hocPhan->lops->contains('giang_vien_id', $user->id)
                ));

            if ($laGiangVienMon) {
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
            'dsDiemCaNhan' => $dsDiemCaNhan,
            'dsDiemLop' => $dsDiemLop,
        ]);
    }

    public function chuong(string $slug, int $thuTu): View
    {
        $hocPhan = HocPhan::with([
            'giangVien',
            'chuongs' => fn ($q) => $q->withCount('cauHois')->with('taiLieus'),
            'lops.baiKiemTras',
        ])->where('slug', $slug)->firstOrFail();

        $chuong = $hocPhan->chuongs->firstWhere('thu_tu', $thuTu);
        abort_if($chuong === null, 404);

        $user = auth()->user();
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
            'coQuyenQuanLy' => $coQuyenQuanLy,
        ]);
    }
}
