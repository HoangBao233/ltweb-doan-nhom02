<?php

namespace App\Http\Controllers;

use App\Models\BaiKiemTra;
use App\Models\BaiLam;
use App\Models\CauHoi;
use App\Models\Chuong;
use App\Models\HocPhan;
use App\Models\Lop;
use App\Models\User;
use App\Support\CauHinhMailSmtp;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class QuanTriController extends Controller
{
    /**
     * Trang Quản trị hệ thống chia 3 phân hệ rõ ràng: Tài khoản, Học phần & Chương, Lớp học & Sinh viên.
     */
    public function index(Request $request): View
    {
        $muc = $request->query('muc', 'tai-khoan');
        if (! in_array($muc, ['tai-khoan', 'hoc-phan', 'lop-hoc'], true)) {
            $muc = 'tai-khoan';
        }

        $vaiTroLoc = is_string($request->query('vai_tro')) ? trim($request->query('vai_tro')) : '';
        $tuKhoa = is_string($request->query('q')) ? trim($request->query('q')) : '';

        $queryNguoiDung = User::query()
            ->orderBy('vai_tro')
            ->orderBy('ho_ten');

        if (in_array($vaiTroLoc, ['quan_tri', 'giang_vien', 'sinh_vien'], true)) {
            $queryNguoiDung->where('vai_tro', $vaiTroLoc);
        }

        if ($tuKhoa !== '') {
            $like = '%' . addcslashes($tuKhoa, '%_\\') . '%';
            $queryNguoiDung->where(function ($q) use ($like): void {
                $q->where('ho_ten', 'like', $like)
                    ->orWhere('ten_tai_khoan', 'like', $like)
                    ->orWhere('email', 'like', $like)
                    ->orWhere('email_khoi_phuc', 'like', $like)
                    ->orWhere('ma_so', 'like', $like);
            });
        }

        $dsNguoiDung = $queryNguoiDung->get();
        $dsGiangVien = User::whereIn('vai_tro', ['giang_vien', 'quan_tri'])
            ->where('hoat_dong', true)
            ->orderBy('ho_ten')
            ->get();
        $dsSinhVien = User::where('vai_tro', 'sinh_vien')
            ->orderBy('ho_ten')
            ->get();

        $dsHocPhan = HocPhan::with([
            'giangVien',
            'lops' => fn ($q) => $q->orderBy('id'),
            'chuongs' => fn ($q) => $q->withCount('cauHois')->orderBy('thu_tu'),
        ])
            ->withCount(['chuongs', 'lops'])
            ->orderBy('thu_tu')
            ->get();

        $dsHocPhanChuaCoLop = $dsHocPhan
            ->filter(fn (HocPhan $hp): bool => (int) $hp->lops_count === 0)
            ->values();

        $dsLop = Lop::with(['hocPhan', 'giangVien'])
            ->withCount(['sinhViens', 'baiKiemTras'])
            ->orderBy('ma_lop')
            ->get();

        $taiKhoanSua = $request->filled('sua_tk')
            ? User::find($request->integer('sua_tk'))
            : null;
        $hocPhanSua = $request->filled('sua_hp')
            ? HocPhan::find($request->integer('sua_hp'))
            : null;
        $chuongSua = $request->filled('sua_chuong')
            ? Chuong::with('hocPhan')->find($request->integer('sua_chuong'))
            : null;
        $lopSua = $request->filled('sua_lop')
            ? Lop::find($request->integer('sua_lop'))
            : null;

        $lopDangXemId = $request->filled('lop_id')
            ? $request->integer('lop_id')
            : $dsLop->first()?->id;
        $lopDangXem = $lopDangXemId
            ? Lop::with(['hocPhan', 'giangVien', 'sinhViens' => fn ($q) => $q->orderBy('ho_ten')])->find($lopDangXemId)
            : null;

        $svChuaVaoLop = $lopDangXem
            ? $dsSinhVien->reject(fn (User $sv): bool => $lopDangXem->sinhViens->contains('id', $sv->id))->values()
            : collect();

        return view('tai-khoan.quan-tri', [
            'user' => $request->user(),
            'muc' => $muc,
            'thongKe' => [
                'nguoi_dung' => User::count(),
                'hoc_phan' => $dsHocPhan->count(),
                'chuong' => Chuong::count(),
                'lop' => $dsLop->count(),
                'cau_hoi' => CauHoi::count(),
                'bai_kiem_tra' => BaiKiemTra::count(),
                'bai_lam' => BaiLam::count(),
            ],
            'boLoc' => [
                'vai_tro' => $vaiTroLoc,
                'q' => $tuKhoa,
            ],
            'dsNguoiDung' => $dsNguoiDung,
            'dsGiangVien' => $dsGiangVien,
            'dsHocPhan' => $dsHocPhan,
            'dsHocPhanChuaCoLop' => $dsHocPhanChuaCoLop,
            'dsLop' => $dsLop,
            'taiKhoanSua' => $taiKhoanSua,
            'hocPhanSua' => $hocPhanSua,
            'chuongSua' => $chuongSua,
            'lopSua' => $lopSua,
            'lopDangXem' => $lopDangXem,
            'svChuaVaoLop' => $svChuaVaoLop,
            'cauHinhMail' => CauHinhMailSmtp::doc(),
        ]);
    }

    // =========================================================================
    // 1. QUẢN LÝ TÀI KHOẢN (nguoi_dung)
    // =========================================================================

    public function storeTaiKhoan(Request $request): RedirectResponse
    {
        $duLieu = $request->validate([
            'ten_tai_khoan' => ['required', 'string', 'min:3', 'max:60', 'regex:/^[A-Za-z0-9._-]+$/', Rule::unique('nguoi_dung', 'ten_tai_khoan')],
            'ma_so' => ['nullable', 'string', 'max:20', Rule::unique('nguoi_dung', 'ma_so')],
            'ho' => ['required', 'string', 'min:1', 'max:60'],
            'ten_dem_va_ten' => ['required', 'string', 'min:1', 'max:100'],
            'email' => ['nullable', 'email', 'max:191', Rule::unique('nguoi_dung', 'email')],
            'vai_tro' => ['required', Rule::in(['sinh_vien', 'giang_vien', 'quan_tri'])],
            'mat_khau' => ['required', 'string', 'min:8', 'max:255'],
        ], [
            'ten_tai_khoan.required' => 'Vui lòng nhập Tên tài khoản.',
            'ten_tai_khoan.min' => 'Tên tài khoản phải có ít nhất 3 ký tự.',
            'ten_tai_khoan.regex' => 'Tên tài khoản chỉ gồm chữ cái không dấu, số, dấu chấm, gạch dưới hoặc gạch nối.',
            'ten_tai_khoan.unique' => 'Tên tài khoản này đã tồn tại.',
            'ma_so.unique' => 'Mã số này đã được gán cho tài khoản khác.',
            'ho.required' => 'Vui lòng nhập Họ.',
            'ten_dem_va_ten.required' => 'Vui lòng nhập Tên đệm và tên.',
            'email.email' => 'Địa chỉ thư điện tử không đúng định dạng.',
            'email.unique' => 'Email khôi phục này đã được gắn cho tài khoản khác.',
            'mat_khau.required' => 'Vui lòng nhập mật khẩu cấp phát ban đầu.',
            'mat_khau.min' => 'Mật khẩu phải có ít nhất 8 ký tự.',
        ]);

        $ho = trim($duLieu['ho']);
        $tenDemVaTen = trim($duLieu['ten_dem_va_ten']);
        $emailKhoiPhuc = filled($duLieu['email'] ?? null)
            ? mb_strtolower(trim((string) $duLieu['email']))
            : null;

        User::create([
            'ten_tai_khoan' => mb_strtolower(trim($duLieu['ten_tai_khoan'])),
            'ma_so' => filled($duLieu['ma_so'] ?? null) ? trim((string) $duLieu['ma_so']) : null,
            'ho' => $ho,
            'ten_dem_va_ten' => $tenDemVaTen,
            'ho_ten' => trim($ho . ' ' . $tenDemVaTen),
            'email' => $emailKhoiPhuc,
            'email_khoi_phuc' => $emailKhoiPhuc,
            'vai_tro' => $duLieu['vai_tro'],
            'mat_khau' => Hash::make($duLieu['mat_khau']),
            'hoat_dong' => $request->boolean('hoat_dong', true),
            'quoc_gia' => 'VN',
            'mui_gio' => 'Asia/Ho_Chi_Minh',
        ]);

        return redirect()
            ->route('tai-khoan.quan-tri', ['muc' => 'tai-khoan'])
            ->with('thong_bao', 'Đã cấp phát tài khoản "' . mb_strtolower(trim($duLieu['ten_tai_khoan'])) . '" cho ' . trim($ho . ' ' . $tenDemVaTen) . '.');
    }

    public function updateTaiKhoan(Request $request, User $nguoiDung): RedirectResponse
    {
        $duLieu = $request->validate([
            'ten_tai_khoan' => ['required', 'string', 'min:3', 'max:60', 'regex:/^[A-Za-z0-9._-]+$/', Rule::unique('nguoi_dung', 'ten_tai_khoan')->ignore($nguoiDung->id)],
            'ma_so' => ['nullable', 'string', 'max:20', Rule::unique('nguoi_dung', 'ma_so')->ignore($nguoiDung->id)],
            'ho' => ['required', 'string', 'min:1', 'max:60'],
            'ten_dem_va_ten' => ['required', 'string', 'min:1', 'max:100'],
            'email' => ['nullable', 'email', 'max:191', Rule::unique('nguoi_dung', 'email')->ignore($nguoiDung->id)],
            'vai_tro' => ['required', Rule::in(['sinh_vien', 'giang_vien', 'quan_tri'])],
            'mat_khau' => ['nullable', 'string', 'min:8', 'max:255'],
        ], [
            'ten_tai_khoan.required' => 'Vui lòng nhập Tên tài khoản.',
            'ten_tai_khoan.min' => 'Tên tài khoản phải có ít nhất 3 ký tự.',
            'ten_tai_khoan.regex' => 'Tên tài khoản chỉ gồm chữ cái không dấu, số, dấu chấm, gạch dưới hoặc gạch nối.',
            'ten_tai_khoan.unique' => 'Tên tài khoản này đã thuộc về tài khoản khác.',
            'ma_so.unique' => 'Mã số này đã thuộc về tài khoản khác.',
            'ho.required' => 'Vui lòng nhập Họ.',
            'ten_dem_va_ten.required' => 'Vui lòng nhập Tên đệm và tên.',
            'email.email' => 'Địa chỉ thư điện tử không đúng định dạng.',
            'email.unique' => 'Email khôi phục này đã thuộc về tài khoản khác.',
            'mat_khau.min' => 'Mật khẩu mới phải có ít nhất 8 ký tự.',
        ]);

        $ho = trim($duLieu['ho']);
        $tenDemVaTen = trim($duLieu['ten_dem_va_ten']);

        if ($nguoiDung->id === $request->user()->id && $duLieu['vai_tro'] !== 'quan_tri') {
            return back()->withInput()->withErrors([
                'vai_tro' => 'Bạn không thể tự hạ vai trò Quản trị viên của chính mình.',
            ]);
        }

        $emailMoi = filled($duLieu['email'] ?? null)
            ? mb_strtolower(trim((string) $duLieu['email']))
            : null;

        $tenTaiKhoanCu = $nguoiDung->ten_tai_khoan;
        $emailCu = $nguoiDung->email;

        $nguoiDung->ten_tai_khoan = mb_strtolower(trim($duLieu['ten_tai_khoan']));
        $nguoiDung->ma_so = filled($duLieu['ma_so'] ?? null) ? trim((string) $duLieu['ma_so']) : null;
        $nguoiDung->ho = $ho;
        $nguoiDung->ten_dem_va_ten = $tenDemVaTen;
        $nguoiDung->ho_ten = trim($ho . ' ' . $tenDemVaTen);
        $nguoiDung->email = $emailMoi;
        $nguoiDung->email_khoi_phuc = $emailMoi;
        $nguoiDung->vai_tro = $duLieu['vai_tro'];

        if ($nguoiDung->id !== $request->user()->id) {
            $nguoiDung->hoat_dong = $request->boolean('hoat_dong');
        }

        $daCapLaiMatKhau = filled($duLieu['mat_khau'] ?? null);
        if ($daCapLaiMatKhau) {
            $nguoiDung->mat_khau = Hash::make((string) $duLieu['mat_khau']);
            $nguoiDung->setRememberToken(Str::random(60));
        }

        $nguoiDung->save();

        if ($daCapLaiMatKhau) {
            $cacKhoa = array_values(array_unique(array_filter([
                $tenTaiKhoanCu,
                $emailCu,
                $nguoiDung->ten_tai_khoan,
                $nguoiDung->email,
            ])));
            if ($cacKhoa !== []) {
                DB::table('dang_nhap_sai')->whereIn('email', $cacKhoa)->delete();
                DB::table('password_reset_tokens')->whereIn('email', $cacKhoa)->delete();
            }
        }

        return redirect()
            ->route('tai-khoan.quan-tri', ['muc' => 'tai-khoan'])
            ->with('thong_bao', 'Đã cập nhật thông tin tài khoản "' . $nguoiDung->ho_ten . '".');
    }

    public function doiTrangThaiTaiKhoan(Request $request, User $nguoiDung): RedirectResponse
    {
        if ($nguoiDung->id === $request->user()->id) {
            return redirect()
                ->route('tai-khoan.quan-tri', ['muc' => 'tai-khoan'])
                ->withErrors(['chung' => 'Không thể tự khóa tài khoản Quản trị viên đang đăng nhập.']);
        }

        $nguoiDung->hoat_dong = ! $nguoiDung->hoat_dong;
        $nguoiDung->save();

        $trangThaiMoi = $nguoiDung->hoat_dong ? 'đã mở khóa hoạt động' : 'đã tạm khóa';

        return redirect()
            ->route('tai-khoan.quan-tri', ['muc' => 'tai-khoan'])
            ->with('thong_bao', 'Tài khoản "' . $nguoiDung->ho_ten . '" ' . $trangThaiMoi . '.');
    }

    // =========================================================================
    // 2. QUẢN LÝ HỌC PHẦN & CHƯƠNG (hoc_phan, chuong)
    // =========================================================================

    public function storeHocPhan(Request $request): RedirectResponse
    {
        $duLieu = $request->validate([
            'ma_hp' => ['required', 'string', 'max:20', Rule::unique('hoc_phan', 'ma_hp')],
            'ten' => ['required', 'string', 'min:2', 'max:150'],
            'slug' => ['nullable', 'string', 'max:160', Rule::unique('hoc_phan', 'slug')],
            'so_tin_chi' => ['required', 'integer', 'min:1', 'max:10'],
            'thu_tu' => ['nullable', 'integer', 'min:1', 'max:255'],
            'giang_vien_id' => ['nullable', 'integer', Rule::exists('nguoi_dung', 'id')],
            'mo_ta' => ['nullable', 'string', 'max:1000'],
        ], [
            'ma_hp.required' => 'Vui lòng nhập mã học phần.',
            'ma_hp.unique' => 'Mã học phần đã tồn tại.',
            'ten.required' => 'Vui lòng nhập tên học phần.',
            'slug.unique' => 'Slug học phần đã tồn tại.',
        ]);

        $slug = filled($duLieu['slug'] ?? null)
            ? Str::slug((string) $duLieu['slug'])
            : Str::slug($duLieu['ten']);

        if ($slug === '' || HocPhan::where('slug', $slug)->exists()) {
            return redirect()
                ->route('tai-khoan.quan-tri', ['muc' => 'hoc-phan'])
                ->withInput()
                ->withErrors(['slug' => 'Slug học phần không hợp lệ hoặc đã bị trùng, vui lòng chọn tên/slug khác.']);
        }

        $thuTu = isset($duLieu['thu_tu'])
            ? (int) $duLieu['thu_tu']
            : ((int) HocPhan::max('thu_tu')) + 1;

        $hp = HocPhan::create([
            'ma_hp' => strtoupper(trim($duLieu['ma_hp'])),
            'ten' => trim($duLieu['ten']),
            'slug' => $slug,
            'so_tin_chi' => (int) $duLieu['so_tin_chi'],
            'thu_tu' => max(1, min(255, $thuTu)),
            'giang_vien_id' => filled($duLieu['giang_vien_id'] ?? null) ? (int) $duLieu['giang_vien_id'] : null,
            'mo_ta' => filled($duLieu['mo_ta'] ?? null) ? trim((string) $duLieu['mo_ta']) : null,
            'hien_tren_header' => $request->boolean('hien_tren_header', true),
        ]);

        return redirect()
            ->route('tai-khoan.quan-tri', ['muc' => 'hoc-phan'])
            ->with('thong_bao', 'Đã thêm học phần "' . $hp->ma_hp . ' - ' . $hp->ten . '".');
    }

    public function updateHocPhan(Request $request, HocPhan $hocPhan): RedirectResponse
    {
        $duLieu = $request->validate([
            'ma_hp' => ['required', 'string', 'max:20', Rule::unique('hoc_phan', 'ma_hp')->ignore($hocPhan->id)],
            'ten' => ['required', 'string', 'min:2', 'max:150'],
            'slug' => ['nullable', 'string', 'max:160', Rule::unique('hoc_phan', 'slug')->ignore($hocPhan->id)],
            'so_tin_chi' => ['required', 'integer', 'min:1', 'max:10'],
            'thu_tu' => ['required', 'integer', 'min:1', 'max:255'],
            'giang_vien_id' => ['nullable', 'integer', Rule::exists('nguoi_dung', 'id')],
            'mo_ta' => ['nullable', 'string', 'max:1000'],
        ], [
            'ma_hp.required' => 'Vui lòng nhập mã học phần.',
            'ma_hp.unique' => 'Mã học phần đã tồn tại.',
            'ten.required' => 'Vui lòng nhập tên học phần.',
            'slug.unique' => 'Slug học phần đã tồn tại.',
        ]);

        $slug = filled($duLieu['slug'] ?? null)
            ? Str::slug((string) $duLieu['slug'])
            : Str::slug($duLieu['ten']);

        if ($slug === '' || HocPhan::where('slug', $slug)->where('id', '!=', $hocPhan->id)->exists()) {
            return back()->withInput()->withErrors([
                'slug' => 'Slug học phần không hợp lệ hoặc đã bị trùng.',
            ]);
        }

        $hocPhan->update([
            'ma_hp' => strtoupper(trim($duLieu['ma_hp'])),
            'ten' => trim($duLieu['ten']),
            'slug' => $slug,
            'so_tin_chi' => (int) $duLieu['so_tin_chi'],
            'thu_tu' => (int) $duLieu['thu_tu'],
            'giang_vien_id' => filled($duLieu['giang_vien_id'] ?? null) ? (int) $duLieu['giang_vien_id'] : null,
            'mo_ta' => filled($duLieu['mo_ta'] ?? null) ? trim((string) $duLieu['mo_ta']) : null,
            'hien_tren_header' => $request->boolean('hien_tren_header'),
        ]);

        return redirect()
            ->route('tai-khoan.quan-tri', ['muc' => 'hoc-phan'])
            ->with('thong_bao', 'Đã cập nhật học phần "' . $hocPhan->ma_hp . ' - ' . $hocPhan->ten . '".');
    }

    public function destroyHocPhan(HocPhan $hocPhan): RedirectResponse
    {
        try {
            $ten = $hocPhan->ma_hp . ' - ' . $hocPhan->ten;
            $hocPhan->delete();

            return redirect()
                ->route('tai-khoan.quan-tri', ['muc' => 'hoc-phan'])
                ->with('thong_bao', 'Đã xoá học phần "' . $ten . '".');
        } catch (QueryException) {
            return redirect()
                ->route('tai-khoan.quan-tri', ['muc' => 'hoc-phan'])
                ->withErrors(['chung' => 'Không thể xoá học phần "' . $hocPhan->ten . '" vì vẫn còn chương, lớp học hoặc câu hỏi phụ thuộc.']);
        }
    }

    public function storeChuong(Request $request): RedirectResponse
    {
        $hocPhanId = $request->integer('hoc_phan_id');

        $duLieu = $request->validate([
            'hoc_phan_id' => ['required', 'integer', Rule::exists('hoc_phan', 'id')],
            'thu_tu' => [
                'nullable',
                'integer',
                'min:1',
                'max:255',
                Rule::unique('chuong', 'thu_tu')->where('hoc_phan_id', $hocPhanId),
            ],
            'ten' => ['required', 'string', 'min:2', 'max:150'],
            'mo_ta' => ['nullable', 'string', 'max:500'],
        ], [
            'hoc_phan_id.required' => 'Vui lòng chọn học phần cho mục/bài.',
            'thu_tu.unique' => 'Số thứ tự này đã tồn tại trong học phần đã chọn.',
            'ten.required' => 'Vui lòng nhập tên chương / bài học.',
        ]);

        $thuTu = filled($duLieu['thu_tu'] ?? null)
            ? (int) $duLieu['thu_tu']
            : ((int) Chuong::where('hoc_phan_id', $hocPhanId)->max('thu_tu')) + 1;

        $chuong = Chuong::create([
            'hoc_phan_id' => (int) $duLieu['hoc_phan_id'],
            'thu_tu' => max(1, min(255, $thuTu)),
            'ten' => trim($duLieu['ten']),
            'mo_ta' => filled($duLieu['mo_ta'] ?? null) ? trim((string) $duLieu['mo_ta']) : null,
        ]);

        return redirect()
            ->route('tai-khoan.quan-tri', ['muc' => 'hoc-phan'])
            ->with('thong_bao', 'Đã thêm "' . $chuong->tenHienThi() . '".');
    }

    public function updateChuong(Request $request, Chuong $chuong): RedirectResponse
    {
        $hocPhanId = $request->integer('hoc_phan_id');

        $duLieu = $request->validate([
            'hoc_phan_id' => ['required', 'integer', Rule::exists('hoc_phan', 'id')],
            'thu_tu' => [
                'required',
                'integer',
                'min:1',
                'max:255',
                Rule::unique('chuong', 'thu_tu')
                    ->where('hoc_phan_id', $hocPhanId)
                    ->ignore($chuong->id),
            ],
            'ten' => ['required', 'string', 'min:2', 'max:150'],
            'mo_ta' => ['nullable', 'string', 'max:500'],
        ], [
            'thu_tu.unique' => 'Số thứ tự chương này đã tồn tại trong học phần đã chọn.',
            'ten.required' => 'Vui lòng nhập tên chương.',
        ]);

        $chuong->update([
            'hoc_phan_id' => (int) $duLieu['hoc_phan_id'],
            'thu_tu' => (int) $duLieu['thu_tu'],
            'ten' => trim($duLieu['ten']),
            'mo_ta' => filled($duLieu['mo_ta'] ?? null) ? trim((string) $duLieu['mo_ta']) : null,
        ]);

        return redirect()
            ->route('tai-khoan.quan-tri', ['muc' => 'hoc-phan'])
            ->with('thong_bao', 'Đã cập nhật "' . $chuong->tenHienThi() . '".');
    }

    public function destroyChuong(Chuong $chuong): RedirectResponse
    {
        try {
            $ten = $chuong->tenHienThi();
            $chuong->delete();

            return redirect()
                ->route('tai-khoan.quan-tri', ['muc' => 'hoc-phan'])
                ->with('thong_bao', 'Đã xoá "' . $ten . '".');
        } catch (QueryException) {
            return redirect()
                ->route('tai-khoan.quan-tri', ['muc' => 'hoc-phan'])
                ->withErrors(['chung' => 'Không thể xoá "' . $chuong->tenHienThi() . '" vì đang có câu hỏi hoặc ma trận đề thi tham chiếu.']);
        }
    }

    // =========================================================================
    // 3. QUẢN LÝ LỚP HỌC & GÁN SINH VIÊN (lop, lop_sinh_vien)
    // =========================================================================

    /**
     * Mở nhanh lớp học phần mặc định cho học phần chưa có lớp rồi chuyển thẳng tới khung Thêm SV.
     */
    public function moLopChoHocPhan(Request $request, HocPhan $hocPhan): RedirectResponse
    {
        $lopCoSan = $hocPhan->lops()->orderBy('id')->first();
        if ($lopCoSan !== null) {
            return redirect()
                ->to(route('tai-khoan.quan-tri', ['muc' => 'lop-hoc', 'lop_id' => $lopCoSan->id]) . '#khung-them-sv');
        }

        $lop = $this->taoLopMacDinhChoHocPhan($hocPhan, $request->user());

        return redirect()
            ->to(route('tai-khoan.quan-tri', ['muc' => 'lop-hoc', 'lop_id' => $lop->id]) . '#khung-them-sv')
            ->with('thong_bao', 'Đã mở lớp "' . $lop->ma_lop . '" cho học phần "' . $hocPhan->ten . '". Bạn có thể thêm sinh viên ngay bên dưới.');
    }

    /**
     * Khởi tạo đồng loạt lớp mặc định cho tất cả học phần hiện chưa có lớp nào.
     */
    public function khoiTaoLopChoTatCaHocPhan(Request $request): RedirectResponse
    {
        $user = $request->user();
        $dsThieu = HocPhan::doesntHave('lops')->orderBy('thu_tu')->get();

        if ($dsThieu->isEmpty()) {
            return redirect()
                ->route('tai-khoan.quan-tri', ['muc' => 'lop-hoc'])
                ->with('thong_bao', 'Tất cả học phần trong danh mục đều đã có lớp học phần.');
        }

        $lopDau = null;
        DB::transaction(function () use ($dsThieu, $user, &$lopDau): void {
            foreach ($dsThieu as $hp) {
                $lopMoi = $this->taoLopMacDinhChoHocPhan($hp, $user);
                if ($lopDau === null) {
                    $lopDau = $lopMoi;
                }
            }
        });

        return redirect()
            ->route('tai-khoan.quan-tri', [
                'muc' => 'lop-hoc',
                'lop_id' => $lopDau?->id,
            ])
            ->with('thong_bao', 'Đã khởi tạo lớp học phần cho ' . $dsThieu->count() . ' học phần còn thiếu. Bây giờ bạn có thể thêm sinh viên vào bất kỳ học phần nào.');
    }

    private function taoLopMacDinhChoHocPhan(HocPhan $hocPhan, User $nguoiQuanTri): Lop
    {
        $giangVienId = $hocPhan->giang_vien_id;
        if (! $giangVienId) {
            $giangVienId = User::whereIn('vai_tro', ['giang_vien', 'quan_tri'])
                ->where('hoat_dong', true)
                ->orderByRaw("CASE WHEN vai_tro = 'giang_vien' THEN 0 ELSE 1 END")
                ->orderBy('id')
                ->value('id') ?: $nguoiQuanTri->id;
        }

        $maHpSach = preg_replace('/[^A-Z0-9]/', '', strtoupper($hocPhan->ma_hp)) ?: ('HP' . $hocPhan->id);
        $chiSo = 1;
        do {
            $maLop = substr('261' . $maHpSach, 0, 26) . str_pad((string) $chiSo, 2, '0', STR_PAD_LEFT);
            $chiSo++;
        } while (Lop::where('ma_lop', $maLop)->exists());

        return Lop::create([
            'hoc_phan_id' => $hocPhan->id,
            'giang_vien_id' => (int) $giangVienId,
            'ma_lop' => $maLop,
            'ten_lop' => $hocPhan->ten . ' - Nhóm 01',
            'hoc_ky' => 'HK1',
            'nam_hoc' => '2026-2027',
        ]);
    }

    public function storeLop(Request $request): RedirectResponse
    {
        $duLieu = $request->validate([
            'hoc_phan_id' => ['required', 'integer', Rule::exists('hoc_phan', 'id')],
            'giang_vien_id' => [
                'required',
                'integer',
                Rule::exists('nguoi_dung', 'id')->whereIn('vai_tro', ['giang_vien', 'quan_tri']),
            ],
            'ma_lop' => ['required', 'string', 'max:30', Rule::unique('lop', 'ma_lop')],
            'ten_lop' => ['required', 'string', 'min:2', 'max:150'],
            'hoc_ky' => ['required', 'string', 'max:30'],
            'nam_hoc' => ['required', 'string', 'max:20'],
        ], [
            'hoc_phan_id.required' => 'Vui lòng chọn học phần.',
            'giang_vien_id.required' => 'Vui lòng phân công giảng viên.',
            'ma_lop.required' => 'Vui lòng nhập mã lớp.',
            'ma_lop.unique' => 'Mã lớp này đã tồn tại.',
            'ten_lop.required' => 'Vui lòng nhập tên lớp.',
        ]);

        $lop = Lop::create([
            'hoc_phan_id' => (int) $duLieu['hoc_phan_id'],
            'giang_vien_id' => (int) $duLieu['giang_vien_id'],
            'ma_lop' => strtoupper(trim($duLieu['ma_lop'])),
            'ten_lop' => trim($duLieu['ten_lop']),
            'hoc_ky' => trim($duLieu['hoc_ky']),
            'nam_hoc' => trim($duLieu['nam_hoc']),
        ]);

        return redirect()
            ->route('tai-khoan.quan-tri', ['muc' => 'lop-hoc', 'lop_id' => $lop->id])
            ->with('thong_bao', 'Đã tạo lớp học phần "' . $lop->ma_lop . ' - ' . $lop->ten_lop . '".');
    }

    public function updateLop(Request $request, Lop $lop): RedirectResponse
    {
        $duLieu = $request->validate([
            'hoc_phan_id' => ['required', 'integer', Rule::exists('hoc_phan', 'id')],
            'giang_vien_id' => [
                'required',
                'integer',
                Rule::exists('nguoi_dung', 'id')->whereIn('vai_tro', ['giang_vien', 'quan_tri']),
            ],
            'ma_lop' => ['required', 'string', 'max:30', Rule::unique('lop', 'ma_lop')->ignore($lop->id)],
            'ten_lop' => ['required', 'string', 'min:2', 'max:150'],
            'hoc_ky' => ['required', 'string', 'max:30'],
            'nam_hoc' => ['required', 'string', 'max:20'],
        ], [
            'ma_lop.unique' => 'Mã lớp này đã thuộc về lớp khác.',
            'ten_lop.required' => 'Vui lòng nhập tên lớp.',
        ]);

        $lop->update([
            'hoc_phan_id' => (int) $duLieu['hoc_phan_id'],
            'giang_vien_id' => (int) $duLieu['giang_vien_id'],
            'ma_lop' => strtoupper(trim($duLieu['ma_lop'])),
            'ten_lop' => trim($duLieu['ten_lop']),
            'hoc_ky' => trim($duLieu['hoc_ky']),
            'nam_hoc' => trim($duLieu['nam_hoc']),
        ]);

        return redirect()
            ->route('tai-khoan.quan-tri', ['muc' => 'lop-hoc', 'lop_id' => $lop->id])
            ->with('thong_bao', 'Đã cập nhật lớp "' . $lop->ma_lop . ' - ' . $lop->ten_lop . '".');
    }

    public function destroyLop(Lop $lop): RedirectResponse
    {
        if ($lop->baiKiemTras()->exists()) {
            return redirect()
                ->route('tai-khoan.quan-tri', ['muc' => 'lop-hoc'])
                ->withErrors(['chung' => 'Không thể xoá lớp "' . $lop->ma_lop . '" vì đã có bài kiểm tra gắn với lớp này.']);
        }

        try {
            $ten = $lop->ma_lop . ' - ' . $lop->ten_lop;
            $lop->delete();

            return redirect()
                ->route('tai-khoan.quan-tri', ['muc' => 'lop-hoc'])
                ->with('thong_bao', 'Đã xoá lớp "' . $ten . '".');
        } catch (QueryException) {
            return redirect()
                ->route('tai-khoan.quan-tri', ['muc' => 'lop-hoc'])
                ->withErrors(['chung' => 'Không thể xoá lớp "' . $lop->ma_lop . '" vì còn dữ liệu liên kết.']);
        }
    }

    public function ganSinhVienVaoLop(Request $request, Lop $lop): RedirectResponse
    {
        $duLieu = $request->validate([
            'sinh_vien_ids' => ['nullable', 'array'],
            'sinh_vien_ids.*' => [
                'integer',
                Rule::exists('nguoi_dung', 'id')->where('vai_tro', 'sinh_vien'),
            ],
            'danh_sach_ma_so' => ['nullable', 'string', 'max:10000'],
        ]);

        $idsTuCheckbox = collect($duLieu['sinh_vien_ids'] ?? [])
            ->map(fn ($id): int => (int) $id);

        $dsMaNhap = collect(preg_split('/[\s,;]+/', trim((string) ($duLieu['danh_sach_ma_so'] ?? ''))) ?: [])
            ->map(fn (string $ma): string => trim($ma))
            ->filter(fn (string $ma): bool => $ma !== '')
            ->unique(fn (string $ma): string => mb_strtolower($ma, 'UTF-8'))
            ->values();

        $idsTuMaSo = collect();
        $maKhongTimThay = [];

        if ($dsMaNhap->isNotEmpty()) {
            $dsSinhVien = User::where('vai_tro', 'sinh_vien')->get(['id', 'ma_so', 'ten_tai_khoan']);
            $mapMa = [];
            foreach ($dsSinhVien as $sv) {
                if ($sv->ma_so !== null && trim($sv->ma_so) !== '') {
                    $mapMa[mb_strtolower(trim($sv->ma_so), 'UTF-8')] = (int) $sv->id;
                }
                if ($sv->ten_tai_khoan !== null && trim($sv->ten_tai_khoan) !== '') {
                    $mapMa[mb_strtolower(trim($sv->ten_tai_khoan), 'UTF-8')] = (int) $sv->id;
                }
            }

            foreach ($dsMaNhap as $ma) {
                $khoa = mb_strtolower($ma, 'UTF-8');
                if (isset($mapMa[$khoa])) {
                    $idsTuMaSo->push($mapMa[$khoa]);
                } else {
                    $maKhongTimThay[] = $ma;
                }
            }
        }

        $idsThem = $idsTuCheckbox->merge($idsTuMaSo)->unique()->values()->all();

        if ($idsThem === []) {
            if ($maKhongTimThay !== []) {
                return back()
                    ->withInput()
                    ->withErrors(['danh_sach_ma_so' => 'Không tìm thấy sinh viên nào khớp với mã số / tài khoản: ' . implode(', ', $maKhongTimThay) . '.']);
            }

            return back()
                ->withInput()
                ->withErrors(['sinh_vien_ids' => 'Vui lòng chọn ít nhất một sinh viên hoặc nhập danh sách mã số để thêm vào lớp.']);
        }

        $lop->sinhViens()->syncWithoutDetaching($idsThem);

        $thongBao = 'Đã thêm ' . count($idsThem) . ' sinh viên vào lớp ' . $lop->ma_lop . '.';
        if ($maKhongTimThay !== []) {
            $thongBao .= ' Không tìm thấy mã: ' . implode(', ', $maKhongTimThay) . '.';
        }

        return redirect()
            ->route('tai-khoan.quan-tri', ['muc' => 'lop-hoc', 'lop_id' => $lop->id])
            ->with('thong_bao', $thongBao);
    }

    public function goSinhVienKhoiLop(Lop $lop, User $sinhVien): RedirectResponse
    {
        $lop->sinhViens()->detach($sinhVien->id);

        return redirect()
            ->route('tai-khoan.quan-tri', ['muc' => 'lop-hoc', 'lop_id' => $lop->id])
            ->with('thong_bao', 'Đã gỡ sinh viên "' . $sinhVien->ho_ten . '" khỏi lớp ' . $lop->ma_lop . '.');
    }

    /**
     * Xuất tệp CSV mẫu phục vụ nhập hàng loạt tài khoản.
     */
    public function mauTaiKhoanCsv(): StreamedResponse
    {
        return response()->streamDownload(function (): void {
            $out = fopen('php://output', 'w');
            if ($out === false) {
                return;
            }

            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, [
                'ten_tai_khoan',
                'ma_so',
                'ho',
                'ten_dem_va_ten',
                'email',
                'vai_tro',
                'mat_khau',
                'don_vi',
                'hoat_dong',
            ]);

            fputcsv($out, [
                '3120124901',
                '3120124901',
                'Nguyễn',
                'Văn Minh',
                '3120124901@ued.vn',
                'sinh_vien',
                'matkhau123',
                'Lớp 24SPT, Khoa Toán – Tin',
                '1',
            ]);

            fputcsv($out, [
                'gv_hoangnam',
                'GV019',
                'Trần Hoàng',
                'Nam',
                'nam.gv@ued.vn',
                'giang_vien',
                'matkhau123',
                'Khoa Toán – Tin, ĐH Sư phạm – ĐH Đà Nẵng',
                '1',
            ]);

            fclose($out);
        }, 'mau-nhap-tai-khoan.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Nhập hàng loạt tài khoản từ tệp CSV (hỗ trợ cả mẫu chuẩn ClassQuiz lẫn bảng Excel danh sách lớp).
     */
    public function nhapTaiKhoanCsv(Request $request): RedirectResponse
    {
        $duLieu = $request->validate([
            'tep_csv' => ['required', 'file', 'mimes:csv,txt', 'max:2048'],
            'vai_tro_mac_dinh' => ['required', Rule::in(['sinh_vien', 'giang_vien', 'quan_tri'])],
            'mat_khau_mac_dinh' => ['nullable', 'string', 'min:8', 'max:255'],
        ], [
            'tep_csv.required' => 'Vui lòng chọn tệp CSV để nhập tài khoản.',
            'tep_csv.mimes' => 'Tệp tải lên phải có định dạng .csv hoặc .txt.',
            'tep_csv.max' => 'Kích thước tệp CSV tối đa là 2MB.',
            'mat_khau_mac_dinh.min' => 'Mật khẩu mặc định phải có ít nhất 8 ký tự.',
        ]);

        $duongDan = $request->file('tep_csv')->getRealPath();
        if (! $duongDan || ! is_readable($duongDan)) {
            return back()->withErrors(['tep_csv' => 'Không thể đọc tệp CSV vừa tải lên.']);
        }

        $cacDongRaw = file($duongDan, FILE_IGNORE_NEW_LINES);
        if (! $cacDongRaw || count($cacDongRaw) < 2) {
            return back()->withErrors(['tep_csv' => 'Tệp CSV rỗng hoặc thiếu dòng dữ liệu bên dưới tiêu đề.']);
        }

        $cacDongRaw[0] = preg_replace('/^\xEF\xBB\xBF/', '', $cacDongRaw[0]) ?? $cacDongRaw[0];
        $dauPhanCach = substr_count($cacDongRaw[0], ';') > substr_count($cacDongRaw[0], ',') ? ';' : ',';

        $tieuDe = array_map(
            fn ($cot) => $this->chuanHoaTenCotTaiKhoanCsv((string) $cot),
            str_getcsv($cacDongRaw[0], $dauPhanCach)
        );

        $boQuaTrung = $request->boolean('bo_qua_trung');
        $vaiTroMacDinh = (string) $duLieu['vai_tro_mac_dinh'];
        $matKhauMacDinh = filled($duLieu['mat_khau_mac_dinh'] ?? null)
            ? (string) $duLieu['mat_khau_mac_dinh']
            : null;

        $dsTaiKhoanTonTai = array_flip(
            User::query()->pluck('ten_tai_khoan')->map(fn ($v) => mb_strtolower((string) $v))->all()
        );
        $dsMaSoTonTai = array_flip(
            User::query()->whereNotNull('ma_so')->pluck('ma_so')->map(fn ($v) => mb_strtolower((string) $v))->all()
        );
        $dsEmailTonTai = array_flip(
            User::query()->whereNotNull('email')->pluck('email')->map(fn ($v) => mb_strtolower((string) $v))->all()
        );

        $taiKhoanTrongCsv = [];
        $maSoTrongCsv = [];
        $emailTrongCsv = [];
        $cacBanGhi = [];
        $loiDong = [];
        $soBoQua = 0;

        for ($i = 1; $i < count($cacDongRaw); $i++) {
            $dongSo = $i + 1;
            $rawLine = trim($cacDongRaw[$i]);
            if ($rawLine === '') {
                continue;
            }

            $giaTri = str_getcsv($cacDongRaw[$i], $dauPhanCach);
            $dongMap = [];
            foreach ($tieuDe as $idxCot => $tenCot) {
                if ($tenCot !== '') {
                    $dongMap[$tenCot] = isset($giaTri[$idxCot]) ? trim((string) $giaTri[$idxCot]) : '';
                }
            }

            $ketQuaDong = $this->phanTichDongTaiKhoanCsv($dongMap, $vaiTroMacDinh, $matKhauMacDinh);
            if (isset($ketQuaDong['loi'])) {
                $loiDong[] = "Dòng {$dongSo}: " . $ketQuaDong['loi'];
                if (count($loiDong) >= 8) {
                    break;
                }
                continue;
            }

            $tkKey = mb_strtolower($ketQuaDong['ten_tai_khoan']);
            $maKey = $ketQuaDong['ma_so'] !== null ? mb_strtolower($ketQuaDong['ma_so']) : null;
            $emailKey = $ketQuaDong['email'] !== null ? mb_strtolower($ketQuaDong['email']) : null;

            if (
                isset($taiKhoanTrongCsv[$tkKey])
                || ($maKey !== null && isset($maSoTrongCsv[$maKey]))
                || ($emailKey !== null && isset($emailTrongCsv[$emailKey]))
            ) {
                $loiDong[] = "Dòng {$dongSo}: Trùng tên tài khoản, mã số hoặc email ngay bên trong tệp CSV.";
                if (count($loiDong) >= 8) {
                    break;
                }
                continue;
            }

            $trungHeThong = isset($dsTaiKhoanTonTai[$tkKey])
                || ($maKey !== null && isset($dsMaSoTonTai[$maKey]))
                || ($emailKey !== null && isset($dsEmailTonTai[$emailKey]));

            if ($trungHeThong) {
                if ($boQuaTrung) {
                    $soBoQua++;
                    continue;
                }

                $loiDong[] = "Dòng {$dongSo}: Tài khoản/mã số/email ({$ketQuaDong['ten_tai_khoan']}) đã tồn tại trong hệ thống.";
                if (count($loiDong) >= 8) {
                    break;
                }
                continue;
            }

            $taiKhoanTrongCsv[$tkKey] = true;
            if ($maKey !== null) {
                $maSoTrongCsv[$maKey] = true;
            }
            if ($emailKey !== null) {
                $emailTrongCsv[$emailKey] = true;
            }

            $cacBanGhi[] = $ketQuaDong;
        }

        if ($loiDong !== []) {
            return redirect()
                ->route('tai-khoan.quan-tri', ['muc' => 'tai-khoan'])
                ->withErrors(['tep_csv' => implode(' | ', $loiDong)]);
        }

        if ($cacBanGhi === [] && $soBoQua === 0) {
            return redirect()
                ->route('tai-khoan.quan-tri', ['muc' => 'tai-khoan'])
                ->withErrors(['tep_csv' => 'Không tìm thấy dòng tài khoản hợp lệ nào trong tệp CSV.']);
        }

        DB::transaction(function () use ($cacBanGhi): void {
            $hashCache = [];

            foreach ($cacBanGhi as $item) {
                $matKhauTho = $item['mat_khau'];
                if (! isset($hashCache[$matKhauTho])) {
                    $hashCache[$matKhauTho] = Hash::make($matKhauTho);
                }

                User::create([
                    'ten_tai_khoan' => $item['ten_tai_khoan'],
                    'ma_so' => $item['ma_so'],
                    'ho' => $item['ho'],
                    'ten_dem_va_ten' => $item['ten_dem_va_ten'],
                    'ho_ten' => $item['ho_ten'],
                    'email' => $item['email'],
                    'email_khoi_phuc' => $item['email'],
                    'vai_tro' => $item['vai_tro'],
                    'mat_khau' => $hashCache[$matKhauTho],
                    'don_vi' => $item['don_vi'],
                    'hoat_dong' => $item['hoat_dong'],
                    'quoc_gia' => 'VN',
                    'mui_gio' => 'Asia/Ho_Chi_Minh',
                ]);
            }
        });

        $soTaoMoi = count($cacBanGhi);
        $thongBao = "Đã nhập thành công {$soTaoMoi} tài khoản từ tệp CSV.";
        if ($soBoQua > 0) {
            $thongBao .= " Đã bỏ qua {$soBoQua} dòng trùng dữ liệu đã tồn tại.";
        }

        return redirect()
            ->route('tai-khoan.quan-tri', ['muc' => 'tai-khoan'])
            ->with('thong_bao', $thongBao);
    }

    /**
     * Chuẩn hóa tên cột tiêu đề CSV (hỗ trợ cả tiếng Việt có dấu lẫn snake_case).
     */
    private function chuanHoaTenCotTaiKhoanCsv(string $ten): string
    {
        $chuan = Str::ascii(strtr(trim($ten), ['đ' => 'd', 'Đ' => 'D']));
        $chuan = mb_strtolower($chuan, 'UTF-8');
        $khoa = trim((string) preg_replace('/[^a-z0-9]+/', '_', $chuan), '_');

        return match ($khoa) {
            'ten_tai_khoan', 'tai_khoan', 'username', 'ten_dang_nhap' => 'ten_tai_khoan',
            'ma_so', 'ma_sv', 'mssv', 'ma_sinh_vien', 'ma_cb' => 'ma_so',
            'ho', 'ho_dem' => 'ho',
            'ten_dem_va_ten', 'ten', 'ten_goi' => 'ten_dem_va_ten',
            'ho_ten', 'ho_va_ten', 'full_name' => 'ho_ten',
            'email', 'email_khoi_phuc', 'thu_dien_tu' => 'email',
            'vai_tro', 'role' => 'vai_tro',
            'mat_khau', 'password' => 'mat_khau',
            'don_vi', 'lop', 'lop_sh' => 'don_vi',
            'hoat_dong', 'trang_thai', 'active' => 'hoat_dong',
            default => $khoa,
        };
    }

    /**
     * Phân tích và kiểm tra hợp lệ một dòng tài khoản từ tệp CSV.
     *
     * @param  array<string, string>  $dong
     * @return array<string, mixed>
     */
    private function phanTichDongTaiKhoanCsv(
        array $dong,
        string $vaiTroMacDinh,
        ?string $matKhauMacDinh
    ): array {
        $ho = trim($dong['ho'] ?? '');
        $tenDemVaTen = trim($dong['ten_dem_va_ten'] ?? '');
        $hoTenDayDu = trim($dong['ho_ten'] ?? '');

        if ($ho === '' && $tenDemVaTen === '' && $hoTenDayDu !== '') {
            $cacTu = preg_split('/\s+/u', $hoTenDayDu) ?: [];
            if (count($cacTu) >= 2) {
                $ho = (string) array_shift($cacTu);
                $tenDemVaTen = trim(implode(' ', $cacTu));
            } else {
                $ho = $hoTenDayDu;
                $tenDemVaTen = $hoTenDayDu;
            }
        }

        if ($ho === '' || $tenDemVaTen === '') {
            return ['loi' => 'Thiếu họ hoặc tên (ho, ten_dem_va_ten hoặc ho_ten).'];
        }

        $hoTen = trim($ho . ' ' . $tenDemVaTen);
        $maSo = filled($dong['ma_so'] ?? null) ? trim($dong['ma_so']) : null;
        if ($maSo !== null && mb_strlen($maSo, 'UTF-8') > 20) {
            return ['loi' => 'Mã số vượt quá 20 ký tự.'];
        }

        $tenTaiKhoan = mb_strtolower(trim($dong['ten_tai_khoan'] ?? ''), 'UTF-8');
        if ($tenTaiKhoan === '' && $maSo !== null) {
            $tenTaiKhoan = mb_strtolower($maSo, 'UTF-8');
        }

        if ($tenTaiKhoan === '' || strlen($tenTaiKhoan) < 3 || strlen($tenTaiKhoan) > 60 || ! preg_match('/^[a-z0-9._-]+$/', $tenTaiKhoan)) {
            return ['loi' => 'Tên tài khoản không hợp lệ (3–60 ký tự không dấu, chỉ gồm chữ, số, ".", "_", "-").'];
        }

        $email = filled($dong['email'] ?? null) ? mb_strtolower(trim($dong['email']), 'UTF-8') : null;
        if ($email !== null && ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['loi' => 'Email "' . $email . '" không đúng định dạng.'];
        }

        $vaiTroRaw = Str::ascii(strtr(mb_strtolower(trim($dong['vai_tro'] ?? ''), 'UTF-8'), ['đ' => 'd', 'Đ' => 'D']));
        $vaiTro = match ($vaiTroRaw) {
            '' => $vaiTroMacDinh,
            'sinh_vien', 'sinh vien', 'sv' => 'sinh_vien',
            'giang_vien', 'giang vien', 'gv' => 'giang_vien',
            'quan_tri', 'quan tri', 'quan tri vien', 'qt', 'admin' => 'quan_tri',
            default => '',
        };
        if ($vaiTro === '') {
            return ['loi' => 'Vai trò phải là sinh_vien, giang_vien hoặc quan_tri.'];
        }

        $matKhau = trim($dong['mat_khau'] ?? '');
        if ($matKhau === '') {
            $matKhau = $matKhauMacDinh ?? '';
        }
        if (mb_strlen($matKhau, 'UTF-8') < 8) {
            return ['loi' => 'Thiếu mật khẩu hoặc mật khẩu ngắn hơn 8 ký tự (hãy điền cột mat_khau hoặc Mật khẩu mặc định).'];
        }

        $hoatDongRaw = Str::ascii(mb_strtolower(trim($dong['hoat_dong'] ?? '1'), 'UTF-8'));
        $hoatDong = ! in_array($hoatDongRaw, ['0', 'false', 'no', 'khoa', 'tam khoa', 'khong'], true);

        $donVi = filled($dong['don_vi'] ?? null) ? trim($dong['don_vi']) : null;
        if ($donVi !== null && mb_strlen($donVi, 'UTF-8') > 150) {
            $donVi = mb_substr($donVi, 0, 150, 'UTF-8');
        }

        return [
            'ten_tai_khoan' => $tenTaiKhoan,
            'ma_so' => $maSo,
            'ho' => mb_substr($ho, 0, 60, 'UTF-8'),
            'ten_dem_va_ten' => mb_substr($tenDemVaTen, 0, 100, 'UTF-8'),
            'ho_ten' => mb_substr($hoTen, 0, 100, 'UTF-8'),
            'email' => $email,
            'vai_tro' => $vaiTro,
            'mat_khau' => $matKhau,
            'don_vi' => $donVi,
            'hoat_dong' => $hoatDong,
        ];
    }

    /**
     * Lưu cấu hình Gmail SMTP (Mật khẩu ứng dụng 16 ký tự được mã hóa an toàn bằng APP_KEY).
     */
    public function luuCauHinhMail(Request $request): RedirectResponse
    {
        $hienTai = CauHinhMailSmtp::doc();

        $duLieu = $request->validate([
            'smtp_username' => ['required', 'string', 'email:rfc', 'max:191'],
            'smtp_password' => [$hienTai['co_mat_khau'] ? 'nullable' : 'required', 'string', 'max:120'],
            'smtp_host' => ['required', 'string', 'max:191'],
            'smtp_port' => ['required', 'integer', Rule::in([25, 465, 587, 2525])],
            'smtp_from_name' => ['nullable', 'string', 'max:100'],
        ], [
            'smtp_username.required' => 'Vui lòng nhập địa chỉ Gmail dùng để gửi thư (ví dụ: beotan19@gmail.com).',
            'smtp_username.email' => 'Địa chỉ Gmail gửi đi không đúng định dạng.',
            'smtp_password.required' => 'Vui lòng nhập Mật khẩu ứng dụng Google gồm 16 ký tự.',
            'smtp_host.required' => 'Vui lòng nhập máy chủ SMTP (mặc định: smtp.gmail.com).',
            'smtp_port.in' => 'Cổng SMTP hợp lệ là 587 (TLS) hoặc 465 (SSL).',
        ]);

        $matKhauSach = preg_replace('/\s+/', '', trim((string) ($duLieu['smtp_password'] ?? ''))) ?? '';
        if (! $hienTai['co_mat_khau'] && strlen($matKhauSach) < 8) {
            return redirect()
                ->to(route('tai-khoan.quan-tri', ['muc' => 'tai-khoan']) . '#khung-cau-hinh-mail')
                ->withInput($request->except('smtp_password'))
                ->withErrors(['smtp_password' => 'Mật khẩu ứng dụng Google cần ít nhất 8 ký tự (thường gồm 16 chữ cái).']);
        }

        CauHinhMailSmtp::luu([
            'da_kich_hoat' => $request->boolean('da_kich_hoat', true),
            'host' => $duLieu['smtp_host'],
            'port' => (int) $duLieu['smtp_port'],
            'username' => $duLieu['smtp_username'],
            'password' => $matKhauSach,
            'from_name' => $duLieu['smtp_from_name'] ?? 'ClassQuiz',
        ]);

        return redirect()
            ->to(route('tai-khoan.quan-tri', ['muc' => 'tai-khoan']) . '#khung-cau-hinh-mail')
            ->with('thong_bao', 'Đã lưu cấu hình gửi email khôi phục mật khẩu qua "' . mb_strtolower(trim($duLieu['smtp_username'])) . '".');
    }

    /**
     * Gửi một email kiểm tra thực tế để xác nhận Mật khẩu ứng dụng Gmail hoạt động ngay trên máy chủ.
     */
    public function guiThuKiemTraMail(Request $request): RedirectResponse
    {
        $duLieu = $request->validate([
            'email_nhan_thu' => ['required', 'string', 'email:rfc', 'max:191'],
        ], [
            'email_nhan_thu.required' => 'Vui lòng nhập địa chỉ email nhận thư kiểm tra.',
            'email_nhan_thu.email' => 'Địa chỉ email nhận thư kiểm tra không hợp lệ.',
        ]);

        if (! CauHinhMailSmtp::apDung()) {
            return redirect()
                ->to(route('tai-khoan.quan-tri', ['muc' => 'tai-khoan']) . '#khung-cau-hinh-mail')
                ->withErrors(['smtp_password' => 'Bạn chưa lưu Mật khẩu ứng dụng 16 ký tự hoặc chưa bật gửi qua Gmail SMTP ở khung phía trên.']);
        }

        $emailNhan = mb_strtolower(trim($duLieu['email_nhan_thu']));
        $cfg = CauHinhMailSmtp::doc();

        try {
            Mail::raw(
                "Xin chào,\n\nĐây là email kiểm tra tự động từ hệ thống ClassQuiz (" . config('app.url') . ").\n"
                . "Cấu hình gửi thư khôi phục mật khẩu từ hộp thư " . $cfg['username'] . " đã hoạt động thành công!\n\n"
                . "Từ bây giờ, bất kỳ sinh viên hoặc giảng viên nào đã lưu Gmail cá nhân trong hồ sơ đều có thể tự lấy lại mật khẩu tại trang Quên mật khẩu hoàn toàn tự động.",
                static function ($message) use ($emailNhan): void {
                    $message->to($emailNhan)->subject('[ClassQuiz] Kiểm tra gửi email khôi phục mật khẩu thành công');
                }
            );
        } catch (Throwable $e) {
            return redirect()
                ->to(route('tai-khoan.quan-tri', ['muc' => 'tai-khoan']) . '#khung-cau-hinh-mail')
                ->withInput()
                ->withErrors([
                    'email_nhan_thu' => 'Gửi thử thất bại: hãy kiểm tra đã dùng đúng Mật khẩu ứng dụng Google 16 ký tự (không phải mật khẩu Gmail thường) hoặc đổi cổng giữa 587 và 465. Chi tiết: ' . Str::limit($e->getMessage(), 180),
                ]);
        }

        return redirect()
            ->to(route('tai-khoan.quan-tri', ['muc' => 'tai-khoan']) . '#khung-cau-hinh-mail')
            ->with('thong_bao', 'Đã gửi email kiểm tra thành công tới "' . $emailNhan . '"! Vui lòng mở hộp thư đến (hoặc mục Thư rác/Spam) để xác nhận.');
    }
}
