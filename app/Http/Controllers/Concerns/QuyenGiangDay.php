<?php

namespace App\Http\Controllers\Concerns;

use App\Models\HocPhan;
use App\Models\Lop;
use App\Models\User;
use Illuminate\Support\Collection;

trait QuyenGiangDay
{
    /**
     * Lấy danh sách học phần (kèm chương đã sắp xếp) mà giảng viên phụ trách hoặc toàn bộ nếu là Quản trị viên.
     *
     * @return Collection<int, HocPhan>
     */
    protected function layHocPhanDuocQuyen(User $user): Collection
    {
        $query = HocPhan::with(['chuongs' => fn ($q) => $q->orderBy('thu_tu')])
            ->orderBy('thu_tu');

        if (! $user->laQuanTri()) {
            $lopHpIds = $user->lopGiangDay()->pluck('hoc_phan_id');
            $query->where(function ($q) use ($user, $lopHpIds): void {
                $q->where('giang_vien_id', $user->id)
                    ->orWhereIn('id', $lopHpIds);
            });
        }

        return $query->get();
    }

    /**
     * Lấy danh sách lớp học phần mà giảng viên phụ trách (hoặc toàn bộ nếu là Quản trị viên).
     *
     * @return Collection<int, Lop>
     */
    protected function layLopDuocQuyen(User $user): Collection
    {
        $query = Lop::with(['hocPhan.chuongs' => fn ($q) => $q->orderBy('thu_tu')])
            ->orderBy('ma_lop');

        if (! $user->laQuanTri()) {
            $hpSoHuuIds = HocPhan::where('giang_vien_id', $user->id)->pluck('id');
            $query->where(function ($q) use ($user, $hpSoHuuIds): void {
                $q->where('giang_vien_id', $user->id)
                    ->orWhereIn('hoc_phan_id', $hpSoHuuIds);
            });
        }

        return $query->get();
    }
}
