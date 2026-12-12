<?php

namespace Tests\Feature;

use App\Models\HocPhan;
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

        // Không cho phép đăng nhập bằng email khôi phục; bắt buộc dùng tên tài khoản
        $this->post('/dang-nhap', [
            'email' => 'tan@ued.vn',
            'mat_khau' => 'matkhau123',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();

        $resLogin = $this->post('/dang-nhap', [
            'email' => 'tan',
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
                'email' => 'tan',
                'mat_khau' => 'sai-mat-khau',
            ]);
        }

        $resKhoa = $this->post('/dang-nhap', [
            'email' => 'tan',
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

    public function test_tim_kiem_hoc_phan_co_dau_va_khong_dau(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/?q=he+dieu+hanh')
            ->assertStatus(200)
            ->assertSee('Hệ điều hành');

        $this->getJson('/api/hoc-phan?q=he+dieu+hanh')
            ->assertStatus(200)
            ->assertJsonFragment(['ma_hp' => 'IT102']);
    }

    public function test_api_hoc_phan_them_va_xoa_phan_quyen(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->postJson('/api/hoc-phan', [
            'ma_hp' => 'IT9901',
            'ten' => 'Học phần kiểm thử',
        ])->assertStatus(401);

        $sinhVienHeaders = ['Authorization' => 'Basic ' . base64_encode('bao@ued.vn:matkhau123')];
        $this->postJson('/api/hoc-phan', [
            'ma_hp' => 'IT9901',
            'ten' => 'Học phần kiểm thử',
        ], $sinhVienHeaders)->assertStatus(403);

        $adminHeaders = ['Authorization' => 'Basic ' . base64_encode('admin@ued.vn:matkhau123')];
        $this->postJson('/api/hoc-phan', [
            'ma_hp' => '',
            'ten' => '',
        ], $adminHeaders)->assertStatus(422);

        $createResponse = $this->postJson('/api/hoc-phan', [
            'ma_hp' => 'IT9901',
            'ten' => 'Kiểm thử API ClassQuiz',
            'mo_ta' => 'Kiểm thử thêm/xóa qua API',
            'thu_tu' => 99,
        ], $adminHeaders);

        $createResponse->assertStatus(201)->assertJsonPath('du_lieu.ma_hp', 'IT9901');
        $newId = $createResponse->json('du_lieu.id');
        $this->assertDatabaseHas('hoc_phan', ['id' => $newId, 'ma_hp' => 'IT9901']);

        $hocPhanCoChuongId = HocPhan::has('chuongs')->value('id');
        $this->deleteJson('/api/hoc-phan/' . $hocPhanCoChuongId, [], $adminHeaders)->assertStatus(409);

        $this->deleteJson('/api/hoc-phan/' . $newId, [], $adminHeaders)->assertStatus(200);
        $this->assertDatabaseMissing('hoc_phan', ['id' => $newId]);
    }

    public function test_trang_chu_loc_sap_xep_va_phan_trang_hoat_dong_an_toan(): void
    {
        $this->seed(DatabaseSeeder::class);

        // Trang 1 hiển thị 8 / 10 học phần theo thứ tự mặc định
        $this->get('/')
            ->assertStatus(200)
            ->assertSee('10 học phần')
            ->assertSee('Hiển thị 1 - 8 / 10 mục')
            ->assertSee('Kiến trúc máy tính')
            ->assertDontSee('Python phân tích dữ liệu');

        // Trang 2 hiển thị 2 học phần còn lại
        $this->get('/?page=2')
            ->assertStatus(200)
            ->assertSee('Hiển thị 9 - 10 / 10 mục')
            ->assertSee('Công nghệ số cơ bản')
            ->assertSee('Python phân tích dữ liệu')
            ->assertDontSee('Kiến trúc máy tính');

        // Lọc theo số tín chỉ = 2
        $this->get('/?tin_chi=2')
            ->assertStatus(200)
            ->assertSee('2 học phần')
            ->assertSee('Mã nguồn mở')
            ->assertSee('Công nghệ số cơ bản')
            ->assertDontSee('An toàn thông tin');

        // Sắp xếp tên Z - A đưa Python phân tích dữ liệu lên đầu trang 1
        $this->get('/?sap_xep=ten_desc')
            ->assertStatus(200)
            ->assertSee('Python phân tích dữ liệu')
            ->assertDontSee('An toàn thông tin');

        // Kết hợp tìm kiếm + lọc + sắp xếp
        $this->get('/?q=python&tin_chi=3&sap_xep=ten_asc')
            ->assertStatus(200)
            ->assertSee('Lập trình Python cơ bản')
            ->assertSee('Python phân tích dữ liệu')
            ->assertSee('2 học phần');

        // Chống tham số dạng mảng trên toàn bộ tham số trang chủ
        $this->get('/?q[]=ao&tin_chi[]=2&giang_vien[]=1&sap_xep[]=ten_asc&page[]=2')
            ->assertStatus(200);
    }
}
