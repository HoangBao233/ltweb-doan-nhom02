<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaTran extends Model
{
    protected $table = 'ma_tran';

    public $timestamps = false;

    protected $fillable = [
        'bai_kiem_tra_id',
        'chuong_id',
        'muc_do',
        'so_cau',
    ];

    public function baiKiemTra(): BelongsTo
    {
        return $this->belongsTo(BaiKiemTra::class, 'bai_kiem_tra_id');
    }

    public function chuong(): BelongsTo
    {
        return $this->belongsTo(Chuong::class, 'chuong_id');
    }
}
