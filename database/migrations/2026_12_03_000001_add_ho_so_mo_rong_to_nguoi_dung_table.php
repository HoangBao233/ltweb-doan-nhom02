<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('nguoi_dung', function (Blueprint $table) {
            $table->string('ho', 60)->nullable()->after('ho_ten');
            $table->string('ten_dem_va_ten', 100)->nullable()->after('ho');
            $table->string('email_khoi_phuc', 191)->nullable()->after('email');
            $table->string('so_dien_thoai', 20)->nullable()->after('email_khoi_phuc');
            $table->string('tinh_thanh', 120)->nullable()->after('so_dien_thoai');
            $table->string('quoc_gia', 100)->nullable()->default('VN')->after('tinh_thanh');
            $table->string('mui_gio', 64)->nullable()->default('Asia/Ho_Chi_Minh')->after('quoc_gia');
            $table->string('don_vi', 150)->nullable()->after('mui_gio');
            $table->string('lien_ket_ca_nhan', 255)->nullable()->after('don_vi');
            $table->text('mo_ta')->nullable()->after('lien_ket_ca_nhan');
            $table->string('anh_dai_dien', 255)->nullable()->after('mo_ta');
            $table->boolean('nhan_thong_bao_email')->default(true)->after('anh_dai_dien');
            $table->boolean('canh_bao_het_gio')->default(true)->after('nhan_thong_bao_email');
        });
    }

    public function down(): void
    {
        Schema::table('nguoi_dung', function (Blueprint $table) {
            $table->dropColumn([
                'ho',
                'ten_dem_va_ten',
                'email_khoi_phuc',
                'so_dien_thoai',
                'tinh_thanh',
                'quoc_gia',
                'mui_gio',
                'don_vi',
                'lien_ket_ca_nhan',
                'mo_ta',
                'anh_dai_dien',
                'nhan_thong_bao_email',
                'canh_bao_het_gio',
            ]);
        });
    }
};
