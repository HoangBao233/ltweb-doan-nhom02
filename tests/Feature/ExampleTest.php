<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_trang_chu_tai_thanh_cong_va_co_header_bao_mat(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('IT-EDU');
        $response->assertSee('Bạn chưa đăng nhập.');
        $response->assertDontSee('Đăng ký');
        $response->assertHeader('Content-Security-Policy');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
    }

    public function test_dang_nhap_va_dang_xuat_dung_phuong_thuc(): void
    {
        $this->seed(DatabaseSeeder::class);

        // Không có route đăng ký
        $this->get('/dang-ky')->assertStatus(404);

        // GET /dang-xuat phải trả 405
        $this->get('/dang-xuat')->assertStatus(405)->assertHeader('Allow', 'POST');

        // Đăng nhập thành công với tài khoản sinh viên Tấn
        $resLogin = $this->post('/dang-nhap', [
            'email' => 'tan@ued.vn',
            'mat_khau' => 'matkhau123',
        ]);
        $resLogin->assertRedirect('/');
        $this->assertAuthenticated();

        // Trang chủ hiển thị tên người dùng thay vì nút đăng nhập
        $this->get('/')->assertStatus(200)->assertSee('Nguyễn Cảnh Tấn');

        // Đăng xuất qua POST
        $this->post('/dang-xuat')->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_api_hoc_phan_tra_json_dung_ma_http(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/api/hoc-phan?q=Python')->assertStatus(200)->assertJsonStructure(['du_lieu']);
        $this->get('/api/hoc-phan/abc')->assertStatus(400);
        $this->get('/api/hoc-phan/999999')->assertStatus(404);
    }
}
