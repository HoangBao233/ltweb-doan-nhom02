<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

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
}
