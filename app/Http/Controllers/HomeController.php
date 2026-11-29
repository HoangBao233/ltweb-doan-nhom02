<?php

namespace App\Http\Controllers;

use App\Models\BaiKiemTra;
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
        $muc = is_string($mucRaw) && in_array($mucRaw, ['bai-giang', 'tai-lieu', 'bai-kiem-tra', 'ket-qua'], true)
            ? $mucRaw
            : 'bai-giang';

        return view('hoc-phan', [
            'hocPhan' => $hocPhan,
            'muc' => $muc,
        ]);
    }
}
