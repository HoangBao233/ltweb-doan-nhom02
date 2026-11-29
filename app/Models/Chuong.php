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
}
