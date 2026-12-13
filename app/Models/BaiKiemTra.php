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
     * Kiểm tra bài kiểm tra còn chưa đến thời điểm mở phòng thi.
     */
    public function chuaMo(): bool
    {
        return $this->mo_luc !== null && now()->lessThan($this->mo_luc);
    }

    /**
     * Kiểm tra bài kiểm tra đã quá thời điểm đóng phòng thi.
     */
    public function daDong(): bool
    {
        return $this->dong_luc !== null && now()->greaterThan($this->dong_luc);
    }

    /**
     * Kiểm tra bài kiểm tra đang nằm trong khung giờ mở làm bài.
     */
    public function dangMo(): bool
    {
        if ($this->mo_luc === null || $this->dong_luc === null) {
            return false;
        }

        $bayGio = now();

        return $bayGio->greaterThanOrEqualTo($this->mo_luc)
            && $bayGio->lessThanOrEqualTo($this->dong_luc);
    }

    /**
     * Thông báo giải thích rõ lý do không được vào thi khi ngoài khung giờ quy định.
     */
    public function thongDiepNgoaiGio(): string
    {
        if ($this->chuaMo()) {
            return 'Chưa đến thời gian thi. Bài kiểm tra "' . $this->tieu_de . '" chỉ mở từ '
                . $this->mo_luc->format('d/m/Y H:i') . ' đến ' . $this->dong_luc->format('d/m/Y H:i') . '.';
        }

        return 'Đã hết thời gian thi. Bài kiểm tra "' . $this->tieu_de . '" đã đóng lúc '
            . ($this->dong_luc ? $this->dong_luc->format('d/m/Y H:i') : '-') . '.';
    }

    /**
     * Tổng số câu hỏi cấu hình theo ma trận của bài kiểm tra.
     */
    public function tongSoCauTheoMaTran(): int
    {
        return (int) $this->maTrans->sum('so_cau');
    }
}
