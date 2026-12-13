<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\QuyenGiangDay;
use App\Models\Chuong;
use App\Models\TaiLieu;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TaiLieuController extends Controller
{
    use QuyenGiangDay;

    /**
     * Danh sách và biểu mẫu quản lý bài học / mục tài liệu cùng các tệp, liên kết, ghi chú của học phần.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $dsHocPhan = $this->layHocPhanDuocQuyen($user);
        $dsHocPhan->load(['chuongs' => fn ($q) => $q->withCount(['taiLieus', 'cauHois'])->orderBy('thu_tu')]);
        $dsChuongIds = $dsHocPhan->flatMap->chuongs->pluck('id');

        $hocPhanId = $request->query('hoc_phan_id');
        $chuongId = $request->query('chuong_id');

        $mucSua = null;
        if ($request->filled('sua_muc')) {
            $ungVienSua = Chuong::find($request->integer('sua_muc'));
            if ($ungVienSua && $dsChuongIds->contains($ungVienSua->id)) {
                $mucSua = $ungVienSua;
                if (! is_numeric($hocPhanId)) {
                    $hocPhanId = $mucSua->hoc_phan_id;
                }
            }
        }

        $query = TaiLieu::with(['chuong.hocPhan', 'giangVien'])
            ->whereIn('chuong_id', $dsChuongIds)
            ->orderByDesc('created_at')
            ->orderByDesc('id');

        if (is_numeric($hocPhanId)) {
            $hp = $dsHocPhan->firstWhere('id', (int) $hocPhanId);
            if ($hp !== null) {
                $query->whereIn('chuong_id', $hp->chuongs->pluck('id'));
            }
        }

        if (is_numeric($chuongId) && $dsChuongIds->contains((int) $chuongId)) {
            $query->where('chuong_id', (int) $chuongId);
        }

        return view('giang-vien.tai-lieu.index', [
            'dsHocPhan' => $dsHocPhan,
            'dsTaiLieu' => $query->paginate(12)->withQueryString(),
            'mucSua' => $mucSua,
            'boLoc' => [
                'hoc_phan_id' => is_numeric($hocPhanId) ? (int) $hocPhanId : null,
                'chuong_id' => is_numeric($chuongId) ? (int) $chuongId : null,
            ],
        ]);
    }

    /**
     * Lưu tài liệu mới (hỗ trợ chọn mục/bài có sẵn hoặc tạo nhanh Bài 1, Bài 2, Bài 3... ngay trong biểu mẫu).
     */
    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        $dsHocPhan = $this->layHocPhanDuocQuyen($user);
        $dsHocPhanIds = $dsHocPhan->pluck('id')->all();
        $dsChuongIds = $dsHocPhan->flatMap->chuongs->pluck('id')->all();

        $taoMucMoi = $request->input('chuong_id') === 'moi'
            || (! $request->filled('chuong_id') && $request->filled('ten_muc_moi'));

        $quyTac = [
            'tieu_de' => ['required', 'string', 'min:2', 'max:200'],
            'loai' => ['required', Rule::in(['tep', 'lien_ket', 'bai_giang'])],
            'mo_ta' => ['nullable', 'string', 'max:500'],
            'tep_tai_lieu' => ['required_if:loai,tep', 'nullable', 'file', 'mimes:pdf,pptx,ppt,docx,doc,xlsx,xls,txt,zip', 'max:10240'],
            'lien_ket' => ['required_if:loai,lien_ket', 'nullable', 'url:http,https', 'max:500'],
            'noi_dung' => ['required_if:loai,bai_giang', 'nullable', 'string', 'min:5', 'max:10000'],
        ];

        if ($taoMucMoi) {
            $quyTac['hoc_phan_id'] = ['required', 'integer', Rule::in($dsHocPhanIds)];
            $quyTac['ten_muc_moi'] = ['required', 'string', 'min:2', 'max:150'];
        } else {
            $quyTac['chuong_id'] = ['required', 'integer', Rule::in($dsChuongIds)];
        }

        $duLieu = $request->validate($quyTac, [
            'hoc_phan_id.required' => 'Vui lòng chọn học phần khi tạo bài học / mục mới.',
            'hoc_phan_id.in' => 'Học phần đã chọn không thuộc phạm vi bạn phụ trách.',
            'ten_muc_moi.required' => 'Vui lòng nhập tên bài học / mục mới (ví dụ: Bài 1: Giới thiệu).',
            'ten_muc_moi.min' => 'Tên bài học / mục cần ít nhất 2 ký tự.',
            'chuong_id.required' => 'Vui lòng chọn bài học / mục lưu trữ tài liệu (hoặc chọn tạo mục mới).',
            'chuong_id.in' => 'Bài học / mục đã chọn không thuộc học phần bạn phụ trách.',
            'tieu_de.required' => 'Vui lòng nhập tiêu đề tài liệu.',
            'tieu_de.min' => 'Tiêu đề tài liệu cần ít nhất 2 ký tự.',
            'tep_tai_lieu.required_if' => 'Vui lòng chọn tệp tài liệu để tải lên.',
            'tep_tai_lieu.mimes' => 'Định dạng tệp hỗ trợ: PDF, PPT/PPTX, DOC/DOCX, XLS/XLSX, TXT hoặc ZIP.',
            'tep_tai_lieu.max' => 'Kích thước tệp đính kèm tối đa 10MB.',
            'lien_ket.required_if' => 'Vui lòng nhập đường dẫn URL tài liệu.',
            'lien_ket.url' => 'Liên kết phải bắt đầu bằng http:// hoặc https://.',
            'noi_dung.required_if' => 'Vui lòng nhập nội dung ghi chú.',
            'noi_dung.min' => 'Nội dung ghi chú cần ít nhất 5 ký tự.',
        ]);

        $duongDanTep = null;
        $tenTepGoc = null;
        $dungLuong = null;

        if ($duLieu['loai'] === 'tep' && $request->hasFile('tep_tai_lieu')) {
            $tep = $request->file('tep_tai_lieu');
            $duongDanTep = Storage::disk('local')->putFile('tai_lieu', $tep);
            $tenTepGoc = $tep->getClientOriginalName();
            $dungLuong = $tep->getSize();
        }

        $chuongDich = DB::transaction(function () use ($taoMucMoi, $duLieu, $user, $duongDanTep, $tenTepGoc, $dungLuong): Chuong {
            if ($taoMucMoi) {
                $hpId = (int) $duLieu['hoc_phan_id'];
                $thuTuTiep = ((int) Chuong::where('hoc_phan_id', $hpId)->max('thu_tu')) + 1;
                $chuong = Chuong::create([
                    'hoc_phan_id' => $hpId,
                    'thu_tu' => max(1, min(255, $thuTuTiep)),
                    'ten' => trim((string) $duLieu['ten_muc_moi']),
                ]);
            } else {
                $chuong = Chuong::findOrFail((int) $duLieu['chuong_id']);
            }

            TaiLieu::create([
                'chuong_id' => $chuong->id,
                'giang_vien_id' => $user->id,
                'tieu_de' => trim($duLieu['tieu_de']),
                'loai' => $duLieu['loai'],
                'mo_ta' => filled($duLieu['mo_ta'] ?? null) ? trim((string) $duLieu['mo_ta']) : null,
                'duong_dan_tep' => $duongDanTep,
                'ten_tep_goc' => $tenTepGoc,
                'dung_luong' => $dungLuong,
                'lien_ket' => $duLieu['loai'] === 'lien_ket' ? trim((string) $duLieu['lien_ket']) : null,
                'noi_dung' => $duLieu['loai'] === 'bai_giang' ? trim((string) $duLieu['noi_dung']) : null,
            ]);

            return $chuong;
        });

        return redirect()
            ->route('giang-vien.tai-lieu.index', ['chuong_id' => $chuongDich->id])
            ->with('thong_bao', 'Đã lưu tài liệu "' . trim($duLieu['tieu_de']) . '" vào "' . $chuongDich->tenHienThi() . '".');
    }

    /**
     * Thêm mới bài học / mục tài liệu (Bài 1, Bài 2, Bài 3... hoặc bất kỳ tiêu đề nào) cho học phần.
     */
    public function storeMuc(Request $request): RedirectResponse
    {
        $dsHocPhanIds = $this->layHocPhanDuocQuyen($request->user())->pluck('id')->all();
        $hocPhanId = $request->integer('hoc_phan_id');

        $duLieu = $request->validate([
            'hoc_phan_id' => ['required', 'integer', Rule::in($dsHocPhanIds)],
            'ten' => ['required', 'string', 'min:2', 'max:150'],
            'thu_tu' => [
                'nullable',
                'integer',
                'min:1',
                'max:255',
                Rule::unique('chuong', 'thu_tu')->where('hoc_phan_id', $hocPhanId),
            ],
            'mo_ta' => ['nullable', 'string', 'max:500'],
        ], [
            'hoc_phan_id.required' => 'Vui lòng chọn học phần.',
            'hoc_phan_id.in' => 'Học phần đã chọn không thuộc phạm vi bạn phụ trách.',
            'ten.required' => 'Vui lòng nhập tên bài học / mục tài liệu (ví dụ: Bài 1: Giới thiệu).',
            'ten.min' => 'Tên bài học / mục cần ít nhất 2 ký tự.',
            'thu_tu.unique' => 'Số thứ tự này đã tồn tại trong học phần đã chọn.',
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
            ->route('giang-vien.tai-lieu.index', [
                'hoc_phan_id' => $chuong->hoc_phan_id,
                'chuong_id' => $chuong->id,
            ])
            ->with('thong_bao', 'Đã thêm "' . $chuong->tenHienThi() . '".');
    }

    /**
     * Đổi tên / cập nhật thứ tự hoặc mô tả của bài học / mục tài liệu.
     */
    public function updateMuc(Request $request, Chuong $chuong): RedirectResponse
    {
        $dsHocPhanIds = $this->layHocPhanDuocQuyen($request->user())->pluck('id')->all();
        abort_unless(in_array((int) $chuong->hoc_phan_id, $dsHocPhanIds, true), 403, 'Bạn không có quyền sửa mục của học phần này.');

        $duLieu = $request->validate([
            'ten' => ['required', 'string', 'min:2', 'max:150'],
            'thu_tu' => [
                'required',
                'integer',
                'min:1',
                'max:255',
                Rule::unique('chuong', 'thu_tu')
                    ->where('hoc_phan_id', $chuong->hoc_phan_id)
                    ->ignore($chuong->id),
            ],
            'mo_ta' => ['nullable', 'string', 'max:500'],
        ], [
            'ten.required' => 'Vui lòng nhập tên bài học / mục tài liệu.',
            'thu_tu.required' => 'Vui lòng nhập số thứ tự.',
            'thu_tu.unique' => 'Số thứ tự này đã tồn tại trong học phần.',
        ]);

        $chuong->update([
            'thu_tu' => (int) $duLieu['thu_tu'],
            'ten' => trim($duLieu['ten']),
            'mo_ta' => filled($duLieu['mo_ta'] ?? null) ? trim((string) $duLieu['mo_ta']) : null,
        ]);

        return redirect()
            ->route('giang-vien.tai-lieu.index', ['hoc_phan_id' => $chuong->hoc_phan_id])
            ->with('thong_bao', 'Đã cập nhật "' . $chuong->tenHienThi() . '".');
    }

    /**
     * Xoá bài học / mục tài liệu chưa có dữ liệu phụ thuộc.
     */
    public function destroyMuc(Request $request, Chuong $chuong): RedirectResponse
    {
        $dsHocPhanIds = $this->layHocPhanDuocQuyen($request->user())->pluck('id')->all();
        abort_unless(in_array((int) $chuong->hoc_phan_id, $dsHocPhanIds, true), 403, 'Bạn không có quyền xoá mục của học phần này.');

        if ($chuong->taiLieus()->exists() || $chuong->cauHois()->exists()) {
            return redirect()
                ->route('giang-vien.tai-lieu.index', ['hoc_phan_id' => $chuong->hoc_phan_id])
                ->withErrors(['chung' => 'Không thể xoá "' . $chuong->tenHienThi() . '" vì đang có tài liệu hoặc câu hỏi bên trong.']);
        }

        $hocPhanId = $chuong->hoc_phan_id;
        $ten = $chuong->tenHienThi();

        try {
            $chuong->delete();
        } catch (QueryException) {
            return redirect()
                ->route('giang-vien.tai-lieu.index', ['hoc_phan_id' => $hocPhanId])
                ->withErrors(['chung' => 'Không thể xoá "' . $ten . '" vì đang được đề thi tham chiếu.']);
        }

        return redirect()
            ->route('giang-vien.tai-lieu.index', ['hoc_phan_id' => $hocPhanId])
            ->with('thong_bao', 'Đã xoá "' . $ten . '".');
    }

    /**
     * Xoá tài liệu (và xoá tệp vật lý trong storage nếu là loại tệp).
     */
    public function destroy(Request $request, TaiLieu $taiLieu): RedirectResponse
    {
        $this->kiemTraQuyenTaiLieu($request->user(), $taiLieu);

        if ($taiLieu->loai === 'tep' && $taiLieu->duong_dan_tep && Storage::disk('local')->exists($taiLieu->duong_dan_tep)) {
            Storage::disk('local')->delete($taiLieu->duong_dan_tep);
        }

        $ten = $taiLieu->tieu_de;
        $taiLieu->delete();

        return back()->with('thong_bao', 'Đã xoá tài liệu "' . $ten . '".');
    }

    /**
     * Tải xuống tệp đính kèm an toàn hoặc chuyển hướng liên kết ngoài.
     */
    public function taiVe(Request $request, TaiLieu $taiLieu): StreamedResponse|RedirectResponse
    {
        $taiLieu->loadMissing('chuong.hocPhan');
        abort_unless(
            $taiLieu->chuong?->hocPhan?->kiemTraNguoiDungThuocHocPhan($request->user()) ?? false,
            403,
            'Bạn chưa được phân vào lớp học phần nào của môn này.'
        );

        if ($taiLieu->loai === 'lien_ket' && $taiLieu->lien_ket) {
            return redirect()->away($taiLieu->lien_ket);
        }

        abort_if(
            $taiLieu->loai !== 'tep' || ! $taiLieu->duong_dan_tep || ! Storage::disk('local')->exists($taiLieu->duong_dan_tep),
            404,
            'Không tìm thấy tệp tài liệu.'
        );

        $tenTaiVe = $taiLieu->ten_tep_goc ?: basename($taiLieu->duong_dan_tep);

        return Storage::disk('local')->download($taiLieu->duong_dan_tep, $tenTaiVe);
    }

    private function kiemTraQuyenTaiLieu(User $user, TaiLieu $taiLieu): void
    {
        if ($user->laQuanTri() || $taiLieu->giang_vien_id === $user->id) {
            return;
        }

        $chuong = $taiLieu->chuong()->with('hocPhan.lops')->first();
        $coQuyen = $chuong && $chuong->hocPhan && (
            $chuong->hocPhan->giang_vien_id === $user->id
            || $chuong->hocPhan->lops->contains('giang_vien_id', $user->id)
        );

        abort_unless($coQuyen, 403, 'Bạn không có quyền xoá tài liệu này.');
    }
}
