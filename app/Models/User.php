<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'nguoi_dung';

    protected $fillable = [
        'ma_so',
        'ho_ten',
        'email',
        'mat_khau',
        'vai_tro',
        'hoat_dong',
    ];

    protected $hidden = [
        'mat_khau',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'hoat_dong' => 'boolean',
            'mat_khau' => 'hashed',
        ];
    }

    public function getAuthPassword(): string
    {
        return $this->mat_khau;
    }

    public function laQuanTri(): bool
    {
        return $this->vai_tro === 'quan_tri';
    }

    public function laGiangVien(): bool
    {
        return $this->vai_tro === 'giang_vien';
    }

    public function laSinhVien(): bool
    {
        return $this->vai_tro === 'sinh_vien';
    }

    public function tenVaiTro(): string
    {
        return match ($this->vai_tro) {
            'quan_tri' => 'Quản trị viên',
            'giang_vien' => 'Giảng viên',
            default => 'Sinh viên',
        };
    }

    public function lopHocThamGia(): BelongsToMany
    {
        return $this->belongsToMany(Lop::class, 'lop_sinh_vien', 'sinh_vien_id', 'lop_id')
            ->withPivot('ngay_tham_gia');
    }

    public function lopGiangDay(): HasMany
    {
        return $this->hasMany(Lop::class, 'giang_vien_id');
    }

    public function danhSachBaiLam(): HasMany
    {
        return $this->hasMany(BaiLam::class, 'sinh_vien_id');
    }
}
