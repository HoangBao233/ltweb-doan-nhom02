<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TaiLieu extends Model
{
    protected $table = 'tai_lieu';

    protected $fillable = [
        'chuong_id',
        'giang_vien_id',
        'tieu_de',
        'loai',
        'mo_ta',
        'duong_dan_tep',
        'ten_tep_goc',
        'dung_luong',
        'lien_ket',
        'noi_dung',
    ];

    protected function casts(): array
    {
        return [
            'dung_luong' => 'integer',
        ];
    }

    public function chuong(): BelongsTo
    {
        return $this->belongsTo(Chuong::class, 'chuong_id');
    }

    public function giangVien(): BelongsTo
    {
        return $this->belongsTo(User::class, 'giang_vien_id');
    }

    /**
     * Nhãn hiển thị tiếng Việt cho loại tài liệu.
     */
    public function tenLoai(): string
    {
        return match ($this->loai) {
            'lien_ket' => 'Liên kết ngoài',
            'bai_giang' => 'Ghi chú bài giảng',
            default => 'Tệp đính kèm',
        };
    }

    /**
     * Định dạng dung lượng tệp dễ đọc (KB / MB).
     */
    public function dungLuongHienThi(): string
    {
        if (! $this->dung_luong || $this->dung_luong <= 0) {
            return '';
        }

        if ($this->dung_luong >= 1048576) {
            return number_format($this->dung_luong / 1048576, 2) . ' MB';
        }

        return max(1, (int) round($this->dung_luong / 1024)) . ' KB';
    }
}
