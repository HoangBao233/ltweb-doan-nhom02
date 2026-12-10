<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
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
}
