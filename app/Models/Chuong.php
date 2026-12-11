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
     * Tên chương chuẩn để hiển thị (tránh lặp "Chương X: Chương X..." nếu tên đã có tiền tố).
     */
    public function tenHienThi(): string
    {
        $ten = trim((string) $this->ten);
        if (preg_match('/^chương\s+\d+\b/ui', $ten) === 1) {
            return $ten;
        }

        return 'Chương ' . $this->thu_tu . ($ten !== '' ? ': ' . $ten : '');
    }
}
