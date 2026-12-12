<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\QuyenGiangDay;
use App\Models\TaiLieu;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TaiLieuController extends Controller
{
    use QuyenGiangDay;

    /**
     * Danh sách và biểu mẫu tải lên tài liệu học tập theo chương của học phần.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $dsHocPhan = $this->layHocPhanDuocQuyen($user);
        $dsChuongIds = $dsHocPhan->flatMap->chuongs->pluck('id');

        $hocPhanId = $request->query('hoc_phan_id');
        $chuongId = $request->query('chuong_id');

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
            'boLoc' => [
                'hoc_phan_id' => is_numeric($hocPhanId) ? (int) $hocPhanId : null,
                'chuong_id' => is_numeric($chuongId) ? (int) $chuongId : null,
            ],
        ]);
    }

    /**
     * Lưu tài liệu mới (tệp đính kèm, liên kết ngoài hoặc ghi chú bài giảng).
     */
    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        $dsHocPhan = $this->layHocPhanDuocQuyen($user);
        $dsChuongIds = $dsHocPhan->flatMap->chuongs->pluck('id')->all();

        $duLieu = $request->validate([
            'chuong_id' => ['required', 'integer', Rule::in($dsChuongIds)],
            'tieu_de' => ['required', 'string', 'min:2', 'max:200'],
            'loai' => ['required', Rule::in(['tep', 'lien_ket', 'bai_giang'])],
            'mo_ta' => ['nullable', 'string', 'max:500'],
            'tep_tai_lieu' => ['required_if:loai,tep', 'nullable', 'file', 'mimes:pdf,pptx,ppt,docx,doc,xlsx,xls,txt,zip', 'max:10240'],
            'lien_ket' => ['required_if:loai,lien_ket', 'nullable', 'url:http,https', 'max:500'],
            'noi_dung' => ['required_if:loai,bai_giang', 'nullable', 'string', 'min:5', 'max:10000'],
        ], [
            'chuong_id.required' => 'Vui lòng chọn chương lưu trữ tài liệu.',
            'chuong_id.in' => 'Chương đã chọn không thuộc học phần bạn phụ trách.',
            'tieu_de.required' => 'Vui lòng nhập tiêu đề tài liệu.',
            'tieu_de.min' => 'Tiêu đề tài liệu cần ít nhất 2 ký tự.',
            'tep_tai_lieu.required_if' => 'Vui lòng chọn tệp tài liệu để tải lên.',
            'tep_tai_lieu.mimes' => 'Định dạng tệp hỗ trợ: PDF, PPT/PPTX, DOC/DOCX, XLS/XLSX, TXT hoặc ZIP.',
            'tep_tai_lieu.max' => 'Kích thước tệp đính kèm tối đa 10MB.',
            'lien_ket.required_if' => 'Vui lòng nhập đường dẫn URL tài liệu.',
            'lien_ket.url' => 'Liên kết phải bắt đầu bằng http:// hoặc https://.',
            'noi_dung.required_if' => 'Vui lòng nhập nội dung ghi chú bài giảng.',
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

        TaiLieu::create([
            'chuong_id' => (int) $duLieu['chuong_id'],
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

        return redirect()
            ->route('giang-vien.tai-lieu.index', ['chuong_id' => (int) $duLieu['chuong_id']])
            ->with('thong_bao', 'Đã thêm tài liệu "' . trim($duLieu['tieu_de']) . '" vào chương thành công.');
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
