<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class HocPhan extends Model
{
    protected $table = 'hoc_phan';

    protected $fillable = [
        'ma_hp',
        'ten',
        'slug',
        'mo_ta',
        'so_tin_chi',
        'thu_tu',
        'hien_tren_header',
        'giang_vien_id',
    ];

    protected function casts(): array
    {
        return [
            'hien_tren_header' => 'boolean',
            'so_tin_chi' => 'integer',
            'thu_tu' => 'integer',
        ];
    }

    public function giangVien(): BelongsTo
    {
        return $this->belongsTo(User::class, 'giang_vien_id');
    }

    public function chuongs(): HasMany
    {
        return $this->hasMany(Chuong::class, 'hoc_phan_id')->orderBy('thu_tu');
    }

    public function lops(): HasMany
    {
        return $this->hasMany(Lop::class, 'hoc_phan_id');
    }

    /**
     * Chuẩn hóa chuỗi tiếng Việt về chữ thường không dấu (gồm cả đ/Đ -> d) để tìm kiếm nhất quán.
     */
    public static function chuanHoaTimKiem(string $chuoi): string
    {
        $khongDau = Str::ascii(strtr($chuoi, ['đ' => 'd', 'Đ' => 'D']));

        return trim((string) preg_replace('/\s+/', ' ', mb_strtolower($khongDau, 'UTF-8')));
    }

    /**
     * Kiểm tra học phần có khớp từ khóa (có dấu, không dấu, chữ hoa/thường đều khớp).
     */
    public function khopTuKhoa(string $tuKhoa, bool $gomMoTa = true): bool
    {
        $kim = self::chuanHoaTimKiem($tuKhoa);
        if ($kim === '') {
            return true;
        }

        $cacTruong = [$this->ten, $this->ma_hp];
        if ($gomMoTa) {
            $cacTruong[] = (string) ($this->mo_ta ?? '');
        }

        foreach ($cacTruong as $giaTri) {
            if (str_contains(self::chuanHoaTimKiem((string) $giaTri), $kim)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Lọc danh sách học phần theo phạm vi lớp học của người dùng đăng nhập.
     * Khách chưa đăng nhập và Quản trị viên xem toàn bộ danh mục học phần.
     */
    public function scopeTrongPhamViNguoiDung(Builder $query, ?User $user): Builder
    {
        if ($user === null || $user->laQuanTri()) {
            return $query;
        }

        if ($user->laGiangVien()) {
            return $query->where(function (Builder $q) use ($user): void {
                $q->where('giang_vien_id', $user->id)
                    ->orWhereHas('lops', fn (Builder $lq) => $lq->where('giang_vien_id', $user->id));
            });
        }

        return $query->whereHas('lops.sinhViens', fn (Builder $sq) => $sq->where('nguoi_dung.id', $user->id));
    }

    /**
     * Kiểm tra người dùng hiện tại có được phép truy cập học phần này hay không.
     */
    public function kiemTraNguoiDungThuocHocPhan(?User $user): bool
    {
        if ($user === null || $user->laQuanTri()) {
            return true;
        }

        if ($user->laGiangVien()) {
            return (int) $this->giang_vien_id === (int) $user->id
                || $this->lops()->where('giang_vien_id', $user->id)->exists();
        }

        return $this->lops()
            ->whereHas('sinhViens', fn (Builder $sq) => $sq->where('nguoi_dung.id', $user->id))
            ->exists();
    }

    /**
     * Trả về danh sách lớp thuộc học phần mà người dùng được phân quyền xem.
     */
    public function dsLopHienThiCho(?User $user): Collection
    {
        $dsLop = $this->relationLoaded('lops') ? $this->lops : $this->lops()->get();

        if ($user === null || $user->laQuanTri()) {
            return $dsLop;
        }

        if ($user->laGiangVien()) {
            if ((int) $this->giang_vien_id === (int) $user->id) {
                return $dsLop;
            }

            return $dsLop->where('giang_vien_id', $user->id)->values();
        }

        return $dsLop->filter(function (Lop $lop) use ($user): bool {
            if ($lop->relationLoaded('sinhViens')) {
                return $lop->sinhViens->contains('id', $user->id);
            }

            return $lop->sinhViens()->where('nguoi_dung.id', $user->id)->exists();
        })->values();
    }
}
