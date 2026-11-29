<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\HocPhan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HocPhanApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $tuKhoa = $request->input('q');
        $tuKhoa = is_string($tuKhoa) ? trim($tuKhoa) : '';

        $query = HocPhan::query()
            ->withCount('chuongs')
            ->orderBy('thu_tu');

        if ($tuKhoa !== '') {
            $safeLike = '%' . addcslashes($tuKhoa, '%_\\') . '%';
            $query->where(function ($q) use ($safeLike): void {
                $q->where('ten', 'like', $safeLike)
                  ->orWhere('ma_hp', 'like', $safeLike);
            });
        }

        return response()->json([
            'du_lieu' => $query->get(),
        ], 200, [], JSON_UNESCAPED_UNICODE);
    }

    public function show(string $id): JsonResponse
    {
        if (! ctype_digit($id) || (int) $id <= 0) {
            return response()->json(['loi' => 'ID học phần không hợp lệ'], 400, [], JSON_UNESCAPED_UNICODE);
        }

        $hocPhan = HocPhan::with(['chuongs' => fn ($q) => $q->withCount('cauHois')])->find((int) $id);

        if (! $hocPhan) {
            return response()->json(['loi' => 'Không tìm thấy học phần'], 404, [], JSON_UNESCAPED_UNICODE);
        }

        return response()->json([
            'du_lieu' => $hocPhan,
        ], 200, [], JSON_UNESCAPED_UNICODE);
    }
}
