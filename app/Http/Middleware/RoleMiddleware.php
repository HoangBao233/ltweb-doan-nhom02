<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('dang-nhap');
        }

        if (! in_array($user->vai_tro, $roles, true)) {
            Log::warning('cam_truy_cap', [
                'ip' => $request->ip(),
                'uid' => $user->id,
                'url' => $request->fullUrl(),
                'vai_tro_hien_tai' => $user->vai_tro,
                'vai_tro_can' => $roles,
            ]);

            abort(403, 'Bạn không có quyền truy cập chức năng này.');
        }

        return $next($request);
    }
}
