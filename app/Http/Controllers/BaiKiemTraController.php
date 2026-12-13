<?php

namespace App\Http\Controllers;

use App\Models\BaiKiemTra;
use App\Models\BaiLam;
use App\Models\CauHoi;
use App\Models\ChiTietBaiLam;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BaiKiemTraController extends Controller
{
    /**
     * Thời gian ân hạn (giây) để đồng bộ gói lưu cuối khi hết giờ làm bài.
     */
    private const AN_HAN_NOP_GIAY = 30;

    /**
     * Hiển thị thông tin phòng thi, nhập mật khẩu để bắt đầu và danh sách các lần làm bài.
     * Chỉ cho phép truy cập phòng thi khi đang nằm trong khung giờ mở (mo_luc <= now <= dong_luc).
     */
    public function hienThi(Request $request, BaiKiemTra $baiKiemTra): View|RedirectResponse
    {
        $baiKiemTra->load([
            'lop.hocPhan.chuongs',
            'lop.hocPhan.lops.baiKiemTras',
            'lop.hocPhan.lops.sinhViens',
            'giangVien',
            'maTrans.chuong',
        ]);
        $user = $request->user();
        $this->kiemTraQuyenVaoPhong($user, $baiKiemTra);

        $dsBaiLam = BaiLam::where('bai_kiem_tra_id', $baiKiemTra->id)
            ->where('sinh_vien_id', $user->id)
            ->orderByDesc('lan_thu')
            ->get();

        foreach ($dsBaiLam as $baiLam) {
            $baiLam->setRelation('baiKiemTra', $baiKiemTra);
            $this->chotNgayNeuHetThoiGian($baiLam);
        }

        if (! $baiKiemTra->dangMo()) {
            return redirect()
                ->route('hoc-phan.chi-tiet', [
                    'slug' => $baiKiemTra->lop->hocPhan->slug,
                    'muc' => 'bai-kiem-tra',
                ])
                ->withErrors(['chung' => $baiKiemTra->thongDiepNgoaiGio()]);
        }

        $baiDangLam = $dsBaiLam->firstWhere('trang_thai', 'dang_lam');
        $soLanDaLam = $dsBaiLam->count();
        $conLuotLam = $soLanDaLam < $baiKiemTra->so_lan_toi_da;

        return view('bai-kiem-tra.hien-thi', [
            'hocPhan' => $baiKiemTra->lop->hocPhan,
            'dsBaiKT' => $baiKiemTra->lop->hocPhan->dsLopHienThiCho($user)->flatMap->baiKiemTras->values(),
            'baiKiemTra' => $baiKiemTra,
            'dsBaiLam' => $dsBaiLam,
            'baiDangLam' => $baiDangLam,
            'conLuotLam' => $conLuotLam,
            'tongCauHoi' => $baiKiemTra->tongSoCauTheoMaTran(),
            'dangMo' => true,
        ]);
    }

    /**
     * Xác thực khung giờ thi, mật khẩu phòng thi và sinh đề thi riêng theo ma trận cho lần làm mới.
     */
    public function batDau(Request $request, BaiKiemTra $baiKiemTra): RedirectResponse
    {
        $baiKiemTra->load(['lop.hocPhan', 'maTrans']);
        $user = $request->user();
        $this->kiemTraQuyenVaoPhong($user, $baiKiemTra);

        if (! $baiKiemTra->dangMo()) {
            return redirect()
                ->route('hoc-phan.chi-tiet', [
                    'slug' => $baiKiemTra->lop->hocPhan->slug,
                    'muc' => 'bai-kiem-tra',
                ])
                ->withErrors(['chung' => $baiKiemTra->thongDiepNgoaiGio()]);
        }

        if ($baiKiemTra->yeuCauMatKhau()) {
            $duLieu = $request->validate([
                'mat_khau_phong' => ['required', 'string', 'max:100'],
            ], [
                'mat_khau_phong.required' => 'Vui lòng nhập mật khẩu phòng thi để bắt đầu làm bài.',
            ]);

            if (! hash_equals((string) $baiKiemTra->mat_khau_phong, trim((string) $duLieu['mat_khau_phong']))) {
                return back()
                    ->withErrors(['mat_khau_phong' => 'Mật khẩu phòng thi không chính xác.']);
            }
        }

        $ketQua = DB::transaction(function () use ($baiKiemTra, $user): array {
            $baiKiemTra->refresh();
            if (! $baiKiemTra->dangMo()) {
                return ['loi_ngoai_gio' => $baiKiemTra->thongDiepNgoaiGio()];
            }

            $cacBaiLam = BaiLam::where('bai_kiem_tra_id', $baiKiemTra->id)
                ->where('sinh_vien_id', $user->id)
                ->lockForUpdate()
                ->orderByDesc('lan_thu')
                ->get();

            foreach ($cacBaiLam as $bl) {
                $bl->setRelation('baiKiemTra', $baiKiemTra);
                $this->chotNgayNeuHetThoiGian($bl);
            }

            $baiDangLam = $cacBaiLam->firstWhere('trang_thai', 'dang_lam');
            if ($baiDangLam !== null) {
                return ['redirect_bai_lam' => $baiDangLam];
            }

            if ($cacBaiLam->count() >= $baiKiemTra->so_lan_toi_da) {
                return ['loi' => 'Bạn đã sử dụng hết số lần làm bài cho phép (' . $baiKiemTra->so_lan_toi_da . ' lần).'];
            }

            $dsCauHoi = $this->sinhDanhSachCauHoiTheoMaTran($baiKiemTra);
            if ($dsCauHoi === null) {
                return ['loi' => 'Ngân hàng câu hỏi hiện chưa đủ số lượng theo ma trận đề thi. Vui lòng báo giảng viên kiểm tra lại.'];
            }

            $batDau = now();
            $hanTheoThoiLuong = $batDau->copy()->addMinutes($baiKiemTra->thoi_gian_phut);
            $hanNop = $hanTheoThoiLuong->greaterThan($baiKiemTra->dong_luc)
                ? $baiKiemTra->dong_luc->copy()
                : $hanTheoThoiLuong;

            $lanThuMoi = ((int) $cacBaiLam->max('lan_thu')) + 1;

            $baiLamMoi = BaiLam::create([
                'bai_kiem_tra_id' => $baiKiemTra->id,
                'sinh_vien_id' => $user->id,
                'lan_thu' => $lanThuMoi,
                'trang_thai' => 'dang_lam',
                'bat_dau' => $batDau,
                'han_nop' => $hanNop,
                'tong_so_cau' => $dsCauHoi->count(),
            ]);

            foreach ($dsCauHoi->values() as $chiSo => $cauHoi) {
                $thuTuLuaChon = $cauHoi->luaChons->pluck('id')->all();
                if ($baiKiemTra->xao_dap_an) {
                    shuffle($thuTuLuaChon);
                }

                ChiTietBaiLam::create([
                    'bai_lam_id' => $baiLamMoi->id,
                    'cau_hoi_id' => $cauHoi->id,
                    'thu_tu_cau' => $chiSo + 1,
                    'thu_tu_lua_chon' => $thuTuLuaChon,
                    'lua_chon_da_chon' => [],
                ]);
            }

            return ['redirect_bai_lam' => $baiLamMoi];
        });

        if (isset($ketQua['loi_ngoai_gio'])) {
            return redirect()
                ->route('hoc-phan.chi-tiet', [
                    'slug' => $baiKiemTra->lop->hocPhan->slug,
                    'muc' => 'bai-kiem-tra',
                ])
                ->withErrors(['chung' => $ketQua['loi_ngoai_gio']]);
        }

        if (isset($ketQua['loi'])) {
            return back()->withErrors(['chung' => $ketQua['loi']]);
        }

        return redirect()->route('bai-kiem-tra.lam-bai', $ketQua['redirect_bai_lam']->id);
    }

    /**
     * Hiển thị giao diện làm bài thi trắc nghiệm theo đúng đề đã sinh cố định của bài làm.
     * Chặn tuyệt đối việc xem câu hỏi trước giờ mở hoặc sau giờ đóng / hết hạn nộp.
     */
    public function lamBai(Request $request, BaiLam $baiLam): View|RedirectResponse
    {
        $this->kiemTraChuSoHuuBaiLam($request->user(), $baiLam);
        $baiLam->load(['baiKiemTra.lop.hocPhan', 'chiTiets.cauHoi.luaChons']);

        if ($baiLam->baiKiemTra->chuaMo()) {
            return redirect()
                ->route('hoc-phan.chi-tiet', [
                    'slug' => $baiLam->baiKiemTra->lop->hocPhan->slug,
                    'muc' => 'bai-kiem-tra',
                ])
                ->withErrors(['chung' => $baiLam->baiKiemTra->thongDiepNgoaiGio()]);
        }

        if ($this->chotNgayNeuHetThoiGian($baiLam) || $baiLam->trang_thai !== 'dang_lam') {
            return redirect()->route('bai-kiem-tra.ket-qua', $baiLam->id);
        }

        $conLaiGiay = max(0, (int) now()->diffInSeconds($this->hanNopThucTe($baiLam), false));
        $chiTietsHienThi = $this->chuanBiChiTietsHienThi($baiLam);

        return view('bai-kiem-tra.lam-bai', [
            'baiLam' => $baiLam,
            'baiKiemTra' => $baiLam->baiKiemTra,
            'hocPhan' => $baiLam->baiKiemTra->lop->hocPhan,
            'chiTietsHienThi' => $chiTietsHienThi,
            'conLaiGiay' => $conLaiGiay,
        ]);
    }

    /**
     * API tự lưu đáp án qua fetch POST (hỗ trợ lưu từng câu và đồng bộ hàng loạt khi có mạng lại).
     */
    public function luuDapAn(Request $request, BaiLam $baiLam): JsonResponse
    {
        $this->kiemTraChuSoHuuBaiLam($request->user(), $baiLam);
        $baiLam->loadMissing('baiKiemTra.lop.hocPhan');

        if ($baiLam->baiKiemTra->chuaMo()) {
            return response()->json([
                'ok' => false,
                'da_het_gio' => false,
                'thong_bao' => $baiLam->baiKiemTra->thongDiepNgoaiGio(),
                'chuyen_huong' => route('hoc-phan.chi-tiet', [
                    'slug' => $baiLam->baiKiemTra->lop->hocPhan->slug,
                    'muc' => 'bai-kiem-tra',
                ]),
            ], 403);
        }

        if ($baiLam->trang_thai !== 'dang_lam' || $this->daQuaHanAnHan($baiLam)) {
            $this->tuDongChotNeuHetGio($baiLam);

            return response()->json([
                'ok' => false,
                'da_het_gio' => true,
                'thong_bao' => 'Bài làm đã kết thúc hoặc hết thời gian làm bài.',
                'chuyen_huong' => route('bai-kiem-tra.ket-qua', $baiLam->id),
            ], 409);
        }

        $duLieu = $request->validate([
            'chi_tiet_id' => ['nullable', 'integer'],
            'lua_chon_ids' => ['nullable', 'array'],
            'lua_chon_ids.*' => ['integer'],
            'danh_sach' => ['nullable', 'array', 'max:200'],
            'danh_sach.*.chi_tiet_id' => ['required_with:danh_sach', 'integer'],
            'danh_sach.*.lua_chon_ids' => ['present', 'array'],
            'danh_sach.*.lua_chon_ids.*' => ['integer'],
            'so_lan_roi_trang_them' => ['nullable', 'integer', 'min:0', 'max:50'],
        ]);

        $dsCapNhat = [];
        if (! empty($duLieu['danh_sach'])) {
            $dsCapNhat = $duLieu['danh_sach'];
        } elseif (! empty($duLieu['chi_tiet_id'])) {
            $dsCapNhat[] = [
                'chi_tiet_id' => (int) $duLieu['chi_tiet_id'],
                'lua_chon_ids' => $duLieu['lua_chon_ids'] ?? [],
            ];
        }

        $baiLam->load(['chiTiets.cauHoi']);
        $mapChiTiet = $baiLam->chiTiets->keyBy('id');

        foreach ($dsCapNhat as $muc) {
            $chiTiet = $mapChiTiet->get((int) $muc['chi_tiet_id']);
            if ($chiTiet === null) {
                continue;
            }

            $chiTiet->lua_chon_da_chon = $this->locLuaChonHopLe(
                $chiTiet,
                $muc['lua_chon_ids'] ?? []
            );
            $chiTiet->save();
        }

        $roiTrangThem = (int) ($duLieu['so_lan_roi_trang_them'] ?? 0);
        if ($roiTrangThem > 0) {
            $baiLam->increment('so_lan_roi_trang', $roiTrangThem);
            $baiLam->refresh();
            $baiLam->loadMissing('baiKiemTra');
        }

        return response()->json([
            'ok' => true,
            'da_luu_luc' => now()->format('H:i:s'),
            'con_lai_giay' => max(0, (int) now()->diffInSeconds($this->hanNopThucTe($baiLam), false)),
            'so_lan_roi_trang' => (int) $baiLam->so_lan_roi_trang,
        ]);
    }

    /**
     * Nộp bài thi, lưu các lựa chọn cuối cùng (nếu còn hạn) và chấm điểm tự động.
     */
    public function nopBai(Request $request, BaiLam $baiLam): RedirectResponse
    {
        $this->kiemTraChuSoHuuBaiLam($request->user(), $baiLam);
        $baiLam->loadMissing('baiKiemTra.lop.hocPhan');

        if ($baiLam->baiKiemTra->chuaMo()) {
            return redirect()
                ->route('hoc-phan.chi-tiet', [
                    'slug' => $baiLam->baiKiemTra->lop->hocPhan->slug,
                    'muc' => 'bai-kiem-tra',
                ])
                ->withErrors(['chung' => $baiLam->baiKiemTra->thongDiepNgoaiGio()]);
        }

        $traLoiForm = $request->input('tra_loi', []);
        if (! is_array($traLoiForm)) {
            $traLoiForm = [];
        }

        DB::transaction(function () use ($baiLam, $traLoiForm): void {
            $banGhi = BaiLam::with(['baiKiemTra', 'chiTiets.cauHoi.luaChons'])
                ->whereKey($baiLam->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($banGhi->trang_thai !== 'dang_lam') {
                return;
            }

            $quaHan = $this->daQuaHanAnHan($banGhi);

            if (! $quaHan && $traLoiForm !== []) {
                foreach ($banGhi->chiTiets as $chiTiet) {
                    if (! array_key_exists((string) $chiTiet->id, $traLoiForm)
                        && ! array_key_exists($chiTiet->id, $traLoiForm)) {
                        continue;
                    }

                    $giaTri = $traLoiForm[$chiTiet->id] ?? $traLoiForm[(string) $chiTiet->id] ?? [];
                    $dsId = is_array($giaTri) ? $giaTri : [$giaTri];
                    $chiTiet->lua_chon_da_chon = $this->locLuaChonHopLe($chiTiet, $dsId);
                    $chiTiet->save();
                }
            }

            $this->chamVaChotBaiLam($banGhi, $quaHan ? 'het_gio' : 'da_nop');
        });

        return redirect()->route('bai-kiem-tra.ket-qua', $baiLam->id);
    }

    /**
     * Hiển thị kết quả chấm điểm và đáp án chi tiết (nếu giảng viên cho phép).
     */
    public function ketQua(Request $request, BaiLam $baiLam): View|RedirectResponse
    {
        $baiLam->load(['baiKiemTra.lop.hocPhan', 'chiTiets.cauHoi.luaChons', 'sinhVien']);
        $user = $request->user();

        $laChuSoHuu = $baiLam->sinh_vien_id === $user->id;
        $laGiangVienHoacAdmin = $user->laQuanTri()
            || ($user->laGiangVien() && $baiLam->baiKiemTra->giang_vien_id === $user->id);

        abort_unless($laChuSoHuu || $laGiangVienHoacAdmin, 403, 'Bạn không có quyền xem kết quả bài làm này.');

        if ($baiLam->trang_thai === 'dang_lam') {
            if ($baiLam->baiKiemTra->chuaMo()) {
                return redirect()
                    ->route('hoc-phan.chi-tiet', [
                        'slug' => $baiLam->baiKiemTra->lop->hocPhan->slug,
                        'muc' => 'bai-kiem-tra',
                    ])
                    ->withErrors(['chung' => $baiLam->baiKiemTra->thongDiepNgoaiGio()]);
            }

            if (! $this->chotNgayNeuHetThoiGian($baiLam)) {
                return redirect()->route('bai-kiem-tra.lam-bai', $baiLam->id);
            }
            $baiLam->refresh();
            $baiLam->load('chiTiets.cauHoi.luaChons');
        }

        $coTheXemDapAn = $baiLam->baiKiemTra->cho_xem_dap_an || $laGiangVienHoacAdmin;
        $chiTietsHienThi = $coTheXemDapAn ? $this->chuanBiChiTietsHienThi($baiLam) : collect();

        return view('bai-kiem-tra.ket-qua', [
            'baiLam' => $baiLam,
            'baiKiemTra' => $baiLam->baiKiemTra,
            'hocPhan' => $baiLam->baiKiemTra->lop->hocPhan,
            'coTheXemDapAn' => $coTheXemDapAn,
            'chiTietsHienThi' => $chiTietsHienThi,
        ]);
    }

    /**
     * Kiểm tra quyền vào phòng thi: Admin, Giảng viên phụ trách, hoặc Sinh viên đã ghi danh lớp.
     */
    private function kiemTraQuyenVaoPhong(User $user, BaiKiemTra $baiKiemTra): void
    {
        $hopLe = $user->laQuanTri()
            || ($user->laGiangVien() && $baiKiemTra->giang_vien_id === $user->id)
            || $baiKiemTra->lop->sinhViens()->where('nguoi_dung.id', $user->id)->exists();

        abort_unless($hopLe, 403, 'Bạn chưa được ghi danh vào lớp học phần của bài kiểm tra này.');
    }

    /**
     * Đảm bảo chỉ chủ sở hữu bài làm mới được làm bài, lưu đáp án hoặc nộp bài.
     */
    private function kiemTraChuSoHuuBaiLam(User $user, BaiLam $baiLam): void
    {
        abort_unless($baiLam->sinh_vien_id === $user->id, 403, 'Bài làm này không thuộc tài khoản của bạn.');
    }

    /**
     * Sinh danh sách câu hỏi ngẫu nhiên đúng theo từng ô ma trận (chương x mức độ).
     */
    private function sinhDanhSachCauHoiTheoMaTran(BaiKiemTra $baiKiemTra): ?Collection
    {
        $dsCauHoi = collect();
        $daChonIds = [];

        foreach ($baiKiemTra->maTrans as $oMaTran) {
            if ($oMaTran->so_cau <= 0) {
                continue;
            }

            $cauTrongO = CauHoi::with('luaChons')
                ->where('chuong_id', $oMaTran->chuong_id)
                ->where('muc_do', $oMaTran->muc_do)
                ->when($daChonIds !== [], fn ($q) => $q->whereNotIn('id', $daChonIds))
                ->inRandomOrder()
                ->limit($oMaTran->so_cau)
                ->get();

            if ($cauTrongO->count() < $oMaTran->so_cau) {
                return null;
            }

            foreach ($cauTrongO as $ch) {
                $daChonIds[] = $ch->id;
                $dsCauHoi->push($ch);
            }
        }

        if ($dsCauHoi->isEmpty()) {
            return null;
        }

        return $baiKiemTra->xao_cau ? $dsCauHoi->shuffle() : $dsCauHoi;
    }

    /**
     * Sắp xếp lại các lựa chọn theo đúng thứ tự đã lưu cố định trong chi_tiet_bai_lam.
     */
    private function chuanBiChiTietsHienThi(BaiLam $baiLam): Collection
    {
        return $baiLam->chiTiets->map(function (ChiTietBaiLam $chiTiet): array {
            $mapLuaChon = $chiTiet->cauHoi->luaChons->keyBy('id');
            $luaChonsSapXep = collect($chiTiet->thu_tu_lua_chon ?? [])
                ->map(fn ($id) => $mapLuaChon->get((int) $id))
                ->filter()
                ->values();

            if ($luaChonsSapXep->isEmpty()) {
                $luaChonsSapXep = $chiTiet->cauHoi->luaChons;
            }

            return [
                'chi_tiet' => $chiTiet,
                'cau_hoi' => $chiTiet->cauHoi,
                'lua_chons' => $luaChonsSapXep,
                'da_chon_ids' => array_map('intval', $chiTiet->lua_chon_da_chon ?? []),
            ];
        });
    }

    /**
     * Lọc danh sách ID lựa chọn thuộc câu hỏi của chi tiết bài làm và đúng loại câu.
     *
     * @param  array<int, mixed>  $rawIds
     * @return array<int, int>
     */
    private function locLuaChonHopLe(ChiTietBaiLam $chiTiet, array $rawIds): array
    {
        $hopLeIds = array_map('intval', $chiTiet->thu_tu_lua_chon ?? []);
        $daLoc = [];

        foreach ($rawIds as $id) {
            if (! is_numeric($id)) {
                continue;
            }
            $idSo = (int) $id;
            if (in_array($idSo, $hopLeIds, true) && ! in_array($idSo, $daLoc, true)) {
                $daLoc[] = $idSo;
            }
        }

        if ($chiTiet->cauHoi->loai === 'mot_dap_an' && count($daLoc) > 1) {
            return [$daLoc[0]];
        }

        return $daLoc;
    }

    /**
     * Hạn nộp hiệu lực của bài làm: luôn lấy mốc sớm hơn giữa han_nop cá nhân và thời điểm đóng phòng thi dong_luc.
     */
    private function hanNopThucTe(BaiLam $baiLam): \Carbon\CarbonInterface
    {
        $baiLam->loadMissing('baiKiemTra');
        $dongLuc = $baiLam->baiKiemTra?->dong_luc;

        if ($dongLuc !== null && $baiLam->han_nop->greaterThan($dongLuc)) {
            return $dongLuc;
        }

        return $baiLam->han_nop;
    }

    /**
     * Kiểm tra bài làm đã vượt quá giờ đóng phòng thi hoặc quá hạn nộp cộng thời gian ân hạn hay chưa.
     */
    private function daQuaHanAnHan(BaiLam $baiLam): bool
    {
        $baiLam->loadMissing('baiKiemTra');
        if ($baiLam->baiKiemTra && $baiLam->baiKiemTra->daDong()) {
            return true;
        }

        return now()->greaterThan($baiLam->han_nop->copy()->addSeconds(self::AN_HAN_NOP_GIAY));
    }

    /**
     * Chốt ngay bài làm khi đã chạm/vượt hạn nộp thực tế hoặc phòng thi đã đóng (không cho mở trang câu hỏi sau giờ thi).
     */
    private function chotNgayNeuHetThoiGian(BaiLam $baiLam): bool
    {
        if ($baiLam->trang_thai !== 'dang_lam') {
            return false;
        }

        $baiLam->loadMissing('baiKiemTra');
        $daHetGio = ($baiLam->baiKiemTra && $baiLam->baiKiemTra->daDong())
            || now()->greaterThanOrEqualTo($this->hanNopThucTe($baiLam));

        if (! $daHetGio) {
            return false;
        }

        DB::transaction(function () use ($baiLam): void {
            $banGhi = BaiLam::with(['baiKiemTra', 'chiTiets.cauHoi.luaChons'])
                ->whereKey($baiLam->id)
                ->lockForUpdate()
                ->first();

            if ($banGhi && $banGhi->trang_thai === 'dang_lam') {
                $hetGio = ($banGhi->baiKiemTra && $banGhi->baiKiemTra->daDong())
                    || now()->greaterThanOrEqualTo($this->hanNopThucTe($banGhi));
                if ($hetGio) {
                    $this->chamVaChotBaiLam($banGhi, 'het_gio');
                }
            }
        });

        $baiLam->refresh();

        return $baiLam->trang_thai !== 'dang_lam';
    }

    /**
     * Tự động chấm và chốt bài làm nếu đã quá hạn nộp.
     */
    private function tuDongChotNeuHetGio(BaiLam $baiLam): bool
    {
        if ($baiLam->trang_thai !== 'dang_lam' || ! $this->daQuaHanAnHan($baiLam)) {
            return false;
        }

        DB::transaction(function () use ($baiLam): void {
            $banGhi = BaiLam::with(['baiKiemTra', 'chiTiets.cauHoi.luaChons'])
                ->whereKey($baiLam->id)
                ->lockForUpdate()
                ->first();

            if ($banGhi && $banGhi->trang_thai === 'dang_lam' && $this->daQuaHanAnHan($banGhi)) {
                $this->chamVaChotBaiLam($banGhi, 'het_gio');
            }
        });

        $baiLam->refresh();

        return true;
    }

    /**
     * Chấm từng câu (cả 1 đáp án và nhiều đáp án) và cập nhật điểm thang 10 cho bài làm.
     */
    private function chamVaChotBaiLam(BaiLam $baiLam, string $trangThaiMoi): void
    {
        $baiLam->loadMissing('chiTiets.cauHoi.luaChons');

        $soCauDung = 0;
        $tongSoCau = $baiLam->chiTiets->count();

        foreach ($baiLam->chiTiets as $chiTiet) {
            $dapAnDung = $chiTiet->cauHoi->luaChons
                ->where('la_dap_an', true)
                ->pluck('id')
                ->map(fn ($id) => (int) $id)
                ->sort()
                ->values()
                ->all();

            $daChon = collect($chiTiet->lua_chon_da_chon ?? [])
                ->map(fn ($id) => (int) $id)
                ->unique()
                ->sort()
                ->values()
                ->all();

            $laDung = $dapAnDung !== [] && $daChon === $dapAnDung;
            if ($laDung) {
                $soCauDung++;
            }

            $chiTiet->dung = $laDung;
            $chiTiet->save();
        }

        $diem = $tongSoCau > 0 ? round(($soCauDung / $tongSoCau) * 10, 2) : 0.0;

        $baiLam->trang_thai = $trangThaiMoi;
        $baiLam->nop_luc = now();
        $baiLam->so_cau_dung = $soCauDung;
        $baiLam->tong_so_cau = $tongSoCau;
        $baiLam->diem = $diem;
        $baiLam->save();
    }
}
