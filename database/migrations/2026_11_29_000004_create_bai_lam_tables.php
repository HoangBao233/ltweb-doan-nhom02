<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bai_lam', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bai_kiem_tra_id')->constrained('bai_kiem_tra')->restrictOnDelete();
            $table->foreignId('sinh_vien_id')->constrained('nguoi_dung')->restrictOnDelete();
            $table->unsignedTinyInteger('lan_thu')->default(1);
            $table->enum('trang_thai', ['dang_lam', 'da_nop', 'het_gio'])->default('dang_lam');
            $table->dateTime('bat_dau');
            $table->dateTime('han_nop');
            $table->dateTime('nop_luc')->nullable();
            $table->decimal('diem', 5, 2)->nullable();
            $table->unsignedSmallInteger('so_cau_dung')->default(0);
            $table->unsignedSmallInteger('tong_so_cau')->default(0);
            $table->unsignedSmallInteger('so_lan_roi_trang')->default(0);
            $table->timestamps();
            $table->unique(['bai_kiem_tra_id', 'sinh_vien_id', 'lan_thu'], 'uk_bai_lam_lan');
        });

        Schema::create('chi_tiet_bai_lam', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bai_lam_id')->constrained('bai_lam')->cascadeOnDelete();
            $table->foreignId('cau_hoi_id')->constrained('cau_hoi')->restrictOnDelete();
            $table->unsignedSmallInteger('thu_tu_cau');
            $table->json('thu_tu_lua_chon');
            $table->json('lua_chon_da_chon')->nullable();
            $table->boolean('dung')->nullable();
            $table->unique(['bai_lam_id', 'cau_hoi_id'], 'uk_ctbl_cau_hoi');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chi_tiet_bai_lam');
        Schema::dropIfExists('bai_lam');
    }
};
