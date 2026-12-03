<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BaiKiemTra extends Model
{
    protected $table = 'bai_kiem_tra';

    protected $fillable = [
        'lop_id',
        'giang_vien_id',
        'tieu_de',
        'mo_ta',
        'thoi_gian_phut',
        'mo_luc',
        'dong_luc',
        'so_lan_toi_da',
        'mat_khau_phong',
        'cho_xem_dap_an',
        'xao_cau',
        'xao_dap_an',
    ];

    protected function casts(): array
    {
        return [
            'mo_luc' => 'datetime',
            'dong_luc' => 'datetime',
            'cho_xem_dap_an' => 'boolean',
            'xao_cau' => 'boolean',
            'xao_dap_an' => 'boolean',
        ];
    }

    public function lop(): BelongsTo
    {
        return $this->belongsTo(Lop::class, 'lop_id');
    }

    public function giangVien(): BelongsTo
    {
        return $this->belongsTo(User::class, 'giang_vien_id');
    }

    public function maTrans(): HasMany
    {
        return $this->hasMany(MaTran::class, 'bai_kiem_tra_id');
    }

    public function baiLams(): HasMany
    {
        return $this->hasMany(BaiLam::class, 'bai_kiem_tra_id');
    }

    /**
     * Kiểm tra bài kiểm tra có yêu cầu mật khẩu phòng thi hay không.
     */
    public function yeuCauMatKhau(): bool
    {
        return trim((string) $this->mat_khau_phong) !== '';
    }

    /**
     * Kiểm tra bài kiểm tra đang nằm trong khung giờ mở làm bài.
     */
    public function dangMo(): bool
    {
        $bayGio = now();

        return $bayGio->greaterThanOrEqualTo($this->mo_luc)
            && $bayGio->lessThanOrEqualTo($this->dong_luc);
    }

    /**
     * Tổng số câu hỏi cấu hình theo ma trận của bài kiểm tra.
     */
    public function tongSoCauTheoMaTran(): int
    {
        return (int) $this->maTrans->sum('so_cau');
    }
}
