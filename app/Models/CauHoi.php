<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CauHoi extends Model
{
    protected $table = 'cau_hoi';

    protected $fillable = [
        'chuong_id',
        'giang_vien_id',
        'loai',
        'muc_do',
        'noi_dung',
        'giai_thich',
    ];

    public function chuong(): BelongsTo
    {
        return $this->belongsTo(Chuong::class, 'chuong_id');
    }

    public function giangVien(): BelongsTo
    {
        return $this->belongsTo(User::class, 'giang_vien_id');
    }

    public function luaChons(): HasMany
    {
        return $this->hasMany(LuaChon::class, 'cau_hoi_id')->orderBy('thu_tu');
    }
}
