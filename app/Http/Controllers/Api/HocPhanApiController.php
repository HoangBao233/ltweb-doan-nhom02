<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\HocPhan;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class HocPhanApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $tuKhoa = $request->input('q');
        $tuKhoa = is_string($tuKhoa) ? trim($tuKhoa) : '';

        $dsHocPhan = HocPhan::query()
            ->withCount('chuongs')
            ->orderBy('thu_tu')
            ->get();

        if ($tuKhoa !== '') {
            $dsHocPhan = $dsHocPhan
                ->filter(fn (HocPhan $hp): bool => $hp->khopTuKhoa($tuKhoa, false))
                ->values();
        }

        return response()->json([
            'du_lieu' => $dsHocPhan,
        ], 200, [], JSON_UNESCAPED_UNICODE);
    }

    public function show(string $id): JsonResponse
    {
        if (! ctype_digit($id) || (int) $id <= 0) {
            return response()->json(['loi' => 'ID học phần không hợp lệ'], 400, [], JSON_UNESCAPED_UNICODE);
        }

        $hocPhan = HocPhan::with(['chuongs' => fn ($q) => $q->withCount('cauHois')])->find((int) $id);

        if (! $hocPhan) {
            return response()->json(['loi' => 'Không tìm thấy học phần'], 404, [], JSON_UNESCAPED_UNICODE);
        }

        return response()->json([
            'du_lieu' => $hocPhan,
        ], 200, [], JSON_UNESCAPED_UNICODE);
    }

    /**
     * Tạo học phần mới qua REST API (yêu cầu xác thực Quản trị viên).
     */
    public function store(Request $request): JsonResponse
    {
        $kiemTraQuyen = $this->xacThucQuanTri($request);
        if ($kiemTraQuyen instanceof JsonResponse) {
            return $kiemTraQuyen;
        }

        $validator = Validator::make($request->all(), [
            'ma_hp' => ['required', 'string', 'max:20', 'unique:hoc_phan,ma_hp'],
            'ten' => ['required', 'string', 'min:2', 'max:150'],
            'slug' => ['nullable', 'string', 'max:160', 'unique:hoc_phan,slug'],
            'mo_ta' => ['nullable', 'string', 'max:1000'],
            'so_tin_chi' => ['nullable', 'integer', 'min:1', 'max:10'],
            'thu_tu' => ['nullable', 'integer', 'min:1', 'max:255'],
        ], [
            'ma_hp.required' => 'Mã học phần là bắt buộc.',
            'ma_hp.unique' => 'Mã học phần đã tồn tại.',
            'ten.required' => 'Tên học phần là bắt buộc.',
            'ten.min' => 'Tên học phần phải có ít nhất 2 ký tự.',
            'slug.unique' => 'Slug học phần đã tồn tại.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'loi' => $validator->errors()->first(),
                'chi_tiet' => $validator->errors(),
            ], 422, [], JSON_UNESCAPED_UNICODE);
        }

        $duLieu = $validator->validated();
        $slug = filled($duLieu['slug'] ?? null)
            ? Str::slug((string) $duLieu['slug'])
            : Str::slug((string) $duLieu['ten']);

        if ($slug === '' || HocPhan::where('slug', $slug)->exists()) {
            return response()->json([
                'loi' => 'Slug học phần không hợp lệ hoặc đã tồn tại.',
            ], 422, [], JSON_UNESCAPED_UNICODE);
        }

        $thuTuTiepTheo = isset($duLieu['thu_tu'])
            ? (int) $duLieu['thu_tu']
            : ((int) HocPhan::max('thu_tu') + 1);

        $hocPhan = HocPhan::create([
            'ma_hp' => strtoupper(trim((string) $duLieu['ma_hp'])),
            'ten' => trim((string) $duLieu['ten']),
            'slug' => $slug,
            'mo_ta' => filled($duLieu['mo_ta'] ?? null) ? trim((string) $duLieu['mo_ta']) : null,
            'so_tin_chi' => isset($duLieu['so_tin_chi']) ? (int) $duLieu['so_tin_chi'] : 3,
            'thu_tu' => $thuTuTiepTheo,
            'hien_tren_header' => false,
            'giang_vien_id' => $kiemTraQuyen->id,
        ]);

        return response()->json([
            'thong_bao' => 'Tạo học phần thành công.',
            'du_lieu' => $hocPhan,
        ], 201, [], JSON_UNESCAPED_UNICODE);
    }

    /**
     * Xoá học phần qua REST API (yêu cầu Quản trị viên, chặn xoá nếu đang có dữ liệu liên kết).
     */
    public function destroy(Request $request, string $id): JsonResponse
    {
        $kiemTraQuyen = $this->xacThucQuanTri($request);
        if ($kiemTraQuyen instanceof JsonResponse) {
            return $kiemTraQuyen;
        }

        if (! ctype_digit($id) || (int) $id <= 0) {
            return response()->json(['loi' => 'ID học phần không hợp lệ'], 400, [], JSON_UNESCAPED_UNICODE);
        }

        $hocPhan = HocPhan::find((int) $id);
        if (! $hocPhan) {
            return response()->json(['loi' => 'Không tìm thấy học phần'], 404, [], JSON_UNESCAPED_UNICODE);
        }

        if ($hocPhan->chuongs()->exists() || $hocPhan->lops()->exists()) {
            return response()->json([
                'loi' => 'Không thể xoá học phần đang có chương hoặc lớp học phần liên kết.',
            ], 409, [], JSON_UNESCAPED_UNICODE);
        }

        try {
            $hocPhan->delete();
        } catch (QueryException) {
            return response()->json([
                'loi' => 'Không thể xoá học phần do ràng buộc khoá ngoại.',
            ], 409, [], JSON_UNESCAPED_UNICODE);
        }

        return response()->json([
            'thong_bao' => 'Đã xoá học phần thành công.',
        ], 200, [], JSON_UNESCAPED_UNICODE);
    }

    /**
     * Xác thực người dùng Quản trị viên cho các API ghi (hỗ trợ cả actingAs khi test và HTTP Basic stateless).
     */
    private function xacThucQuanTri(Request $request): User|JsonResponse
    {
        $user = $request->user();

        if (! $user) {
            $emailBasic = $request->getUser();
            $matKhauBasic = $request->getPassword();

            if (is_string($emailBasic) && is_string($matKhauBasic) && $emailBasic !== '') {
                $khoaDangNhap = mb_strtolower(trim($emailBasic));
                $ungVien = User::where('ten_tai_khoan', $khoaDangNhap)
                    ->orWhere('email', $khoaDangNhap)
                    ->first();
                if ($ungVien && $ungVien->hoat_dong && Hash::check($matKhauBasic, $ungVien->mat_khau)) {
                    $user = $ungVien;
                }
            }
        }

        if (! $user || ! $user->hoat_dong) {
            return response()->json(
                ['loi' => 'Chưa xác thực tài khoản hợp lệ.'],
                401,
                ['WWW-Authenticate' => 'Basic realm="ClassQuiz API"'],
                JSON_UNESCAPED_UNICODE
            );
        }

        if (! $user->laQuanTri()) {
            return response()->json(
                ['loi' => 'Chỉ Quản trị viên mới có quyền thực hiện thao tác này.'],
                403,
                [],
                JSON_UNESCAPED_UNICODE
            );
        }

        return $user;
    }
}
