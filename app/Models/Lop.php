<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lop extends Model
{
    protected $table = 'lop';

    protected $fillable = [
        'hoc_phan_id',
        'giang_vien_id',
        'ma_lop',
        'ten_lop',
        'hoc_ky',
        'nam_hoc',
    ];

    public function hocPhan(): BelongsTo
    {
        return $this->belongsTo(HocPhan::class, 'hoc_phan_id');
    }

    public function giangVien(): BelongsTo
    {
        return $this->belongsTo(User::class, 'giang_vien_id');
    }

    public function sinhViens(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'lop_sinh_vien', 'lop_id', 'sinh_vien_id')
            ->withPivot('ngay_tham_gia');
    }

    public function baiKiemTras(): HasMany
    {
        return $this->hasMany(BaiKiemTra::class, 'lop_id');
    }
}
