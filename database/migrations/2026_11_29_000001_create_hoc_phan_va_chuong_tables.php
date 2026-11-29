<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hoc_phan', function (Blueprint $table) {
            $table->id();
            $table->string('ma_hp', 20)->unique();
            $table->string('ten', 150);
            $table->string('slug', 160)->unique();
            $table->text('mo_ta')->nullable();
            $table->unsignedTinyInteger('so_tin_chi')->default(3);
            $table->unsignedSmallInteger('thu_tu')->default(0);
            $table->boolean('hien_tren_header')->default(true);
            $table->foreignId('giang_vien_id')->nullable()->constrained('nguoi_dung')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('chuong', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hoc_phan_id')->constrained('hoc_phan')->restrictOnDelete();
            $table->unsignedSmallInteger('thu_tu');
            $table->string('ten', 180);
            $table->text('mo_ta')->nullable();
            $table->timestamps();
            $table->unique(['hoc_phan_id', 'thu_tu'], 'uk_chuong_hp_thu_tu');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chuong');
        Schema::dropIfExists('hoc_phan');
    }
};
