<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BaiLam extends Model
{
    protected $table = 'bai_lam';

    protected $fillable = [
        'bai_kiem_tra_id',
        'sinh_vien_id',
        'lan_thu',
        'trang_thai',
        'bat_dau',
        'han_nop',
        'nop_luc',
        'diem',
        'so_cau_dung',
        'tong_so_cau',
        'so_lan_roi_trang',
    ];

    protected function casts(): array
    {
        return [
            'bat_dau' => 'datetime',
            'han_nop' => 'datetime',
            'nop_luc' => 'datetime',
            'diem' => 'decimal:2',
        ];
    }

    public function baiKiemTra(): BelongsTo
    {
        return $this->belongsTo(BaiKiemTra::class, 'bai_kiem_tra_id');
    }

    public function sinhVien(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sinh_vien_id');
    }

    public function chiTiets(): HasMany
    {
        return $this->hasMany(ChiTietBaiLam::class, 'bai_lam_id')->orderBy('thu_tu_cau');
    }
}
