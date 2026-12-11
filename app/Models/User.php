<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'nguoi_dung';

    protected $fillable = [
        'ma_so',
        'ten_tai_khoan',
        'ho_ten',
        'ho',
        'ten_dem_va_ten',
        'email',
        'email_khoi_phuc',
        'so_dien_thoai',
        'tinh_thanh',
        'quoc_gia',
        'mui_gio',
        'don_vi',
        'lien_ket_ca_nhan',
        'mo_ta',
        'anh_dai_dien',
        'nhan_thong_bao_email',
        'canh_bao_het_gio',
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
            'nhan_thong_bao_email' => 'boolean',
            'canh_bao_het_gio' => 'boolean',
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

    /**
     * Lấy phần Họ mặc định (tách từ họ tên nếu chưa nhập riêng).
     */
    public function hoMacDinh(): string
    {
        if (filled($this->ho)) {
            return (string) $this->ho;
        }

        $cacTu = preg_split('/\s+/u', trim((string) $this->ho_ten), 2);

        return $cacTu[0] ?? '';
    }

    /**
     * Lấy phần Tên đệm và tên mặc định (tách từ họ tên nếu chưa nhập riêng).
     */
    public function tenDemVaTenMacDinh(): string
    {
        if (filled($this->ten_dem_va_ten)) {
            return (string) $this->ten_dem_va_ten;
        }

        $cacTu = preg_split('/\s+/u', trim((string) $this->ho_ten), 2);

        return $cacTu[1] ?? '';
    }

    protected static function booted(): void
    {
        static::creating(function (User $user): void {
            if (filled($user->ten_tai_khoan)) {
                $user->ten_tai_khoan = mb_strtolower(trim((string) $user->ten_tai_khoan));

                return;
            }

            if (filled($user->email)) {
                $goc = explode('@', mb_strtolower(trim((string) $user->email)))[0];
            } elseif (filled($user->ma_so)) {
                $goc = mb_strtolower(trim((string) $user->ma_so));
            } else {
                $goc = 'user_' . Str::lower(Str::random(6));
            }

            $goc = (string) preg_replace('/[^a-z0-9._-]/', '', $goc);
            if ($goc === '') {
                $goc = 'user_' . Str::lower(Str::random(6));
            }

            $ungVien = substr($goc, 0, 50);
            $dem = 1;
            while (static::where('ten_tai_khoan', $ungVien)->exists()) {
                $ungVien = substr($goc, 0, 45) . '_' . $dem;
                $dem++;
            }

            $user->ten_tai_khoan = $ungVien;
        });
    }

    /**
     * Trả về URL ảnh đại diện công khai nếu người dùng đã tải lên.
     */
    public function urlAnhDaiDien(): ?string
    {
        if (blank($this->anh_dai_dien)) {
            return null;
        }

        return asset($this->anh_dai_dien);
    }
}
