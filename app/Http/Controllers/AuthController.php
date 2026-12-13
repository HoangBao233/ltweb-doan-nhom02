<?php

namespace App\Http\Controllers;

use App\Mail\KhoiPhucMatKhauMail;
use App\Models\User;
use App\Support\CauHinhMailSmtp;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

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
            'email.required' => 'Vui lòng nhập tên tài khoản.',
            'email.string' => 'Tên tài khoản không hợp lệ.',
            'mat_khau.required' => 'Vui lòng nhập mật khẩu.',
            'mat_khau.string' => 'Mật khẩu không hợp lệ.',
        ]);

        $tenDangNhap = mb_strtolower(trim($duLieu['email']));
        $user = User::where('ten_tai_khoan', $tenDangNhap)->first();
        $khoaDemSai = $tenDangNhap;

        // Chống Brute-force: kiểm tra 5 lần sai trong 15 phút gần nhất
        $soLanSai = DB::table('dang_nhap_sai')
            ->where('email', $khoaDemSai)
            ->where('thoi_gian', '>', now()->subMinutes(15))
            ->count();

        if ($soLanSai >= 5) {
            Log::warning('dang_nhap_bi_khoa_429', [
                'email' => $khoaDemSai,
                'ip' => $request->ip(),
            ]);

            return response()->view('auth.dang-nhap', [
                'loiKhoa' => 'Tài khoản tạm thời bị khóa do đăng nhập sai quá 5 lần. Vui lòng thử lại sau 15 phút.',
                'emailCu' => $duLieu['email'],
            ], 429);
        }

        if ($user && Hash::check($duLieu['mat_khau'], $user->mat_khau)) {
            if (! $user->hoat_dong) {
                Log::warning('dang_nhap_tai_khoan_khoa', [
                    'uid' => $user->id,
                    'ip' => $request->ip(),
                ]);

                return back()
                    ->withInput(['email' => $duLieu['email']])
                    ->withErrors(['email' => 'Tài khoản của bạn hiện đang bị tạm khóa. Vui lòng liên hệ Quản trị viên.']);
            }

            DB::table('dang_nhap_sai')
                ->whereIn('email', array_values(array_filter([$khoaDemSai, $user->email])))
                ->delete();

            if (Hash::needsRehash($user->mat_khau)) {
                $user->mat_khau = $duLieu['mat_khau'];
                $user->save();
            }

            Auth::login($user, $request->boolean('ghi_nho'));
            $request->session()->regenerate();

            Log::info('dang_nhap_thanh_cong', [
                'uid' => $user->id,
                'vai_tro' => $user->vai_tro,
                'ip' => $request->ip(),
            ]);

            return redirect()->intended(route('trang-chu'));
        }

        DB::table('dang_nhap_sai')->insert([
            'email' => $khoaDemSai,
            'ip' => $request->ip() ?? '-',
            'thoi_gian' => now(),
        ]);

        Log::warning('dang_nhap_sai', [
            'email' => $khoaDemSai,
            'ip' => $request->ip(),
        ]);

        return back()
            ->withInput(['email' => $duLieu['email']])
            ->withErrors(['email' => 'Tên tài khoản hoặc mật khẩu không chính xác.']);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('trang-chu');
    }

    public function showForgotPassword(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('tai-khoan.cai-dat', ['muc' => 'mat-khau']);
        }

        return view('auth.quen-mat-khau');
    }

    public function sendResetLink(Request $request): RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('tai-khoan.cai-dat', ['muc' => 'mat-khau']);
        }

        $duLieu = $request->validate([
            'email' => ['required', 'string', 'email:rfc', 'max:191'],
        ], [
            'email.required' => 'Vui lòng nhập địa chỉ email khôi phục.',
            'email.string' => 'Địa chỉ email không hợp lệ.',
            'email.email' => 'Địa chỉ email không đúng định dạng.',
        ]);

        $emailNhap = mb_strtolower(trim($duLieu['email']));
        $user = User::where('email_khoi_phuc', $emailNhap)
            ->orWhere('email', $emailNhap)
            ->first();

        $hanPhut = (int) config('auth.passwords.users.expire', 60);
        $thongBaoChung = 'Nếu địa chỉ email hợp lệ và tài khoản đang hoạt động, liên kết đặt lại mật khẩu đã được gửi tới hộp thư của bạn. Liên kết có hiệu lực trong ' . $hanPhut . ' phút.';

        if ($user === null) {
            Log::info('quen_mat_khau_email_khong_ton_tai', [
                'ip' => $request->ip(),
            ]);

            return back()->with('thong_bao', $thongBaoChung);
        }

        if (! $user->hoat_dong) {
            Log::warning('quen_mat_khau_tai_khoan_khoa', [
                'uid' => $user->id,
                'ip' => $request->ip(),
            ]);

            return back()->with('thong_bao', $thongBaoChung);
        }

        if (! filled($user->email)) {
            if (filled($user->email_khoi_phuc)) {
                $user->email = $user->email_khoi_phuc;
                $user->save();
            } else {
                return back()->with('thong_bao', $thongBaoChung);
            }
        }

        $giayCho = (int) config('auth.passwords.users.throttle', 60);
        $banGhiCu = DB::table('password_reset_tokens')
            ->where('email', $user->email)
            ->first();

        if ($banGhiCu && $banGhiCu->created_at && Carbon::parse($banGhiCu->created_at)->addSeconds($giayCho)->isFuture()) {
            Log::notice('quen_mat_khau_throttle', [
                'uid' => $user->id,
                'ip' => $request->ip(),
            ]);

            return back()->with('thong_bao', $thongBaoChung);
        }

        $tokenTho = Str::random(64);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email],
            [
                'token' => Hash::make($tokenTho),
                'created_at' => now(),
            ]
        );

        $emailNhan = filled($user->email_khoi_phuc) ? $user->email_khoi_phuc : $user->email;
        $urlDatLai = route('dat-lai-mat-khau', [
            'token' => $tokenTho,
            'email' => $user->email,
        ]);

        CauHinhMailSmtp::apDung();

        try {
            Mail::to($emailNhan)->send(new KhoiPhucMatKhauMail($user, $urlDatLai, $hanPhut));
            Log::info('quen_mat_khau_da_gui', [
                'uid' => $user->id,
                'ip' => $request->ip(),
            ]);
        } catch (Throwable $e) {
            Log::error('quen_mat_khau_loi_gui_mail', [
                'uid' => $user->id,
                'loi' => $e->getMessage(),
            ]);

            if (config('mail.default') === 'smtp') {
                DB::table('password_reset_tokens')->where('email', $user->email)->delete();

                return back()
                    ->withInput(['email' => $duLieu['email']])
                    ->withErrors(['email' => 'Không thể gửi email khôi phục lúc này. Vui lòng kiểm tra cấu hình SMTP hoặc thử lại sau.']);
            }
        }

        return back()->with('thong_bao', $thongBaoChung);
    }

    public function showResetPassword(Request $request, string $token): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('tai-khoan.cai-dat', ['muc' => 'mat-khau']);
        }

        $emailRaw = $request->query('email');
        $email = is_string($emailRaw) ? mb_strtolower(trim($emailRaw)) : '';
        $hanPhut = (int) config('auth.passwords.users.expire', 60);

        $tokenHopLe = true;
        $loiToken = null;

        if ($email === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $tokenHopLe = false;
            $loiToken = 'Liên kết đặt lại mật khẩu thiếu thông tin email hợp lệ.';
        } else {
            $banGhi = DB::table('password_reset_tokens')->where('email', $email)->first();

            if (
                ! $banGhi
                || ! $banGhi->created_at
                || Carbon::parse($banGhi->created_at)->addMinutes($hanPhut)->isPast()
                || ! Hash::check($token, (string) $banGhi->token)
            ) {
                $tokenHopLe = false;
                $loiToken = 'Liên kết đặt lại mật khẩu không hợp lệ hoặc đã hết hạn. Vui lòng gửi lại yêu cầu mới.';
            }
        }

        return view('auth.dat-lai-mat-khau', [
            'token' => $token,
            'email' => $email,
            'tokenHopLe' => $tokenHopLe,
            'loiToken' => $loiToken,
        ]);
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('tai-khoan.cai-dat', ['muc' => 'mat-khau']);
        }

        $duLieu = $request->validate([
            'token' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email:rfc', 'max:191'],
            'mat_khau' => ['required', 'string', 'min:8', 'max:255', 'confirmed'],
        ], [
            'token.required' => 'Thiếu mã xác thực khôi phục mật khẩu.',
            'email.required' => 'Vui lòng nhập email tài khoản.',
            'email.string' => 'Địa chỉ email không hợp lệ.',
            'email.email' => 'Địa chỉ email không đúng định dạng.',
            'mat_khau.required' => 'Vui lòng nhập mật khẩu mới.',
            'mat_khau.string' => 'Mật khẩu mới không hợp lệ.',
            'mat_khau.min' => 'Mật khẩu mới phải có ít nhất 8 ký tự.',
            'mat_khau.confirmed' => 'Xác nhận mật khẩu mới chưa khớp.',
        ]);

        $email = mb_strtolower(trim($duLieu['email']));
        $hanPhut = (int) config('auth.passwords.users.expire', 60);
        $banGhi = DB::table('password_reset_tokens')->where('email', $email)->first();

        if (! $banGhi) {
            Log::warning('token_khoi_phuc_khong_ton_tai', ['ip' => $request->ip()]);

            return back()
                ->withInput(['email' => $email])
                ->withErrors(['token' => 'Liên kết đặt lại mật khẩu không hợp lệ hoặc đã được sử dụng.']);
        }

        if (! $banGhi->created_at || Carbon::parse($banGhi->created_at)->addMinutes($hanPhut)->isPast()) {
            DB::table('password_reset_tokens')->where('email', $email)->delete();
            Log::warning('token_khoi_phuc_het_han', ['ip' => $request->ip()]);

            return back()
                ->withInput(['email' => $email])
                ->withErrors(['token' => 'Liên kết đặt lại mật khẩu đã hết hạn (quá ' . $hanPhut . ' phút). Vui lòng gửi lại yêu cầu mới.']);
        }

        if (! Hash::check($duLieu['token'], (string) $banGhi->token)) {
            Log::warning('token_khoi_phuc_sai', ['ip' => $request->ip()]);

            return back()
                ->withInput(['email' => $email])
                ->withErrors(['token' => 'Liên kết đặt lại mật khẩu không hợp lệ.']);
        }

        $user = User::where('email', $email)->first();

        if (! $user || ! $user->hoat_dong) {
            return back()
                ->withInput(['email' => $email])
                ->withErrors(['email' => 'Tài khoản không tồn tại hoặc hiện đang bị tạm khóa.']);
        }

        $capNhatThanhCong = DB::transaction(function () use ($email, $user, $duLieu): bool {
            $daXoa = DB::table('password_reset_tokens')->where('email', $email)->delete();
            if ($daXoa === 0) {
                return false;
            }

            $user->mat_khau = $duLieu['mat_khau'];
            $user->setRememberToken(Str::random(60));
            $user->save();

            DB::table('dang_nhap_sai')
                ->whereIn('email', array_values(array_filter([$email, $user->ten_tai_khoan])))
                ->delete();

            return true;
        });

        if (! $capNhatThanhCong) {
            return back()
                ->withInput(['email' => $email])
                ->withErrors(['token' => 'Liên kết đặt lại mật khẩu đã được sử dụng.']);
        }

        Log::info('dat_lai_mat_khau_thanh_cong', [
            'uid' => $user->id,
            'ip' => $request->ip(),
        ]);

        return redirect()
            ->route('dang-nhap')
            ->with('thong_bao', 'Đặt lại mật khẩu thành công! Vui lòng đăng nhập bằng mật khẩu mới.');
    }
}
