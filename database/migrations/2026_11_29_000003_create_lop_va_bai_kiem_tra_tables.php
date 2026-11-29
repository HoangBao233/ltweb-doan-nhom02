<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lop', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hoc_phan_id')->constrained('hoc_phan')->restrictOnDelete();
            $table->foreignId('giang_vien_id')->constrained('nguoi_dung')->restrictOnDelete();
            $table->string('ma_lop', 30)->unique();
            $table->string('ten_lop', 150);
            $table->string('hoc_ky', 30);
            $table->string('nam_hoc', 20);
            $table->timestamps();
        });

        Schema::create('lop_sinh_vien', function (Blueprint $table) {
            $table->foreignId('lop_id')->constrained('lop')->cascadeOnDelete();
            $table->foreignId('sinh_vien_id')->constrained('nguoi_dung')->cascadeOnDelete();
            $table->timestamp('ngay_tham_gia')->useCurrent();
            $table->primary(['lop_id', 'sinh_vien_id']);
        });

        Schema::create('bai_kiem_tra', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lop_id')->constrained('lop')->cascadeOnDelete();
            $table->foreignId('giang_vien_id')->constrained('nguoi_dung')->restrictOnDelete();
            $table->string('tieu_de', 200);
            $table->text('mo_ta')->nullable();
            $table->unsignedSmallInteger('thoi_gian_phut')->default(45);
            $table->dateTime('mo_luc');
            $table->dateTime('dong_luc');
            $table->unsignedTinyInteger('so_lan_toi_da')->default(1);
            $table->string('mat_khau_phong', 100)->nullable();
            $table->boolean('cho_xem_dap_an')->default(true);
            $table->boolean('xao_cau')->default(true);
            $table->boolean('xao_dap_an')->default(true);
            $table->timestamps();
        });

        Schema::create('ma_tran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bai_kiem_tra_id')->constrained('bai_kiem_tra')->cascadeOnDelete();
            $table->foreignId('chuong_id')->constrained('chuong')->restrictOnDelete();
            $table->enum('muc_do', ['nhan_biet', 'thong_hieu', 'van_dung']);
            $table->unsignedSmallInteger('so_cau');
            $table->unique(['bai_kiem_tra_id', 'chuong_id', 'muc_do'], 'uk_ma_tran_bkt_chuong_muc');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ma_tran');
        Schema::dropIfExists('bai_kiem_tra');
        Schema::dropIfExists('lop_sinh_vien');
        Schema::dropIfExists('lop');
    }
};
