<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tai_lieu', function (Blueprint $table) {
            $table->id();
            $table->foreignId('chuong_id')->constrained('chuong')->cascadeOnDelete();
            $table->foreignId('giang_vien_id')->constrained('nguoi_dung')->restrictOnDelete();
            $table->string('tieu_de', 200);
            $table->enum('loai', ['tep', 'lien_ket', 'bai_giang'])->default('tep');
            $table->text('mo_ta')->nullable();
            $table->string('duong_dan_tep', 255)->nullable();
            $table->string('ten_tep_goc', 200)->nullable();
            $table->unsignedInteger('dung_luong')->nullable();
            $table->string('lien_ket', 500)->nullable();
            $table->text('noi_dung')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tai_lieu');
    }
};
