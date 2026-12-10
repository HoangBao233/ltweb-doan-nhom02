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

    /**
     * Nhãn hiển thị tiếng Việt cho mức độ nhận thức của câu hỏi.
     */
    public function tenMucDo(): string
    {
        return match ($this->muc_do) {
            'nhan_biet' => 'Nhận biết',
            'thong_hieu' => 'Thông hiểu',
            'van_dung' => 'Vận dụng',
            default => (string) $this->muc_do,
        };
    }

    /**
     * Nhãn hiển thị tiếng Việt cho loại câu hỏi.
     */
    public function tenLoai(): string
    {
        return match ($this->loai) {
            'nhieu_dap_an' => 'Nhiều đáp án',
            default => 'Một đáp án',
        };
    }
}
