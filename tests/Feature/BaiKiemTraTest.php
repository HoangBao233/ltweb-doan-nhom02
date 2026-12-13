<?php

namespace Tests\Feature;

use App\Models\BaiKiemTra;
use App\Models\BaiLam;
use App\Models\HocPhan;
use App\Models\Lop;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class BaiKiemTraTest extends TestCase
{
    use RefreshDatabase;

    public function test_khach_bi_chuyen_huong_va_sinh_vien_ngoai_lop_bi_chan(): void
    {
        $this->seed(DatabaseSeeder::class);
        $baiKT = BaiKiemTra::firstOrFail();

        $this->get('/bai-kiem-tra/' . $baiKT->id)->assertRedirect('/dang-nhap');

        $svNgoaiLop = User::create([
            'ma_so' => 'SV999',
            'ho_ten' => 'Sinh viên Ngoài Lớp',
            'email' => 'ngoailop@ued.vn',
            'mat_khau' => 'matkhau123',
            'vai_tro' => 'sinh_vien',
            'hoat_dong' => true,
        ]);

        $this->actingAs($svNgoaiLop)
            ->get('/bai-kiem-tra/' . $baiKT->id)
            ->assertStatus(403);
    }

    public function test_nhap_sai_mat_khau_phong_khong_tao_attempt_nhap_dung_sinh_de_co_dinh(): void
    {
        $this->seed(DatabaseSeeder::class);
        $baiKT = BaiKiemTra::firstOrFail();
        $tan = User::where('email', 'tan@ued.vn')->firstOrFail();
        $soBaiLamBanDau = BaiLam::where('bai_kiem_tra_id', $baiKT->id)
            ->where('sinh_vien_id', $tan->id)
            ->count();

        $this->actingAs($tan)
            ->get('/bai-kiem-tra/' . $baiKT->id)
            ->assertStatus(200)
            ->assertSee('Thời gian mở:')
            ->assertSee('Thời gian đóng:')
            ->assertSee('Thời gian làm bài:')
            ->assertSee('Mật khẩu')
            ->assertSee('Bắt đầu làm bài')
            ->assertDontSee('Tham gia làm bài (Attempt)');

        $this->actingAs($tan)
            ->from('/bai-kiem-tra/' . $baiKT->id)
            ->post('/bai-kiem-tra/' . $baiKT->id . '/bat-dau', [
                'mat_khau_phong' => 'SAI-MAT-KHAU',
            ])
            ->assertRedirect('/bai-kiem-tra/' . $baiKT->id)
            ->assertSessionHasErrors('mat_khau_phong');

        $this->assertSame(
            $soBaiLamBanDau,
            BaiLam::where('bai_kiem_tra_id', $baiKT->id)->where('sinh_vien_id', $tan->id)->count()
        );

        $resBatDau = $this->actingAs($tan)
            ->post('/bai-kiem-tra/' . $baiKT->id . '/bat-dau', [
                'mat_khau_phong' => 'ATTT2026',
            ]);

        $baiLam = BaiLam::where('bai_kiem_tra_id', $baiKT->id)
            ->where('sinh_vien_id', $tan->id)
            ->orderByDesc('id')
            ->firstOrFail();
        $resBatDau->assertRedirect('/bai-lam/' . $baiLam->id);

        $this->assertSame('dang_lam', $baiLam->trang_thai);
        $this->assertSame($soBaiLamBanDau + 1, $baiLam->lan_thu);
        $this->assertCount(3, $baiLam->chiTiets);

        $thuTuLanMot = $baiLam->chiTiets->pluck('thu_tu_lua_chon', 'cau_hoi_id')->all();

        $this->actingAs($tan)
            ->get('/bai-lam/' . $baiLam->id)
            ->assertStatus(200)
            ->assertSee('Bảng câu hỏi');

        $baiLam->refresh();
        $thuTuLanHai = $baiLam->chiTiets->pluck('thu_tu_lua_chon', 'cau_hoi_id')->all();
        $this->assertSame($thuTuLanMot, $thuTuLanHai);
    }

    public function test_tu_luu_nop_bai_cham_diem_chinh_xac_va_chong_truy_cap_cheo(): void
    {
        $this->seed(DatabaseSeeder::class);
        $baiKT = BaiKiemTra::firstOrFail();
        $tan = User::where('email', 'tan@ued.vn')->firstOrFail();
        $lan = User::where('email', 'lan@ued.vn')->firstOrFail();

        $this->actingAs($tan)->post('/bai-kiem-tra/' . $baiKT->id . '/bat-dau', [
            'mat_khau_phong' => 'ATTT2026',
        ]);

        $baiLam = BaiLam::with('chiTiets.cauHoi.luaChons')
            ->where('bai_kiem_tra_id', $baiKT->id)
            ->where('sinh_vien_id', $tan->id)
            ->orderByDesc('id')
            ->firstOrFail();

        $this->actingAs($tan)
            ->get('/bai-lam/' . $baiLam->id)
            ->assertStatus(200)
            ->assertSee('katex/katex.min.css', false)
            ->assertSee('js/cong-thuc-toan.js', false);

        // Sinh viên khác không thể lưu hoặc nộp bài của bạn
        $this->actingAs($lan)
            ->postJson('/bai-lam/' . $baiLam->id . '/luu-dap-an', [
                'chi_tiet_id' => $baiLam->chiTiets->first()->id,
                'lua_chon_ids' => [],
            ])
            ->assertStatus(403);

        // Chọn đúng tất cả câu qua endpoint autosave
        foreach ($baiLam->chiTiets as $idx => $chiTiet) {
            $dungIds = $chiTiet->cauHoi->luaChons
                ->where('la_dap_an', true)
                ->pluck('id')
                ->all();

            $this->actingAs($tan)
                ->postJson('/bai-lam/' . $baiLam->id . '/luu-dap-an', [
                    'chi_tiet_id' => $chiTiet->id,
                    'lua_chon_ids' => $dungIds,
                    'so_lan_roi_trang_them' => $idx === 0 ? 1 : 0,
                ])
                ->assertStatus(200)
                ->assertJson(['ok' => true]);
        }

        $resNop = $this->actingAs($tan)
            ->post('/bai-lam/' . $baiLam->id . '/nop-bai');
        $resNop->assertRedirect('/bai-lam/' . $baiLam->id . '/ket-qua');

        $baiLam->refresh();
        $this->assertSame('da_nop', $baiLam->trang_thai);
        $this->assertSame(3, $baiLam->so_cau_dung);
        $this->assertSame('10.00', $baiLam->diem);
        $this->assertSame(1, $baiLam->so_lan_roi_trang);

        $this->actingAs($tan)
            ->get('/bai-lam/' . $baiLam->id . '/ket-qua')
            ->assertStatus(200)
            ->assertSee('10.00')
            ->assertSee('Chính xác');

        $this->actingAs($tan)
            ->get('/hoc-phan/an-toan-thong-tin?muc=diem-so')
            ->assertStatus(200)
            ->assertSee('Kiểm tra giữa kỳ - An toàn ứng dụng Web')
            ->assertSee('10.00')
            ->assertSee('3 / 3')
            ->assertSee('Xem kết quả');
    }

    public function test_qua_han_nop_tu_dong_chot_het_gio(): void
    {
        $this->seed(DatabaseSeeder::class);
        $baiKT = BaiKiemTra::firstOrFail();
        $tan = User::where('email', 'tan@ued.vn')->firstOrFail();

        $this->actingAs($tan)->post('/bai-kiem-tra/' . $baiKT->id . '/bat-dau', [
            'mat_khau_phong' => 'ATTT2026',
        ]);

        $baiLam = BaiLam::where('bai_kiem_tra_id', $baiKT->id)
            ->where('sinh_vien_id', $tan->id)
            ->orderByDesc('id')
            ->firstOrFail();

        DB::table('bai_lam')
            ->where('id', $baiLam->id)
            ->update(['han_nop' => now()->subSeconds(45)]);

        $this->actingAs($tan)
            ->postJson('/bai-lam/' . $baiLam->id . '/luu-dap-an', [
                'chi_tiet_id' => $baiLam->chiTiets->first()->id,
                'lua_chon_ids' => [],
            ])
            ->assertStatus(409)
            ->assertJson(['da_het_gio' => true]);

        $baiLam->refresh();
        $this->assertSame('het_gio', $baiLam->trang_thai);
        $this->assertSame('0.00', $baiLam->diem);
    }

    public function test_trang_hoc_phan_co_nut_vao_phong_thi(): void
    {
        $this->seed(DatabaseSeeder::class);
        $hp = HocPhan::where('slug', 'an-toan-thong-tin')->firstOrFail();

        $this->get('/hoc-phan/' . $hp->slug . '?muc=bai-kiem-tra')
            ->assertStatus(200)
            ->assertSee('Vào phòng thi')
            ->assertDontSee('Yêu cầu mật khẩu')
            ->assertDontSee('Đề sinh theo ma trận');
    }

    public function test_trang_chu_va_hoc_phan_chi_hien_lop_duoc_phan_quyen(): void
    {
        $this->seed(DatabaseSeeder::class);
        $bao = User::where('email', 'bao@ued.vn')->firstOrFail();
        $tan = User::where('email', 'tan@ued.vn')->firstOrFail();
        $gv = User::where('email', 'gv@ued.vn')->firstOrFail();
        $admin = User::where('email', 'admin@ued.vn')->firstOrFail();

        $hpATTT = HocPhan::where('slug', 'an-toan-thong-tin')->firstOrFail();
        $lopKhac = Lop::create([
            'hoc_phan_id' => $hpATTT->id,
            'giang_vien_id' => $gv->id,
            'ma_lop' => '261IT10499',
            'ten_lop' => 'An toàn thông tin - Nhóm 99',
            'hoc_ky' => 'HK1',
            'nam_hoc' => '2026-2027',
        ]);
        BaiKiemTra::create([
            'lop_id' => $lopKhac->id,
            'giang_vien_id' => $gv->id,
            'tieu_de' => 'Kiểm tra riêng Nhóm 99',
            'thoi_gian_phut' => 20,
            'mo_luc' => now()->subHour(),
            'dong_luc' => now()->addDays(7),
            'so_lan_toi_da' => 1,
        ]);

        $svChuaCoLop = User::create([
            'ma_so' => 'SV_TRONG',
            'ten_tai_khoan' => 'sv_trong',
            'ho_ten' => 'Sinh viên Chưa Có Lớp',
            'email' => 'svtrong@ued.vn',
            'mat_khau' => 'matkhau123',
            'vai_tro' => 'sinh_vien',
            'hoat_dong' => true,
        ]);

        // Trang chủ: Bảo chỉ có lớp IT104 -> thấy 1 học phần; Tấn có IT104 + IT106 -> thấy 2 học phần
        $this->actingAs($bao)
            ->get('/')
            ->assertStatus(200)
            ->assertSee('1 học phần')
            ->assertSee('An toàn thông tin')
            ->assertSee('An toàn thông tin - Nhóm 02')
            ->assertDontSee('Hệ quản trị CSDL')
            ->assertDontSee('Kiến trúc máy tính');

        $this->actingAs($tan)
            ->get('/')
            ->assertStatus(200)
            ->assertSee('2 học phần')
            ->assertSee('An toàn thông tin')
            ->assertSee('Hệ quản trị CSDL')
            ->assertDontSee('Kiến trúc máy tính');

        // Sinh viên chưa phân lớp nào -> Trang chủ báo chưa có lớp, không xem được môn
        $this->actingAs($svChuaCoLop)
            ->get('/')
            ->assertStatus(200)
            ->assertSee('0 học phần')
            ->assertSee('Bạn chưa được phân vào lớp học phần nào');

        // Quản trị viên xem đủ cả 10 học phần
        $this->actingAs($admin)
            ->get('/')
            ->assertStatus(200)
            ->assertSee('10 học phần');

        // Vào trang môn học: Bảo chỉ thấy bài thi của lớp mình (Nhóm 02), KHÔNG thấy bài thi của Nhóm 99
        $this->actingAs($bao)
            ->get('/hoc-phan/an-toan-thong-tin')
            ->assertStatus(200)
            ->assertSee('An toàn thông tin - Nhóm 02')
            ->assertSee('Kiểm tra giữa kỳ - An toàn ứng dụng Web')
            ->assertDontSee('Kiểm tra riêng Nhóm 99');

        // Sinh viên không thuộc lớp của môn khác bị chặn 403 cả trang môn lẫn trang tài liệu
        $this->actingAs($bao)
            ->get('/hoc-phan/he-quan-tri-csdl')
            ->assertStatus(403);
        $this->actingAs($bao)
            ->get('/hoc-phan/he-quan-tri-csdl/tai-lieu/chuong-1')
            ->assertStatus(403);
        $this->actingAs($svChuaCoLop)
            ->get('/hoc-phan/an-toan-thong-tin')
            ->assertStatus(403);
    }

    public function test_chi_duoc_vao_bai_thi_trong_khung_thoi_gian_thi_va_chan_truoc_sau(): void
    {
        $this->seed(DatabaseSeeder::class);
        $baiKT = BaiKiemTra::firstOrFail();
        $tan = User::where('email', 'tan@ued.vn')->firstOrFail();
        $soBaiLamBanDau = BaiLam::where('bai_kiem_tra_id', $baiKT->id)
            ->where('sinh_vien_id', $tan->id)
            ->count();

        // 1. TRƯỚC THỜI GIAN THI: không hiện nút Vào phòng thi cho bài này, chặn cả GET phòng thi lẫn POST bắt đầu
        $baiKT->update([
            'mo_luc' => now()->addHours(2),
            'dong_luc' => now()->addHours(3),
        ]);

        $this->actingAs($tan)
            ->get('/hoc-phan/an-toan-thong-tin?muc=bai-kiem-tra')
            ->assertStatus(200)
            ->assertSee('Chưa đến giờ thi')
            ->assertDontSee('/bai-kiem-tra/' . $baiKT->id . '"', false);

        $this->actingAs($tan)
            ->get('/bai-kiem-tra/' . $baiKT->id)
            ->assertRedirect('/hoc-phan/an-toan-thong-tin?muc=bai-kiem-tra')
            ->assertSessionHasErrors('chung');

        $this->actingAs($tan)
            ->post('/bai-kiem-tra/' . $baiKT->id . '/bat-dau', [
                'mat_khau_phong' => 'ATTT2026',
            ])
            ->assertRedirect('/hoc-phan/an-toan-thong-tin?muc=bai-kiem-tra')
            ->assertSessionHasErrors('chung');

        $this->assertSame(
            $soBaiLamBanDau,
            BaiLam::where('bai_kiem_tra_id', $baiKT->id)->where('sinh_vien_id', $tan->id)->count()
        );

        // 2. TRONG THỜI GIAN THI: vào được phòng thi và bắt đầu làm bài bình thường
        $baiKT->update([
            'mo_luc' => now()->subMinutes(10),
            'dong_luc' => now()->addMinutes(40),
        ]);

        $this->actingAs($tan)
            ->get('/bai-kiem-tra/' . $baiKT->id)
            ->assertStatus(200)
            ->assertSee('Bắt đầu làm bài');

        $phanHoiBatDau = $this->actingAs($tan)
            ->post('/bai-kiem-tra/' . $baiKT->id . '/bat-dau', [
                'mat_khau_phong' => 'ATTT2026',
            ]);

        $baiLam = BaiLam::where('bai_kiem_tra_id', $baiKT->id)
            ->where('sinh_vien_id', $tan->id)
            ->orderByDesc('id')
            ->firstOrFail();

        $phanHoiBatDau->assertRedirect('/bai-lam/' . $baiLam->id);
        $this->actingAs($tan)
            ->get('/bai-lam/' . $baiLam->id)
            ->assertStatus(200)
            ->assertSee('Bảng câu hỏi');

        // 3. SAU THỜI GIAN THI: kể cả khi bài làm cũ vẫn còn trạng thái dang_lam, lập tức tự chốt hết giờ và chặn vào phòng thi
        $baiKT->update([
            'mo_luc' => now()->subHours(3),
            'dong_luc' => now()->subMinute(),
        ]);

        $this->actingAs($tan)
            ->get('/bai-lam/' . $baiLam->id)
            ->assertRedirect('/bai-lam/' . $baiLam->id . '/ket-qua');

        $this->assertSame('het_gio', $baiLam->fresh()->trang_thai);

        $this->actingAs($tan)
            ->get('/bai-kiem-tra/' . $baiKT->id)
            ->assertRedirect('/hoc-phan/an-toan-thong-tin?muc=bai-kiem-tra')
            ->assertSessionHasErrors('chung');

        $this->actingAs($tan)
            ->post('/bai-kiem-tra/' . $baiKT->id . '/bat-dau', [
                'mat_khau_phong' => 'ATTT2026',
            ])
            ->assertRedirect('/hoc-phan/an-toan-thong-tin?muc=bai-kiem-tra')
            ->assertSessionHasErrors('chung');

        // Sinh viên vẫn xem được kết quả bài đã làm sau khi kỳ thi kết thúc
        $this->actingAs($tan)
            ->get('/bai-lam/' . $baiLam->id . '/ket-qua')
            ->assertStatus(200);
    }
}
