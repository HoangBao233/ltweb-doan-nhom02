<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\QuyenGiangDay;
use App\Models\BaiKiemTra;
use App\Models\BaiLam;
use App\Models\CauHoi;
use App\Models\Lop;
use App\Models\MaTran;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class QuanLyBaiKiemTraController extends Controller
{
    use QuyenGiangDay;

    private const NHAN_MUC_DO = [
        'nhan_biet' => 'Nhận biết',
        'thong_hieu' => 'Thông hiểu',
        'van_dung' => 'Vận dụng',
    ];

    /**
     * Form tạo bài kiểm tra mới kèm cấu hình ma trận chương × mức độ.
     */
    public function create(Request $request): View
    {
        $user = $request->user();
        $dsLop = $this->layLopDuocQuyen($user);
        $soCauHienCo = $this->thongKeNganHangTheoLop($dsLop);

        $lopMacDinhId = $request->integer('lop_id');
        if (! $dsLop->contains('id', $lopMacDinhId)) {
            $lopMacDinhId = $dsLop->first()?->id;
        }

        return view('giang-vien.bai-kiem-tra.form', [
            'cheDo' => 'tao',
            'baiKiemTra' => null,
            'dsLop' => $dsLop,
            'lopMacDinhId' => $lopMacDinhId,
            'maTranHienTai' => [],
            'soCauHienCo' => $soCauHienCo,
            'nhanMucDo' => self::NHAN_MUC_DO,
        ]);
    }

    /**
     * Lưu bài kiểm tra mới và ma trận câu hỏi (kiểm tra đủ số lượng câu trong ngân hàng).
     */
    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        $dsLop = $this->layLopDuocQuyen($user);
        $duLieu = $this->xacThucBaiKiemTra($request, $dsLop);

        $baiKiemTra = DB::transaction(function () use ($user, $duLieu): BaiKiemTra {
            $this->kiemTraDuCauTrongNganHang($duLieu['ma_tran_ban_ghi'], $duLieu['chuongs']);

            $bkt = BaiKiemTra::create([
                'lop_id' => $duLieu['lop']->id,
                'giang_vien_id' => $user->id,
                'tieu_de' => $duLieu['tieu_de'],
                'mo_ta' => $duLieu['mo_ta'],
                'thoi_gian_phut' => $duLieu['thoi_gian_phut'],
                'mo_luc' => $duLieu['mo_luc'],
                'dong_luc' => $duLieu['dong_luc'],
                'so_lan_toi_da' => $duLieu['so_lan_toi_da'],
                'mat_khau_phong' => $duLieu['mat_khau_phong'],
                'cho_xem_dap_an' => $duLieu['cho_xem_dap_an'],
                'xao_cau' => $duLieu['xao_cau'],
                'xao_dap_an' => $duLieu['xao_dap_an'],
            ]);

            $this->dongBoMaTran($bkt, $duLieu['ma_tran_ban_ghi']);

            return $bkt;
        });

        return redirect()
            ->route('tai-khoan.quan-ly-bai-kiem-tra')
            ->with('thong_bao', 'Đã tạo bài kiểm tra "' . $baiKiemTra->tieu_de . '" kèm ma trận ' . $duLieu['tong_so_cau'] . ' câu hỏi.');
    }

    /**
     * Form chỉnh sửa thông tin và ma trận của bài kiểm tra hiện có.
     */
    public function edit(Request $request, BaiKiemTra $baiKiemTra): View
    {
        $user = $request->user();
        $this->kiemTraQuyenBaiKiemTra($user, $baiKiemTra);
        $baiKiemTra->load(['lop.hocPhan.chuongs', 'maTrans']);

        $dsLop = $this->layLopDuocQuyen($user);
        $soCauHienCo = $this->thongKeNganHangTheoLop($dsLop);

        $maTranHienTai = [];
        foreach ($baiKiemTra->maTrans as $dong) {
            $maTranHienTai[$dong->chuong_id][$dong->muc_do] = (int) $dong->so_cau;
        }

        return view('giang-vien.bai-kiem-tra.form', [
            'cheDo' => 'sua',
            'baiKiemTra' => $baiKiemTra,
            'dsLop' => $dsLop,
            'lopMacDinhId' => $baiKiemTra->lop_id,
            'maTranHienTai' => $maTranHienTai,
            'soCauHienCo' => $soCauHienCo,
            'nhanMucDo' => self::NHAN_MUC_DO,
        ]);
    }

    /**
     * Cập nhật bài kiểm tra và ma trận (kiểm tra lại đủ số lượng câu trong ngân hàng).
     */
    public function update(Request $request, BaiKiemTra $baiKiemTra): RedirectResponse
    {
        $user = $request->user();
        $this->kiemTraQuyenBaiKiemTra($user, $baiKiemTra);

        $dsLop = $this->layLopDuocQuyen($user);
        $duLieu = $this->xacThucBaiKiemTra($request, $dsLop);

        DB::transaction(function () use ($baiKiemTra, $duLieu): void {
            $this->kiemTraDuCauTrongNganHang($duLieu['ma_tran_ban_ghi'], $duLieu['chuongs']);

            $baiKiemTra->update([
                'lop_id' => $duLieu['lop']->id,
                'tieu_de' => $duLieu['tieu_de'],
                'mo_ta' => $duLieu['mo_ta'],
                'thoi_gian_phut' => $duLieu['thoi_gian_phut'],
                'mo_luc' => $duLieu['mo_luc'],
                'dong_luc' => $duLieu['dong_luc'],
                'so_lan_toi_da' => $duLieu['so_lan_toi_da'],
                'mat_khau_phong' => $duLieu['mat_khau_phong'],
                'cho_xem_dap_an' => $duLieu['cho_xem_dap_an'],
                'xao_cau' => $duLieu['xao_cau'],
                'xao_dap_an' => $duLieu['xao_dap_an'],
            ]);

            $this->dongBoMaTran($baiKiemTra, $duLieu['ma_tran_ban_ghi']);

            // Nếu giảng viên rút ngắn thời gian đóng phòng thi, tự thu hẹp han_nop của các bài đang làm
            BaiLam::where('bai_kiem_tra_id', $baiKiemTra->id)
                ->where('trang_thai', 'dang_lam')
                ->where('han_nop', '>', $baiKiemTra->dong_luc)
                ->update(['han_nop' => $baiKiemTra->dong_luc]);
        });

        return redirect()
            ->route('tai-khoan.quan-ly-bai-kiem-tra')
            ->with('thong_bao', 'Đã cập nhật bài kiểm tra "' . $baiKiemTra->tieu_de . '" (' . $duLieu['tong_so_cau'] . ' câu).');
    }

    /**
     * Chỉ Quản trị viên hoặc Giảng viên tạo/phụ trách lớp mới được sửa bài kiểm tra.
     */
    private function kiemTraQuyenBaiKiemTra(User $user, BaiKiemTra $baiKiemTra): void
    {
        if ($user->laQuanTri() || $baiKiemTra->giang_vien_id === $user->id) {
            return;
        }

        $lop = $baiKiemTra->lop()->with('hocPhan')->first();
        $coQuyen = $lop && (
            $lop->giang_vien_id === $user->id
            || ($lop->hocPhan && $lop->hocPhan->giang_vien_id === $user->id)
        );

        abort_unless($coQuyen, 403, 'Bạn không có quyền chỉnh sửa bài kiểm tra này.');
    }

    /**
     * Thống kê tổng số câu hỏi hiện có theo từng (chương, mức độ) cho tất cả lớp được quyền.
     *
     * @param  Collection<int, Lop>  $dsLop
     * @return array<int, array<string, int>>
     */
    private function thongKeNganHangTheoLop(Collection $dsLop): array
    {
        $dsChuongIds = $dsLop
            ->map(fn (Lop $lop) => $lop->hocPhan?->chuongs ?? collect())
            ->flatten()
            ->pluck('id')
            ->unique()
            ->values();

        if ($dsChuongIds->isEmpty()) {
            return [];
        }

        $thongKe = [];
        $rows = CauHoi::query()
            ->select('chuong_id', 'muc_do', DB::raw('COUNT(*) as so_luong'))
            ->whereIn('chuong_id', $dsChuongIds)
            ->groupBy('chuong_id', 'muc_do')
            ->get();

        foreach ($rows as $row) {
            $thongKe[(int) $row->chuong_id][$row->muc_do] = (int) $row->so_luong;
        }

        return $thongKe;
    }

    /**
     * Xác thực dữ liệu bài kiểm tra và bóc tách các ô ma trận (chương × mức độ).
     *
     * @param  Collection<int, Lop>  $dsLop
     * @return array<string, mixed>
     */
    private function xacThucBaiKiemTra(Request $request, Collection $dsLop): array
    {
        $dsLopIds = $dsLop->pluck('id')->all();

        $duLieu = $request->validate([
            'lop_id' => ['required', 'integer', Rule::in($dsLopIds)],
            'tieu_de' => ['required', 'string', 'min:3', 'max:200'],
            'mo_ta' => ['nullable', 'string', 'max:1000'],
            'thoi_gian_phut' => ['required', 'integer', 'min:1', 'max:300'],
            'so_lan_toi_da' => ['required', 'integer', 'min:1', 'max:20'],
            'mo_luc' => ['required', 'date'],
            'dong_luc' => ['required', 'date', 'after:mo_luc'],
            'mat_khau_phong' => ['nullable', 'string', 'max:60'],
            'ma_tran' => ['required', 'array'],
        ], [
            'lop_id.required' => 'Vui lòng chọn lớp học phần.',
            'lop_id.in' => 'Lớp học phần đã chọn không nằm trong danh sách bạn phụ trách.',
            'tieu_de.required' => 'Vui lòng nhập tiêu đề bài kiểm tra.',
            'tieu_de.min' => 'Tiêu đề bài kiểm tra cần ít nhất 3 ký tự.',
            'thoi_gian_phut.required' => 'Vui lòng nhập thời lượng làm bài.',
            'thoi_gian_phut.min' => 'Thời lượng làm bài phải tối thiểu 1 phút.',
            'so_lan_toi_da.min' => 'Số lượt làm bài tối đa phải từ 1 trở lên.',
            'mo_luc.required' => 'Vui lòng chọn thời gian mở phòng thi.',
            'dong_luc.required' => 'Vui lòng chọn thời gian đóng phòng thi.',
            'dong_luc.after' => 'Thời gian đóng phòng thi phải sau thời gian mở.',
            'ma_tran.required' => 'Vui lòng cấu hình ma trận số lượng câu hỏi.',
        ]);

        /** @var Lop $lop */
        $lop = $dsLop->firstWhere('id', (int) $duLieu['lop_id']);
        $chuongs = ($lop->hocPhan?->chuongs ?? collect())->keyBy('id');

        $maTranBanGhi = [];
        $tongSoCau = 0;

        foreach ($duLieu['ma_tran'] as $chuongIdRaw => $theoMucDo) {
            if (! is_array($theoMucDo)) {
                continue;
            }
            $chuongId = (int) $chuongIdRaw;
            if (! $chuongs->has($chuongId)) {
                continue;
            }

            foreach (array_keys(self::NHAN_MUC_DO) as $mucDo) {
                $giaTri = $theoMucDo[$mucDo] ?? 0;
                $soCau = is_numeric($giaTri) ? (int) $giaTri : -1;

                if ($soCau < 0) {
                    throw ValidationException::withMessages([
                        'ma_tran' => 'Số câu hỏi trong ma trận không được là số âm.',
                    ]);
                }

                if ($soCau > 0) {
                    $maTranBanGhi[] = [
                        'chuong_id' => $chuongId,
                        'muc_do' => $mucDo,
                        'so_cau' => $soCau,
                    ];
                    $tongSoCau += $soCau;
                }
            }
        }

        if ($tongSoCau < 1) {
            throw ValidationException::withMessages([
                'ma_tran' => 'Ma trận đề thi phải có tổng số câu hỏi lớn hơn hoặc bằng 1.',
            ]);
        }

        return [
            'lop' => $lop,
            'chuongs' => $chuongs,
            'tieu_de' => trim($duLieu['tieu_de']),
            'mo_ta' => filled($duLieu['mo_ta'] ?? null) ? trim((string) $duLieu['mo_ta']) : null,
            'thoi_gian_phut' => (int) $duLieu['thoi_gian_phut'],
            'so_lan_toi_da' => (int) $duLieu['so_lan_toi_da'],
            'mo_luc' => $duLieu['mo_luc'],
            'dong_luc' => $duLieu['dong_luc'],
            'mat_khau_phong' => filled($duLieu['mat_khau_phong'] ?? null) ? trim((string) $duLieu['mat_khau_phong']) : null,
            'cho_xem_dap_an' => $request->boolean('cho_xem_dap_an'),
            'xao_cau' => $request->boolean('xao_cau'),
            'xao_dap_an' => $request->boolean('xao_dap_an'),
            'ma_tran_ban_ghi' => $maTranBanGhi,
            'tong_so_cau' => $tongSoCau,
        ];
    }

    /**
     * Đối chiếu từng ô (chương, mức độ) với ngân hàng câu hỏi thực tế trong DB trước khi lưu.
     *
     * @param  array<int, array{chuong_id: int, muc_do: string, so_cau: int}>  $maTranBanGhi
     * @param  Collection<int, \App\Models\Chuong>  $chuongs
     */
    private function kiemTraDuCauTrongNganHang(array $maTranBanGhi, Collection $chuongs): void
    {
        $chuongIds = array_values(array_unique(array_column($maTranBanGhi, 'chuong_id')));

        $soCauHienCo = CauHoi::query()
            ->select('chuong_id', 'muc_do', DB::raw('COUNT(*) as so_luong'))
            ->whereIn('chuong_id', $chuongIds)
            ->groupBy('chuong_id', 'muc_do')
            ->get()
            ->reduce(function (array $carry, $row): array {
                $carry[(int) $row->chuong_id][$row->muc_do] = (int) $row->so_luong;

                return $carry;
            }, []);

        $cacLoi = [];
        foreach ($maTranBanGhi as $dong) {
            $chuongId = $dong['chuong_id'];
            $mucDo = $dong['muc_do'];
            $yeuCau = $dong['so_cau'];
            $hienCo = $soCauHienCo[$chuongId][$mucDo] ?? 0;

            if ($yeuCau > $hienCo) {
                $chuong = $chuongs->get($chuongId);
                $tenChuong = $chuong ? $chuong->tenHienThi() : 'Chương #' . $chuongId;
                $tenMucDo = self::NHAN_MUC_DO[$mucDo] ?? $mucDo;
                $cacLoi[] = "Không đủ câu hỏi cho {$tenChuong} ({$tenMucDo}): yêu cầu {$yeuCau} câu, ngân hàng hiện có {$hienCo} câu.";
            }
        }

        if ($cacLoi !== []) {
            throw ValidationException::withMessages([
                'ma_tran' => $cacLoi,
            ]);
        }
    }

    /**
     * Ghi lại các dòng ma trận hợp lệ cho bài kiểm tra.
     *
     * @param  array<int, array{chuong_id: int, muc_do: string, so_cau: int}>  $maTranBanGhi
     */
    private function dongBoMaTran(BaiKiemTra $baiKiemTra, array $maTranBanGhi): void
    {
        $baiKiemTra->maTrans()->delete();

        foreach ($maTranBanGhi as $dong) {
            MaTran::create([
                'bai_kiem_tra_id' => $baiKiemTra->id,
                'chuong_id' => $dong['chuong_id'],
                'muc_do' => $dong['muc_do'],
                'so_cau' => $dong['so_cau'],
            ]);
        }
    }
}
