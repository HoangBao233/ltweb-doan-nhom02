<?php

namespace Tests\Feature;

use App\Models\BaiKiemTra;
use App\Models\BaiLam;
use App\Models\HocPhan;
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
}
