<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Chuong extends Model
{
    protected $table = 'chuong';

    protected $fillable = [
        'hoc_phan_id',
        'thu_tu',
        'ten',
        'mo_ta',
    ];

    public function hocPhan(): BelongsTo
    {
        return $this->belongsTo(HocPhan::class, 'hoc_phan_id');
    }

    public function cauHois(): HasMany
    {
        return $this->hasMany(CauHoi::class, 'chuong_id');
    }

    public function taiLieus(): HasMany
    {
        return $this->hasMany(TaiLieu::class, 'chuong_id')->orderByDesc('created_at');
    }

    /**
     * Tên mục / bài học / chương để hiển thị (tôn trọng nguyên văn tên giảng viên đặt như "Bài 1...", "Tuần 1...", "Chương 1...").
     */
    public function tenHienThi(): string
    {
        $ten = trim((string) $this->ten);
        if ($ten !== '') {
            return $ten;
        }

        return 'Bài ' . $this->thu_tu;
    }
}
