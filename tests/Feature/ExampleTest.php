<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_header_tieng_viet_khong_co_dang_ky_va_du_header_bao_mat(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('ClassQuiz');
        $response->assertSee('Tổ chức và làm bài');
        $response->assertSee('id="nut-mo-tim-kiem"', false);
        $response->assertSee('Tìm kiếm học phần...');
        $response->assertSee('Kiến trúc máy tính');
        $response->assertSee('Hệ điều hành');
        $response->assertSee('An toàn thông tin');
        $response->assertSee('Danh mục Học phần');
        $response->assertSee('Đăng nhập');
        $response->assertSee('Khoa Toán – Tin, Trường Đại học Sư phạm – Đại học Đà Nẵng | Nhóm 02');
        $response->assertDontSee('Đăng ký');
        $response->assertDontSee('EduQuiz');
        $response->assertDontSee('Hệ thống Thi Trắc Nghiệm Trực Tuyến Cho Lớp Học');
        $response->assertDontSee('Hệ thống &amp; An toàn');
        $response->assertDontSee('Lập trình &amp; Dữ liệu');
        $response->assertDontSee('Công nghệ số &amp; IoT');
        $response->assertDontSee('Mô hình đối tác');
        $response->assertDontSee('Công ty &amp; Hợp tác');
        $response->assertDontSee('Cẩm nang sử dụng');
        $response->assertDontSee('Nhãn hiệu');
        $response->assertDontSee('Học phần đang mở');
        $response->assertDontSee('ví dụ: Python');

        $response->assertHeader('Content-Security-Policy');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }

    public function test_dang_nhap_va_dang_xuat_hien_thi_ten_nguoi_dung_tren_header(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/dang-ky')->assertStatus(404);
        $this->get('/dang-xuat')->assertStatus(405)->assertHeader('Allow', 'POST');

        $this->get('/dang-nhap')
            ->assertStatus(200)
            ->assertSee('Tên tài khoản')
            ->assertSee('placeholder="Nhập tên tài khoản"', false)
            ->assertSee('placeholder="Nhập mật khẩu"', false)
            ->assertSee('<h1 class="tieu-de-dang-nhap">Đăng nhập</h1>', false)
            ->assertDontSee('Hệ thống không mở tự đăng ký')
            ->assertDontSee('Đăng nhập hệ thống ClassQuiz')
            ->assertDontSee('dau-sao-bat-buoc');

        $resLogin = $this->post('/dang-nhap', [
            'email' => 'tan@ued.vn',
            'mat_khau' => 'matkhau123',
        ]);
        $resLogin->assertRedirect('/');
        $this->assertAuthenticated();

        $homeAuth = $this->get('/');
        $homeAuth->assertStatus(200);
        $homeAuth->assertSee('Nguyễn Cảnh Tấn');
        $homeAuth->assertSee('Sinh viên');
        $homeAuth->assertDontSee('Đăng ký');

        $this->post('/dang-xuat')->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_brute_force_5_lan_sai_tra_429(): void
    {
        $this->seed(DatabaseSeeder::class);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/dang-nhap', [
                'email' => 'tan@ued.vn',
                'mat_khau' => 'sai-mat-khau',
            ]);
        }

        $resKhoa = $this->post('/dang-nhap', [
            'email' => 'tan@ued.vn',
            'mat_khau' => 'matkhau123',
        ]);
        $resKhoa->assertStatus(429);
        $this->assertGuest();
    }

    public function test_chong_tham_so_mang_va_xem_trang_hoc_phan(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/?q[]=ao')->assertStatus(200);
        $this->get('/hoc-phan/an-toan-thong-tin?muc=bai-kiem-tra')->assertStatus(200)->assertSee('Kiểm tra giữa kỳ');
        $this->get('/hoc-phan/an-toan-thong-tin?muc[]=x')->assertStatus(200);
        $this->post('/dang-nhap', ['email' => ['tan'], 'mat_khau' => ['123']])->assertSessionHasErrors('email');
    }

    public function test_khong_co_inline_script_onclick_hoac_inline_style_trong_blade(): void
    {
        $bladeFiles = File::allFiles(resource_path('views'));
        foreach ($bladeFiles as $file) {
            if ($file->getFilename() === 'welcome.blade.php') {
                continue;
            }
            $content = File::get($file->getPathname());
            $this->assertDoesNotMatchRegularExpression('/<script(?![^>]*\bsrc=)[^>]*>/i', $content, $file->getRelativePathname());
            $this->assertDoesNotMatchRegularExpression('/\son\w+\s*=/i', $content, $file->getRelativePathname());
            $this->assertDoesNotMatchRegularExpression('/\sstyle\s*=/i', $content, $file->getRelativePathname());
        }
    }

    public function test_api_hoc_phan_tra_json_dung_ma_http(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/api/hoc-phan?q=Python')->assertStatus(200)->assertJsonStructure(['du_lieu']);
        $this->get('/api/hoc-phan/abc')->assertStatus(400);
        $this->get('/api/hoc-phan/999999')->assertStatus(404);
    }
}
