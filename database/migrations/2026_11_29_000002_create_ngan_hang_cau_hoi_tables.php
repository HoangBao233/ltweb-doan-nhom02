<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cau_hoi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('chuong_id')->constrained('chuong')->restrictOnDelete();
            $table->foreignId('giang_vien_id')->nullable()->constrained('nguoi_dung')->nullOnDelete();
            $table->enum('loai', ['mot_dap_an', 'nhieu_dap_an'])->default('mot_dap_an');
            $table->enum('muc_do', ['nhan_biet', 'thong_hieu', 'van_dung'])->default('nhan_biet');
            $table->text('noi_dung');
            $table->text('giai_thich')->nullable();
            $table->timestamps();
            $table->index(['chuong_id', 'muc_do'], 'idx_cau_hoi_chuong_muc_do');
        });

        Schema::create('lua_chon', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cau_hoi_id')->constrained('cau_hoi')->cascadeOnDelete();
            $table->text('noi_dung');
            $table->boolean('la_dap_an')->default(false);
            $table->unsignedTinyInteger('thu_tu')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lua_chon');
        Schema::dropIfExists('cau_hoi');
    }
};
