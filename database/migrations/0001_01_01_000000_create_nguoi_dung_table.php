<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nguoi_dung', function (Blueprint $table) {
            $table->id();
            $table->string('ma_so', 20)->nullable()->unique();
            $table->string('ho_ten', 100);
            $table->string('email', 191)->unique();
            $table->string('mat_khau', 255);
            $table->enum('vai_tro', ['quan_tri', 'giang_vien', 'sinh_vien'])->default('sinh_vien');
            $table->boolean('hoat_dong')->default(true);
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('dang_nhap_sai', function (Blueprint $table) {
            $table->id();
            $table->string('email', 191);
            $table->string('ip', 45);
            $table->timestamp('thoi_gian')->useCurrent();
            $table->index(['email', 'thoi_gian'], 'idx_dang_nhap_sai_email_tg');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dang_nhap_sai');
        Schema::dropIfExists('nguoi_dung');
    }
};
