<?php

namespace App\Http\Controllers;

use App\Models\BaiKiemTra;
use App\Models\BaiLam;
use App\Models\CauHoi;
use App\Models\Chuong;
use App\Models\HocPhan;
use App\Models\Lop;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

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

        $dsHocPhan = HocPhan::with(['giangVien', 'chuongs' => fn ($q) => $q->withCount('cauHois')->orderBy('thu_tu')])
            ->withCount(['chuongs', 'lops'])
            ->orderBy('thu_tu')
            ->get();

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
            'dsLop' => $dsLop,
            'taiKhoanSua' => $taiKhoanSua,
            'hocPhanSua' => $hocPhanSua,
            'chuongSua' => $chuongSua,
            'lopSua' => $lopSua,
            'lopDangXem' => $lopDangXem,
            'svChuaVaoLop' => $svChuaVaoLop,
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

        if (filled($duLieu['mat_khau'] ?? null)) {
            $nguoiDung->mat_khau = Hash::make((string) $duLieu['mat_khau']);
        }

        $nguoiDung->save();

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
                'required',
                'integer',
                'min:1',
                'max:255',
                Rule::unique('chuong', 'thu_tu')->where('hoc_phan_id', $hocPhanId),
            ],
            'ten' => ['required', 'string', 'min:2', 'max:150'],
            'mo_ta' => ['nullable', 'string', 'max:500'],
        ], [
            'hoc_phan_id.required' => 'Vui lòng chọn học phần cho chương.',
            'thu_tu.required' => 'Vui lòng nhập số thứ tự chương.',
            'thu_tu.unique' => 'Số thứ tự chương này đã tồn tại trong học phần đã chọn.',
            'ten.required' => 'Vui lòng nhập tên chương.',
        ]);

        $chuong = Chuong::create([
            'hoc_phan_id' => (int) $duLieu['hoc_phan_id'],
            'thu_tu' => (int) $duLieu['thu_tu'],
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
}
