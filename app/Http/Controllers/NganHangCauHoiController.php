<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\QuyenGiangDay;
use App\Models\CauHoi;
use App\Models\ChiTietBaiLam;
use App\Models\Chuong;
use App\Models\HocPhan;
use App\Models\LuaChon;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class NganHangCauHoiController extends Controller
{
    use QuyenGiangDay;
    /**
     * Hiển thị danh sách ngân hàng câu hỏi kèm bộ lọc và form nhập CSV.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $dsHocPhan = $this->layHocPhanDuocQuyen($user);
        $dsChuongIds = $dsHocPhan->flatMap->chuongs->pluck('id');

        $hocPhanId = $request->query('hoc_phan_id');
        $chuongId = $request->query('chuong_id');
        $mucDo = is_string($request->query('muc_do')) ? trim($request->query('muc_do')) : '';
        $loai = is_string($request->query('loai')) ? trim($request->query('loai')) : '';
        $tuKhoa = is_string($request->query('q')) ? trim($request->query('q')) : '';
        $sapXepRaw = is_string($request->query('sap_xep')) ? trim($request->query('sap_xep')) : 'moi_nhat';
        $dsSapXepHopLe = ['moi_nhat', 'cu_nhat', 'muc_do_tang', 'muc_do_giam'];
        $sapXep = in_array($sapXepRaw, $dsSapXepHopLe, true) ? $sapXepRaw : 'moi_nhat';

        $query = CauHoi::with(['chuong.hocPhan', 'luaChons'])
            ->whereIn('chuong_id', $dsChuongIds);

        if (is_numeric($hocPhanId)) {
            $hp = $dsHocPhan->firstWhere('id', (int) $hocPhanId);
            if ($hp !== null) {
                $query->whereIn('chuong_id', $hp->chuongs->pluck('id'));
            }
        }

        if (is_numeric($chuongId) && $dsChuongIds->contains((int) $chuongId)) {
            $query->where('chuong_id', (int) $chuongId);
        }

        if (in_array($mucDo, ['nhan_biet', 'thong_hieu', 'van_dung'], true)) {
            $query->where('muc_do', $mucDo);
        }

        if (in_array($loai, ['mot_dap_an', 'nhieu_dap_an'], true)) {
            $query->where('loai', $loai);
        }

        if ($tuKhoa !== '') {
            $kim = HocPhan::chuanHoaTimKiem($tuKhoa);
            if ($kim !== '') {
                $idsKhop = (clone $query)
                    ->select(['id', 'noi_dung'])
                    ->get()
                    ->filter(fn (CauHoi $ch): bool => str_contains(HocPhan::chuanHoaTimKiem((string) $ch->noi_dung), $kim))
                    ->pluck('id');

                $query->whereIn('id', $idsKhop);
            }
        }

        match ($sapXep) {
            'cu_nhat' => $query->orderBy('id'),
            'muc_do_tang' => $query
                ->orderByRaw("CASE muc_do WHEN 'nhan_biet' THEN 1 WHEN 'thong_hieu' THEN 2 WHEN 'van_dung' THEN 3 ELSE 4 END ASC")
                ->orderByDesc('id'),
            'muc_do_giam' => $query
                ->orderByRaw("CASE muc_do WHEN 'van_dung' THEN 1 WHEN 'thong_hieu' THEN 2 WHEN 'nhan_biet' THEN 3 ELSE 4 END ASC")
                ->orderByDesc('id'),
            default => $query->orderByDesc('id'),
        };

        $dsCauHoi = $query->paginate(12)->withQueryString();

        return view('giang-vien.cau-hoi.index', [
            'dsHocPhan' => $dsHocPhan,
            'dsCauHoi' => $dsCauHoi,
            'boLoc' => [
                'hoc_phan_id' => is_numeric($hocPhanId) ? (int) $hocPhanId : null,
                'chuong_id' => is_numeric($chuongId) ? (int) $chuongId : null,
                'muc_do' => $mucDo,
                'loai' => $loai,
                'q' => $tuKhoa,
                'sap_xep' => $sapXep,
            ],
        ]);
    }

    /**
     * Form thêm câu hỏi mới vào ngân hàng.
     */
    public function create(Request $request): View
    {
        $dsHocPhan = $this->layHocPhanDuocQuyen($request->user());

        return view('giang-vien.cau-hoi.form', [
            'dsHocPhan' => $dsHocPhan,
            'cauHoi' => null,
            'cheDo' => 'tao',
        ]);
    }

    /**
     * Lưu câu hỏi mới và danh sách phương án lựa chọn.
     */
    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        $duLieu = $this->xacThucCauHoi($request, $user);

        if (isset($duLieu['loi'])) {
            return back()->withInput()->withErrors($duLieu['loi']);
        }

        DB::transaction(function () use ($user, $duLieu): void {
            $cauHoi = CauHoi::create([
                'chuong_id' => $duLieu['chuong_id'],
                'giang_vien_id' => $user->id,
                'loai' => $duLieu['loai'],
                'muc_do' => $duLieu['muc_do'],
                'noi_dung' => $duLieu['noi_dung'],
                'giai_thich' => $duLieu['giai_thich'],
            ]);

            foreach ($duLieu['lua_chons'] as $idx => $lc) {
                LuaChon::create([
                    'cau_hoi_id' => $cauHoi->id,
                    'noi_dung' => $lc['noi_dung'],
                    'la_dap_an' => $lc['la_dap_an'],
                    'thu_tu' => $idx + 1,
                ]);
            }
        });

        return redirect()
            ->route('giang-vien.cau-hoi.index')
            ->with('thong_bao', 'Đã thêm câu hỏi mới vào ngân hàng thành công.');
    }

    /**
     * Form chỉnh sửa câu hỏi hiện có.
     */
    public function edit(Request $request, CauHoi $cauHoi): View
    {
        $user = $request->user();
        $this->kiemTraQuyenCauHoi($user, $cauHoi);
        $cauHoi->load(['chuong', 'luaChons']);

        return view('giang-vien.cau-hoi.form', [
            'dsHocPhan' => $this->layHocPhanDuocQuyen($user),
            'cauHoi' => $cauHoi,
            'cheDo' => 'sua',
        ]);
    }

    /**
     * Cập nhật câu hỏi (giữ toàn vẹn nếu câu hỏi đã xuất hiện trong bài làm sinh viên).
     */
    public function update(Request $request, CauHoi $cauHoi): RedirectResponse
    {
        $user = $request->user();
        $this->kiemTraQuyenCauHoi($user, $cauHoi);

        $duLieu = $this->xacThucCauHoi($request, $user);
        if (isset($duLieu['loi'])) {
            return back()->withInput()->withErrors($duLieu['loi']);
        }

        DB::transaction(function () use ($cauHoi, $duLieu): void {
            $cauHoi->load('luaChons');
            $cauHoi->update([
                'chuong_id' => $duLieu['chuong_id'],
                'loai' => $duLieu['loai'],
                'muc_do' => $duLieu['muc_do'],
                'noi_dung' => $duLieu['noi_dung'],
                'giai_thich' => $duLieu['giai_thich'],
            ]);

            $daSuDung = ChiTietBaiLam::where('cau_hoi_id', $cauHoi->id)->exists();
            $luaChonsCu = $cauHoi->luaChons->values();

            if (! $daSuDung) {
                $cauHoi->luaChons()->delete();
                foreach ($duLieu['lua_chons'] as $idx => $lc) {
                    LuaChon::create([
                        'cau_hoi_id' => $cauHoi->id,
                        'noi_dung' => $lc['noi_dung'],
                        'la_dap_an' => $lc['la_dap_an'],
                        'thu_tu' => $idx + 1,
                    ]);
                }

                return;
            }

            // Nếu đã có sinh viên làm câu này, cập nhật tại chỗ các lựa chọn cũ để không hỏng JSON thu_tu_lua_chon
            foreach ($duLieu['lua_chons'] as $idx => $lc) {
                $banCu = $luaChonsCu->get($idx);
                if ($banCu !== null) {
                    $banCu->update([
                        'noi_dung' => $lc['noi_dung'],
                        'la_dap_an' => $lc['la_dap_an'],
                        'thu_tu' => $idx + 1,
                    ]);
                } else {
                    LuaChon::create([
                        'cau_hoi_id' => $cauHoi->id,
                        'noi_dung' => $lc['noi_dung'],
                        'la_dap_an' => $lc['la_dap_an'],
                        'thu_tu' => $idx + 1,
                    ]);
                }
            }
        });

        return redirect()
            ->route('giang-vien.cau-hoi.index')
            ->with('thong_bao', 'Đã cập nhật câu hỏi thành công.');
    }

    /**
     * Xoá câu hỏi khỏi ngân hàng nếu chưa được sử dụng trong đề thi của sinh viên.
     */
    public function destroy(Request $request, CauHoi $cauHoi): RedirectResponse
    {
        $this->kiemTraQuyenCauHoi($request->user(), $cauHoi);

        if (ChiTietBaiLam::where('cau_hoi_id', $cauHoi->id)->exists()) {
            return back()->withErrors([
                'chung' => 'Không thể xoá câu hỏi này vì đã xuất hiện trong lịch sử bài làm của sinh viên.',
            ]);
        }

        $cauHoi->delete();

        return redirect()
            ->route('giang-vien.cau-hoi.index')
            ->with('thong_bao', 'Đã xoá câu hỏi khỏi ngân hàng.');
    }

    /**
     * Tải xuống tệp CSV mẫu đúng định dạng UTF-8 BOM để nhập hàng loạt.
     */
    public function mauCsv(): StreamedResponse
    {
        return response()->streamDownload(function (): void {
            $out = fopen('php://output', 'w');
            if ($out === false) {
                return;
            }

            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, [
                'ma_hp',
                'thu_tu_chuong',
                'loai',
                'muc_do',
                'noi_dung',
                'lua_chon_a',
                'lua_chon_b',
                'lua_chon_c',
                'lua_chon_d',
                'dap_an',
                'giai_thich',
            ]);

            fputcsv($out, [
                'IT104',
                '1',
                'mot_dap_an',
                'nhan_biet',
                'Giao thức nào dùng để mã hóa kết nối HTTP thành HTTPS?',
                'TLS/SSL',
                'FTP',
                'Telnet',
                'SNMP',
                'A',
                'HTTPS sử dụng lớp bảo mật TLS/SSL trên giao thức HTTP.',
            ]);

            fputcsv($out, [
                'IT104',
                '2',
                'nhieu_dap_an',
                'van_dung',
                'Những biện pháp nào giúp ngăn chặn tấn công CSRF trên Laravel?',
                'Kiểm tra mã @csrf trên mọi form POST',
                'Dùng liên kết GET để xoá dữ liệu',
                'Gửi header X-CSRF-TOKEN trong request fetch',
                'Lưu mật khẩu dạng văn bản thuần',
                'A,C',
                'Cả form POST (@csrf) và fetch POST (X-CSRF-TOKEN) đều được xác thực.',
            ]);

            fclose($out);
        }, 'mau-nhap-cau-hoi.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Nhập hàng loạt câu hỏi từ tệp CSV (hỗ trợ cả dấu phẩy và chấm phẩy, tự nhận diện đáp án A-D hoặc 1-4).
     */
    public function nhapCsv(Request $request): RedirectResponse
    {
        $user = $request->user();
        $dsHocPhan = $this->layHocPhanDuocQuyen($user);
        $dsChuongIds = $dsHocPhan->flatMap->chuongs->pluck('id')->all();

        $request->validate([
            'tep_csv' => ['required', 'file', 'mimes:csv,txt', 'max:2048'],
            'chuong_mac_dinh_id' => ['nullable', 'integer', Rule::in($dsChuongIds)],
        ], [
            'tep_csv.required' => 'Vui lòng chọn tệp CSV để nhập câu hỏi.',
            'tep_csv.mimes' => 'Tệp tải lên phải có định dạng .csv hoặc .txt.',
            'tep_csv.max' => 'Kích thước tệp CSV tối đa là 2MB.',
        ]);

        $chuongMacDinh = $request->filled('chuong_mac_dinh_id')
            ? Chuong::with('hocPhan')->find((int) $request->input('chuong_mac_dinh_id'))
            : null;

        $mapChuongTheoMaHp = [];
        foreach ($dsHocPhan as $hp) {
            foreach ($hp->chuongs as $ch) {
                $mapChuongTheoMaHp[strtoupper($hp->ma_hp) . ':' . $ch->thu_tu] = $ch->id;
            }
        }

        $duongDan = $request->file('tep_csv')->getRealPath();
        if (! $duongDan || ! is_readable($duongDan)) {
            return back()->withErrors(['tep_csv' => 'Không thể đọc tệp CSV vừa tải lên.']);
        }

        $cacDongRaw = file($duongDan, FILE_IGNORE_NEW_LINES);
        if (! $cacDongRaw || count($cacDongRaw) < 2) {
            return back()->withErrors(['tep_csv' => 'Tệp CSV rỗng hoặc thiếu dòng dữ liệu bên dưới tiêu đề.']);
        }

        // Bỏ BOM UTF-8 nếu có và tự động chọn dấu phân cách ',' hoặc ';'
        $cacDongRaw[0] = preg_replace('/^\xEF\xBB\xBF/', '', $cacDongRaw[0]) ?? $cacDongRaw[0];
        $dauPhanCach = substr_count($cacDongRaw[0], ';') > substr_count($cacDongRaw[0], ',') ? ';' : ',';

        $tieuDe = array_map(
            fn ($cot) => $this->chuanHoaTenCot((string) $cot),
            str_getcsv($cacDongRaw[0], $dauPhanCach)
        );

        $cacBanGhi = [];
        $loiDong = [];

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

            $ketQuaDong = $this->phanTichDongCsv($dongMap, $mapChuongTheoMaHp, $chuongMacDinh?->id, $dsChuongIds);
            if (isset($ketQuaDong['loi'])) {
                $loiDong[] = "Dòng {$dongSo}: " . $ketQuaDong['loi'];
                if (count($loiDong) >= 8) {
                    break;
                }
                continue;
            }

            $cacBanGhi[] = $ketQuaDong;
        }

        if ($loiDong !== []) {
            return back()->withErrors(['tep_csv' => implode(' | ', $loiDong)]);
        }

        if ($cacBanGhi === []) {
            return back()->withErrors(['tep_csv' => 'Không tìm thấy câu hỏi hợp lệ nào trong tệp CSV.']);
        }

        DB::transaction(function () use ($user, $cacBanGhi): void {
            foreach ($cacBanGhi as $item) {
                $cauHoi = CauHoi::create([
                    'chuong_id' => $item['chuong_id'],
                    'giang_vien_id' => $user->id,
                    'loai' => $item['loai'],
                    'muc_do' => $item['muc_do'],
                    'noi_dung' => $item['noi_dung'],
                    'giai_thich' => $item['giai_thich'],
                ]);

                foreach ($item['lua_chons'] as $idx => $lc) {
                    LuaChon::create([
                        'cau_hoi_id' => $cauHoi->id,
                        'noi_dung' => $lc['noi_dung'],
                        'la_dap_an' => $lc['la_dap_an'],
                        'thu_tu' => $idx + 1,
                    ]);
                }
            }
        });

        return redirect()
            ->route('giang-vien.cau-hoi.index')
            ->with('thong_bao', 'Đã nhập thành công ' . count($cacBanGhi) . ' câu hỏi từ tệp CSV.');
    }

    /**
     * Đảm bảo chỉ Quản trị viên hoặc Giảng viên sở hữu học phần/câu hỏi được sửa/xoá.
     */
    private function kiemTraQuyenCauHoi(User $user, CauHoi $cauHoi): void
    {
        if ($user->laQuanTri() || $cauHoi->giang_vien_id === $user->id) {
            return;
        }

        $chuong = $cauHoi->chuong()->with('hocPhan')->first();
        $coQuyenMon = $chuong && $chuong->hocPhan && $chuong->hocPhan->giang_vien_id === $user->id;

        abort_unless($coQuyenMon, 403, 'Bạn không có quyền chỉnh sửa câu hỏi này.');
    }

    /**
     * Kiểm tra dữ liệu form thêm/sửa câu hỏi và chuẩn hóa danh sách lựa chọn.
     *
     * @return array<string, mixed>
     */
    private function xacThucCauHoi(Request $request, User $user): array
    {
        $dsChuongIds = $this->layHocPhanDuocQuyen($user)->flatMap->chuongs->pluck('id')->all();

        $duLieu = $request->validate([
            'chuong_id' => ['required', 'integer', Rule::in($dsChuongIds)],
            'loai' => ['required', Rule::in(['mot_dap_an', 'nhieu_dap_an'])],
            'muc_do' => ['required', Rule::in(['nhan_biet', 'thong_hieu', 'van_dung'])],
            'noi_dung' => ['required', 'string', 'min:5', 'max:2000'],
            'giai_thich' => ['nullable', 'string', 'max:1000'],
            'lua_chon' => ['required', 'array', 'min:2', 'max:6'],
            'lua_chon.*' => ['nullable', 'string', 'max:500'],
            'dap_an' => ['required', 'array', 'min:1'],
            'dap_an.*' => ['integer'],
        ], [
            'chuong_id.required' => 'Vui lòng chọn chương cho câu hỏi.',
            'noi_dung.required' => 'Vui lòng nhập nội dung câu hỏi.',
            'noi_dung.min' => 'Nội dung câu hỏi cần ít nhất 5 ký tự.',
            'dap_an.required' => 'Vui lòng đánh dấu ít nhất một đáp án đúng.',
        ]);

        $dsChiSoDung = array_map('intval', $duLieu['dap_an']);
        $luaChons = [];
        $soDapAnDung = 0;

        foreach ($duLieu['lua_chon'] as $idx => $text) {
            $noiDungLc = trim((string) $text);
            if ($noiDungLc === '') {
                continue;
            }
            $laDapAn = in_array((int) $idx, $dsChiSoDung, true);
            if ($laDapAn) {
                $soDapAnDung++;
            }
            $luaChons[] = [
                'noi_dung' => $noiDungLc,
                'la_dap_an' => $laDapAn,
            ];
        }

        if (count($luaChons) < 2) {
            return ['loi' => ['lua_chon' => 'Cần nhập ít nhất 2 phương án trả lời không rỗng.']];
        }

        if ($duLieu['loai'] === 'mot_dap_an' && $soDapAnDung !== 1) {
            return ['loi' => ['dap_an' => 'Câu hỏi 1 đáp án phải chọn đúng 1 phương án đúng.']];
        }

        if ($soDapAnDung < 1) {
            return ['loi' => ['dap_an' => 'Vui lòng chọn ít nhất 1 phương án đúng trong các phương án đã nhập.']];
        }

        return [
            'chuong_id' => (int) $duLieu['chuong_id'],
            'loai' => $duLieu['loai'],
            'muc_do' => $duLieu['muc_do'],
            'noi_dung' => trim($duLieu['noi_dung']),
            'giai_thich' => filled($duLieu['giai_thich'] ?? null) ? trim((string) $duLieu['giai_thich']) : null,
            'lua_chons' => $luaChons,
        ];
    }

    /**
     * Chuẩn hóa tên cột CSV để chấp nhận linh hoạt hoa/thường và khoảng trắng.
     */
    private function chuanHoaTenCot(string $ten): string
    {
        return trim(mb_strtolower($ten, 'UTF-8'));
    }

    /**
     * Phân tích một dòng CSV thành cấu trúc câu hỏi + phương án hợp lệ.
     *
     * @param  array<string, string>  $dong
     * @param  array<string, int>  $mapChuongTheoMaHp
     * @param  array<int, int>  $dsChuongIds
     * @return array<string, mixed>
     */
    private function phanTichDongCsv(
        array $dong,
        array $mapChuongTheoMaHp,
        ?int $chuongMacDinhId,
        array $dsChuongIds
    ): array {
        $chuongId = null;

        if (! empty($dong['chuong_id']) && is_numeric($dong['chuong_id'])) {
            $idNhap = (int) $dong['chuong_id'];
            if (in_array($idNhap, $dsChuongIds, true)) {
                $chuongId = $idNhap;
            }
        } elseif (! empty($dong['ma_hp']) && ! empty($dong['thu_tu_chuong'])) {
            $khoa = strtoupper($dong['ma_hp']) . ':' . (int) $dong['thu_tu_chuong'];
            $chuongId = $mapChuongTheoMaHp[$khoa] ?? null;
        } elseif ($chuongMacDinhId !== null) {
            $chuongId = $chuongMacDinhId;
        }

        if ($chuongId === null) {
            return ['loi' => 'Không xác định được chương hợp lệ (kiểm tra ma_hp & thu_tu_chuong hoặc chọn chương mặc định).'];
        }

        $loaiRaw = mb_strtolower($dong['loai'] ?? 'mot_dap_an', 'UTF-8');
        $loai = match ($loaiRaw) {
            'nhieu_dap_an', 'nhiều đáp án', 'multi', 'multiple', '2' => 'nhieu_dap_an',
            'mot_dap_an', 'một đáp án', 'single', '1', '' => 'mot_dap_an',
            default => '',
        };
        if ($loai === '') {
            return ['loi' => 'Loại câu phải là mot_dap_an hoặc nhieu_dap_an.'];
        }

        $mucDoRaw = mb_strtolower($dong['muc_do'] ?? 'nhan_biet', 'UTF-8');
        $mucDo = match ($mucDoRaw) {
            'nhan_biet', 'nhận biết', 'nb' => 'nhan_biet',
            'thong_hieu', 'thông hiểu', 'th' => 'thong_hieu',
            'van_dung', 'vận dụng', 'vd' => 'van_dung',
            default => '',
        };
        if ($mucDo === '') {
            return ['loi' => 'Mức độ phải là nhan_biet, thong_hieu hoặc van_dung.'];
        }

        $noiDung = trim($dong['noi_dung'] ?? '');
        if ($noiDung === '') {
            return ['loi' => 'Thiếu nội dung câu hỏi.'];
        }

        $cacCotLuaChon = [
            $dong['lua_chon_a'] ?? $dong['lua_chon_1'] ?? '',
            $dong['lua_chon_b'] ?? $dong['lua_chon_2'] ?? '',
            $dong['lua_chon_c'] ?? $dong['lua_chon_3'] ?? '',
            $dong['lua_chon_d'] ?? $dong['lua_chon_4'] ?? '',
            $dong['lua_chon_e'] ?? $dong['lua_chon_5'] ?? '',
            $dong['lua_chon_f'] ?? $dong['lua_chon_6'] ?? '',
        ];

        $textLuaChons = [];
        foreach ($cacCotLuaChon as $val) {
            $t = trim($val);
            if ($t !== '') {
                $textLuaChons[] = $t;
            }
        }

        if (count($textLuaChons) < 2) {
            return ['loi' => 'Cần có ít nhất 2 phương án (lua_chon_a, lua_chon_b...).'];
        }

        $dapAnRaw = strtoupper(trim($dong['dap_an'] ?? ''));
        if ($dapAnRaw === '') {
            return ['loi' => 'Thiếu cột dap_an (ví dụ: A hoặc A,C hoặc 1,3).'];
        }

        $kyTuSangChiSo = ['A' => 0, 'B' => 1, 'C' => 2, 'D' => 3, 'E' => 4, 'F' => 5];
        $chiSoDung = [];
        foreach (preg_split('/[\s,;\/|]+/', $dapAnRaw, -1, PREG_SPLIT_NO_EMPTY) ?: [] as $token) {
            if (isset($kyTuSangChiSo[$token])) {
                $chiSoDung[] = $kyTuSangChiSo[$token];
            } elseif (is_numeric($token)) {
                $chiSoDung[] = ((int) $token) - 1;
            }
        }

        $chiSoDung = array_values(array_unique(array_filter(
            $chiSoDung,
            fn ($idx) => $idx >= 0 && $idx < count($textLuaChons)
        )));

        if ($chiSoDung === []) {
            return ['loi' => 'Đáp án "' . $dapAnRaw . '" không khớp với các phương án đã nhập.'];
        }

        if ($loai === 'mot_dap_an' && count($chiSoDung) !== 1) {
            return ['loi' => 'Câu mot_dap_an chỉ được phép có đúng 1 đáp án đúng.'];
        }

        $luaChons = [];
        foreach ($textLuaChons as $idx => $text) {
            $luaChons[] = [
                'noi_dung' => $text,
                'la_dap_an' => in_array($idx, $chiSoDung, true),
            ];
        }

        return [
            'chuong_id' => $chuongId,
            'loai' => $loai,
            'muc_do' => $mucDo,
            'noi_dung' => $noiDung,
            'giai_thich' => filled($dong['giai_thich'] ?? null) ? trim($dong['giai_thich']) : null,
            'lua_chons' => $luaChons,
        ];
    }
}
