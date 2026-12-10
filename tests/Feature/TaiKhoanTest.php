<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class TaiKhoanTest extends TestCase
{
    use RefreshDatabase;

    public function test_menu_tai_khoan_hien_thi_dung_theo_vai_tro_va_bo_trang_chu(): void
    {
        $this->seed(DatabaseSeeder::class);

        $sv = User::where('email', 'tan@ued.vn')->firstOrFail();
        $gv = User::where('email', 'gv@ued.vn')->firstOrFail();
        $admin = User::where('email', 'admin@ued.vn')->firstOrFail();

        $resSv = $this->actingAs($sv)->get('/');
        $resSv->assertStatus(200)
            ->assertSee('Hồ sơ')
            ->assertSee('Lịch sử làm bài')
            ->assertSee('Cài đặt')
            ->assertDontSee('Quản trị hệ thống')
            ->assertDontSee('Quản lý bài kiểm tra');

        $this->assertStringNotContainsString(
            '>Trang chủ<',
            str_replace(["\r", "\n"], '', $resSv->getContent())
        );

        $this->actingAs($gv)->get('/')
            ->assertStatus(200)
            ->assertSee('Hồ sơ')
            ->assertSee('Quản lý bài kiểm tra')
            ->assertSee('Cài đặt')
            ->assertDontSee('Quản trị hệ thống');

        $this->actingAs($admin)->get('/')
            ->assertStatus(200)
            ->assertSee('Hồ sơ')
            ->assertSee('Quản trị hệ thống')
            ->assertSee('Cài đặt');
    }

    public function test_phan_quyen_va_bo_breadcrumb_trong_cac_trang_tai_khoan(): void
    {
        $this->seed(DatabaseSeeder::class);

        $sv = User::where('email', 'tan@ued.vn')->firstOrFail();
        $gv = User::where('email', 'gv@ued.vn')->firstOrFail();
        $admin = User::where('email', 'admin@ued.vn')->firstOrFail();

        $this->get('/tai-khoan/ho-so')->assertRedirect('/dang-nhap');
        $this->get('/tai-khoan/cai-dat')->assertRedirect('/dang-nhap');

        $this->actingAs($sv)->get('/tai-khoan/ho-so')
            ->assertStatus(200)
            ->assertSee('Nguyễn Cảnh Tấn')
            ->assertDontSee('duong-dan-nhanh');

        $this->actingAs($sv)->get('/tai-khoan/lich-su-lam-bai')
            ->assertStatus(200)
            ->assertSee('Lịch sử làm bài')
            ->assertDontSee('duong-dan-nhanh');

        $this->actingAs($sv)->get('/tai-khoan/quan-ly-bai-kiem-tra')->assertStatus(403);
        $this->actingAs($sv)->get('/tai-khoan/quan-tri')->assertStatus(403);

        $this->actingAs($gv)->get('/tai-khoan/quan-ly-bai-kiem-tra')
            ->assertStatus(200)
            ->assertSee('Quản lý bài kiểm tra')
            ->assertDontSee('duong-dan-nhanh');
        $this->actingAs($gv)->get('/tai-khoan/quan-tri')->assertStatus(403);

        $this->actingAs($admin)->get('/tai-khoan/quan-tri')
            ->assertStatus(200)
            ->assertSee('Quản trị hệ thống')
            ->assertDontSee('duong-dan-nhom02')
            ->assertDontSee('duong-dan-nhanh');
    }

    public function test_cai_dat_chia_tab_rieng_va_cap_nhat_ho_so_mo_rong(): void
    {
        $this->seed(DatabaseSeeder::class);
        $sv = User::where('email', 'tan@ued.vn')->firstOrFail();

        $resMacDinh = $this->actingAs($sv)->get('/tai-khoan/cai-dat');
        $resMacDinh->assertStatus(200)
            ->assertSee('Cài đặt')
            ->assertSee('Sửa hồ sơ cá nhân')
            ->assertSee('Tên đệm và tên')
            ->assertSee('Địa chỉ thư điện tử')
            ->assertSee('Tỉnh / Thành phố')
            ->assertSee('Quốc gia')
            ->assertSee('Việt Nam')
            ->assertSee('Nhật Bản')
            ->assertSee('Thay đổi ảnh người dùng')
            ->assertSee('placeholder="Nhập họ"', false)
            ->assertSee('placeholder="Nhập tên đệm và tên"', false)
            ->assertSee('placeholder="Nhập địa chỉ thư điện tử"', false)
            ->assertSee('placeholder="Nhập Tỉnh / Thành phố"', false)
            ->assertDontSee('Số điện thoại')
            ->assertDontSee('Đơn vị / Khoa')
            ->assertDontSee('Liên kết cá nhân')
            ->assertDontSee('Dùng để nhận mã xác nhận khi quên mật khẩu hoặc thông báo học tập.')
            ->assertDontSee('Cài đặt tài khoản')
            ->assertDontSee('Quản lý tên hiển thị và bảo mật mật khẩu đăng nhập')
            ->assertDontSee('mat_khau_hien_tai');

        $this->actingAs($sv)->get('/tai-khoan/cai-dat?muc=mat-khau')
            ->assertStatus(200)
            ->assertSee('mat_khau_hien_tai')
            ->assertDontSee('ten_dem_va_ten');

        $this->actingAs($sv)->get('/tai-khoan/cai-dat?muc=thong-bao')
            ->assertStatus(200)
            ->assertSee('nhan_thong_bao_email')
            ->assertDontSee('ten_dem_va_ten');

        $dsMuiGio = config('quoc-gia.mui_gio', []);
        $hopLeIana = array_flip(\DateTimeZone::listIdentifiers());
        $cacMocUtc = [];
        foreach ($dsMuiGio as $maTz => $nhan) {
            $this->assertArrayHasKey($maTz, $hopLeIana);
            preg_match('/^\(UTC[+-]\d{2}:\d{2}\)/', $nhan, $khop);
            $this->assertNotEmpty($khop, "Múi giờ {$maTz} thiếu tiền tố (UTC±HH:MM).");
            $this->assertArrayNotHasKey($khop[0], $cacMocUtc, "Bị trùng múi giờ {$khop[0]}.");
            $cacMocUtc[$khop[0]] = true;
        }

        $anhPng1x1 = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
        $anhGia = UploadedFile::fake()->createWithContent('avatar-tan.png', $anhPng1x1);

        $this->actingAs($sv)
            ->post('/tai-khoan/cai-dat/thong-tin', [
                'ho' => 'Nguyễn',
                'ten_dem_va_ten' => 'Cảnh Tấn',
                'email_khoi_phuc' => 'tan.canh@gmail.com',
                'tinh_thanh' => 'TP. Đà Nẵng',
                'quoc_gia' => 'VN',
                'mui_gio' => 'Asia/Ho_Chi_Minh',
                'mo_ta' => 'Sinh viên năm 3 ngành CNTT.',
                'anh_dai_dien' => $anhGia,
            ])
            ->assertRedirect('/tai-khoan/cai-dat?muc=ho-so')
            ->assertSessionHas('thong_bao_thong_tin');

        $sv->refresh();
        $this->assertSame('Nguyễn', $sv->ho);
        $this->assertSame('Cảnh Tấn', $sv->ten_dem_va_ten);
        $this->assertSame('Nguyễn Cảnh Tấn', $sv->ho_ten);
        $this->assertSame('tan.canh@gmail.com', $sv->email_khoi_phuc);
        $this->assertSame('TP. Đà Nẵng', $sv->tinh_thanh);
        $this->assertSame('VN', $sv->quoc_gia);
        $this->assertSame('Sinh viên năm 3 ngành CNTT.', $sv->mo_ta);
        $this->assertNotNull($sv->anh_dai_dien);
        $this->assertFileExists(public_path($sv->anh_dai_dien));

        // Dọn ảnh test vừa tạo và kiểm tra hiển thị trên trang Hồ sơ
        $this->actingAs($sv)->get('/tai-khoan/ho-so')
            ->assertStatus(200)
            ->assertSee('tan.canh@gmail.com')
            ->assertSee('TP. Đà Nẵng')
            ->assertSee('Việt Nam')
            ->assertSee('Sinh viên năm 3 ngành CNTT.');

        File::delete(public_path($sv->anh_dai_dien));
    }

    public function test_doi_mat_khau_va_luu_tuy_chon_thong_bao(): void
    {
        $this->seed(DatabaseSeeder::class);
        $sv = User::where('email', 'tan@ued.vn')->firstOrFail();

        $this->actingAs($sv)
            ->post('/tai-khoan/cai-dat/mat-khau', [
                'mat_khau_hien_tai' => 'mat-khau-sai',
                'mat_khau_moi' => 'MatKhauMoi2026',
                'mat_khau_moi_confirmation' => 'MatKhauMoi2026',
            ])
            ->assertRedirect('/tai-khoan/cai-dat?muc=mat-khau')
            ->assertSessionHasErrors('mat_khau_hien_tai');

        $this->actingAs($sv)
            ->post('/tai-khoan/cai-dat/mat-khau', [
                'mat_khau_hien_tai' => 'matkhau123',
                'mat_khau_moi' => 'MatKhauMoi2026',
                'mat_khau_moi_confirmation' => 'MatKhauMoi2026',
            ])
            ->assertRedirect('/tai-khoan/cai-dat?muc=mat-khau')
            ->assertSessionHas('thong_bao_mat_khau');

        $sv->refresh();
        $this->assertTrue(Hash::check('MatKhauMoi2026', $sv->mat_khau));

        $this->actingAs($sv)
            ->post('/tai-khoan/cai-dat/tuy-chon', [
                'nhan_thong_bao_email' => '0',
                'canh_bao_het_gio' => '1',
            ])
            ->assertRedirect('/tai-khoan/cai-dat?muc=thong-bao')
            ->assertSessionHas('thong_bao_tuy_chon');

        $sv->refresh();
        $this->assertFalse($sv->nhan_thong_bao_email);
        $this->assertTrue($sv->canh_bao_het_gio);
    }
}
