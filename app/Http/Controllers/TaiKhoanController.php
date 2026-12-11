<?php

namespace App\Http\Controllers;

use App\Models\BaiKiemTra;
use App\Models\BaiLam;
use App\Models\CauHoi;
use App\Models\HocPhan;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TaiKhoanController extends Controller
{
    /**
     * Hiển thị trang hồ sơ cá nhân kèm thông tin mở rộng và thống kê theo vai trò.
     */
    public function hoSo(Request $request): View
    {
        $user = $request->user();
        $dsQuocGia = config('quoc-gia.quoc_gia', []);
        $duLieu = [
            'user' => $user,
            'tenQuocGia' => $dsQuocGia[$user->quoc_gia ?? 'VN'] ?? ($user->quoc_gia ?: '-'),
        ];

        if ($user->laQuanTri()) {
            $duLieu['thongKeHeThong'] = [
                'nguoi_dung' => User::count(),
                'hoc_phan' => HocPhan::count(),
                'cau_hoi' => CauHoi::count(),
                'bai_kiem_tra' => BaiKiemTra::count(),
                'bai_lam' => BaiLam::count(),
            ];
        } elseif ($user->laGiangVien()) {
            $dsLop = $user->lopGiangDay()
                ->with('hocPhan')
                ->withCount(['sinhViens', 'baiKiemTras'])
                ->get();
            $duLieu['dsLopGiangDay'] = $dsLop;
            $duLieu['soCauHoiDaTao'] = CauHoi::where('giang_vien_id', $user->id)->count();
        } else {
            $dsLop = $user->lopHocThamGia()
                ->with(['hocPhan', 'giangVien'])
                ->withCount('baiKiemTras')
                ->get();
            $dsBaiLam = BaiLam::where('sinh_vien_id', $user->id)->get();

            $duLieu['dsLopThamGia'] = $dsLop;
            $duLieu['tongLuotThi'] = $dsBaiLam->count();
            $duLieu['diemCaoNhat'] = $dsBaiLam->whereNotNull('diem')->max('diem');
        }

        return view('tai-khoan.ho-so', $duLieu);
    }

    /**
     * Hiển thị trang Cài đặt chia theo từng mục chọn riêng (không đổ hết ra cùng lúc).
     */
    public function caiDat(Request $request): View
    {
        $mucRaw = $request->query('muc');
        $mucHopLe = ['ho-so', 'mat-khau', 'thong-bao'];
        $muc = is_string($mucRaw) && in_array($mucRaw, $mucHopLe, true) ? $mucRaw : 'ho-so';

        return view('tai-khoan.cai-dat', [
            'user' => $request->user(),
            'muc' => $muc,
            'dsQuocGia' => config('quoc-gia.quoc_gia', []),
            'dsMuiGio' => config('quoc-gia.mui_gio', []),
        ]);
    }

    /**
     * Cập nhật đầy đủ hồ sơ cá nhân: họ, tên đệm và tên, email khôi phục, địa phương, quốc gia, mô tả và ảnh đại diện.
     */
    public function capNhatThongTin(Request $request): RedirectResponse
    {
        $dsMaQuocGia = array_keys(config('quoc-gia.quoc_gia', []));
        $dsMaMuiGio = array_keys(config('quoc-gia.mui_gio', []));

        $duLieu = $request->validate([
            'ho' => ['required', 'string', 'min:1', 'max:60'],
            'ten_dem_va_ten' => ['required', 'string', 'min:1', 'max:100'],
            'email_khoi_phuc' => ['nullable', 'email', 'max:191'],
            'tinh_thanh' => ['nullable', 'string', 'max:120'],
            'quoc_gia' => ['nullable', 'string', Rule::in($dsMaQuocGia)],
            'mui_gio' => ['nullable', 'string', Rule::in($dsMaMuiGio)],
            'mo_ta' => ['nullable', 'string', 'max:1000'],
            'anh_dai_dien' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'xoa_anh_dai_dien' => ['nullable', 'boolean'],
        ], [
            'ho.required' => 'Vui lòng nhập Họ.',
            'ten_dem_va_ten.required' => 'Vui lòng nhập Tên đệm và tên.',
            'email_khoi_phuc.email' => 'Địa chỉ thư điện tử không đúng định dạng.',
            'anh_dai_dien.image' => 'Tệp tải lên phải là hình ảnh.',
            'anh_dai_dien.mimes' => 'Chỉ hỗ trợ ảnh định dạng JPG, JPEG, PNG hoặc WEBP.',
            'anh_dai_dien.max' => 'Kích thước ảnh tối đa 2MB.',
        ]);

        $user = $request->user();
        $ho = trim($duLieu['ho']);
        $tenDemVaTen = trim($duLieu['ten_dem_va_ten']);

        $user->ho = $ho;
        $user->ten_dem_va_ten = $tenDemVaTen;
        $user->ho_ten = trim($ho . ' ' . $tenDemVaTen);

        $emailMoi = filled($duLieu['email_khoi_phuc'] ?? null)
            ? mb_strtolower(trim((string) $duLieu['email_khoi_phuc']))
            : null;
        $emailKhoiPhucCu = $user->email_khoi_phuc;
        $coTheDongBoEmailChinh = $user->email === null
            || ($emailKhoiPhucCu !== null && $user->email === $emailKhoiPhucCu);

        if ($emailMoi !== null && $coTheDongBoEmailChinh) {
            $biTrung = User::where('email', $emailMoi)->where('id', '!=', $user->id)->exists();
            if ($biTrung) {
                return redirect()
                    ->route('tai-khoan.cai-dat', ['muc' => 'ho-so'])
                    ->withInput()
                    ->withErrors(['email_khoi_phuc' => 'Địa chỉ thư điện tử này đã được sử dụng cho tài khoản khác.']);
            }
            $user->email = $emailMoi;
        } elseif ($emailMoi === null && $coTheDongBoEmailChinh) {
            $user->email = null;
        }

        $user->email_khoi_phuc = $emailMoi;
        $user->tinh_thanh = filled($duLieu['tinh_thanh'] ?? null) ? trim((string) $duLieu['tinh_thanh']) : null;
        $user->quoc_gia = $duLieu['quoc_gia'] ?? 'VN';
        $user->mui_gio = $duLieu['mui_gio'] ?? 'Asia/Ho_Chi_Minh';
        $user->mo_ta = filled($duLieu['mo_ta'] ?? null) ? trim((string) $duLieu['mo_ta']) : null;

        if ($request->boolean('xoa_anh_dai_dien')) {
            $this->xoaTepAnhCu($user->anh_dai_dien);
            $user->anh_dai_dien = null;
        }

        if ($request->hasFile('anh_dai_dien')) {
            $tepAnh = $request->file('anh_dai_dien');
            $duoi = strtolower((string) $tepAnh->extension());
            $tenTepMoi = (string) Str::uuid() . '.' . $duoi;
            $thuMucDich = public_path('uploads/avatars');

            File::ensureDirectoryExists($thuMucDich);
            $tepAnh->move($thuMucDich, $tenTepMoi);

            $this->xoaTepAnhCu($user->anh_dai_dien);
            $user->anh_dai_dien = 'uploads/avatars/' . $tenTepMoi;
        }

        $user->save();

        return redirect()
            ->route('tai-khoan.cai-dat', ['muc' => 'ho-so'])
            ->with('thong_bao_thong_tin', 'Đã lưu thay đổi hồ sơ cá nhân thành công.');
    }

    /**
     * Đổi mật khẩu tài khoản sau khi xác nhận đúng mật khẩu hiện tại.
     */
    public function doiMatKhau(Request $request): RedirectResponse
    {
        $duLieu = $request->validate([
            'mat_khau_hien_tai' => ['required', 'string', 'max:255'],
            'mat_khau_moi' => ['required', 'string', 'min:8', 'max:255', 'confirmed'],
        ], [
            'mat_khau_hien_tai.required' => 'Vui lòng nhập mật khẩu hiện tại.',
            'mat_khau_moi.required' => 'Vui lòng nhập mật khẩu mới.',
            'mat_khau_moi.min' => 'Mật khẩu mới phải có ít nhất 8 ký tự.',
            'mat_khau_moi.confirmed' => 'Xác nhận mật khẩu mới chưa khớp.',
        ]);

        $user = $request->user();

        if (! Hash::check($duLieu['mat_khau_hien_tai'], $user->mat_khau)) {
            return redirect()
                ->route('tai-khoan.cai-dat', ['muc' => 'mat-khau'])
                ->withErrors(['mat_khau_hien_tai' => 'Mật khẩu hiện tại không chính xác.']);
        }

        $user->mat_khau = $duLieu['mat_khau_moi'];
        $user->save();
        $request->session()->regenerate();

        return redirect()
            ->route('tai-khoan.cai-dat', ['muc' => 'mat-khau'])
            ->with('thong_bao_mat_khau', 'Đã đổi mật khẩu thành công.');
    }

    /**
     * Cập nhật tuỳ chọn thông báo email và nhắc giờ phòng thi.
     */
    public function capNhatTuyChon(Request $request): RedirectResponse
    {
        $user = $request->user();
        $user->nhan_thong_bao_email = $request->boolean('nhan_thong_bao_email');
        $user->canh_bao_het_gio = $request->boolean('canh_bao_het_gio');
        $user->save();

        return redirect()
            ->route('tai-khoan.cai-dat', ['muc' => 'thong-bao'])
            ->with('thong_bao_tuy_chon', 'Đã lưu tuỳ chọn thông báo thành công.');
    }

    /**
     * Mục theo vai trò Sinh viên: Lịch sử làm bài tổng hợp trên tất cả học phần.
     */
    public function lichSuLamBai(Request $request): View
    {
        $user = $request->user();

        $dsBaiLam = BaiLam::with(['baiKiemTra.lop.hocPhan'])
            ->where('sinh_vien_id', $user->id)
            ->orderByDesc('bat_dau')
            ->orderByDesc('lan_thu')
            ->get();

        $dsDaCham = $dsBaiLam->whereNotNull('diem');

        return view('tai-khoan.lich-su-lam-bai', [
            'user' => $user,
            'dsBaiLam' => $dsBaiLam,
            'soBaiDaCham' => $dsDaCham->count(),
            'diemCaoNhat' => $dsDaCham->max('diem'),
        ]);
    }

    /**
     * Mục theo vai trò Giảng viên: Danh sách bài kiểm tra và thống kê lượt làm.
     */
    public function quanLyBaiKiemTra(Request $request): View
    {
        $user = $request->user();

        $query = BaiKiemTra::with(['lop.hocPhan', 'maTrans'])
            ->withCount('baiLams')
            ->orderByDesc('mo_luc');

        if (! $user->laQuanTri()) {
            $query->where('giang_vien_id', $user->id);
        }

        return view('tai-khoan.quan-ly-bai-kiem-tra', [
            'user' => $user,
            'dsBaiKiemTra' => $query->get(),
        ]);
    }

    /**
     * Mục theo vai trò Quản trị viên: Tổng quan hệ thống và danh sách tài khoản.
     */
    public function quanTri(Request $request): View
    {
        $dsNguoiDung = User::orderBy('vai_tro')
            ->orderBy('ho_ten')
            ->get();

        return view('tai-khoan.quan-tri', [
            'user' => $request->user(),
            'thongKe' => [
                'nguoi_dung' => $dsNguoiDung->count(),
                'hoc_phan' => HocPhan::count(),
                'cau_hoi' => CauHoi::count(),
                'bai_kiem_tra' => BaiKiemTra::count(),
                'bai_lam' => BaiLam::count(),
            ],
            'dsNguoiDung' => $dsNguoiDung,
        ]);
    }

    /**
     * Xoá tệp ảnh đại diện cũ an toàn trong thư mục public/uploads/avatars.
     */
    private function xoaTepAnhCu(?string $duongDanTuongDoi): void
    {
        if (blank($duongDanTuongDoi)) {
            return;
        }

        $tenTep = basename($duongDanTuongDoi);
        $duongDanThuc = public_path('uploads/avatars/' . $tenTep);
        if (File::exists($duongDanThuc)) {
            File::delete($duongDanThuc);
        }
    }
}
