<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('trang-chu');
        }

        return view('auth.dang-nhap');
    }

    public function login(Request $request): RedirectResponse|Response
    {
        $duLieu = $request->validate([
            'email' => ['required', 'string', 'max:191'],
            'mat_khau' => ['required', 'string', 'max:255'],
        ], [
            'email.required' => 'Vui lòng nhập email đăng nhập.',
            'mat_khau.required' => 'Vui lòng nhập mật khẩu.',
        ]);

        $emailNhap = mb_strtolower(trim($duLieu['email']));
        $emailTim = ($emailNhap === 'admin') ? 'admin@ued.vn' : $emailNhap;

        // Chống Brute-force: kiểm tra 5 lần sai trong 15 phút gần nhất
        $soLanSai = DB::table('dang_nhap_sai')
            ->where('email', $emailTim)
            ->where('thoi_gian', '>', now()->subMinutes(15))
            ->count();

        if ($soLanSai >= 5) {
            return response()->view('auth.dang-nhap', [
                'loiKhoa' => 'Tài khoản tạm thời bị khóa do đăng nhập sai quá 5 lần. Vui lòng thử lại sau 15 phút.',
                'emailCu' => $duLieu['email'],
            ], 429);
        }

        $user = User::where('email', $emailTim)->first();

        if ($user && $user->hoat_dong && Hash::check($duLieu['mat_khau'], $user->mat_khau)) {
            DB::table('dang_nhap_sai')->where('email', $emailTim)->delete();

            Auth::login($user, $request->boolean('ghi_nho'));
            $request->session()->regenerate();

            return redirect()->intended(route('trang-chu'));
        }

        DB::table('dang_nhap_sai')->insert([
            'email' => $emailTim,
            'ip' => $request->ip() ?? '-',
            'thoi_gian' => now(),
        ]);

        Log::warning('dang_nhap_sai', [
            'email' => $emailTim,
            'ip' => $request->ip(),
        ]);

        return back()
            ->withInput(['email' => $duLieu['email']])
            ->withErrors(['email' => 'Email hoặc mật khẩu không chính xác.']);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('trang-chu');
    }
}
