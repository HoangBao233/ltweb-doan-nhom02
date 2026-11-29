<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChiTietBaiLam extends Model
{
    protected $table = 'chi_tiet_bai_lam';

    public $timestamps = false;

    protected $fillable = [
        'bai_lam_id',
        'cau_hoi_id',
        'thu_tu_cau',
        'thu_tu_lua_chon',
        'lua_chon_da_chon',
        'dung',
    ];

    protected function casts(): array
    {
        return [
            'thu_tu_lua_chon' => 'array',
            'lua_chon_da_chon' => 'array',
            'dung' => 'boolean',
        ];
    }

    public function baiLam(): BelongsTo
    {
        return $this->belongsTo(BaiLam::class, 'bai_lam_id');
    }

    public function cauHoi(): BelongsTo
    {
        return $this->belongsTo(CauHoi::class, 'cau_hoi_id');
    }
}
