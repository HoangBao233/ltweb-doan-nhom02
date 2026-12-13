<?php

namespace App\Support;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class CauHinhMailSmtp
{
    private const TEP_CAU_HINH = 'cau-hinh-smtp.json';

    /**
     * Đọc cấu hình SMTP đã lưu (giải mã mật khẩu ứng dụng bằng APP_KEY).
     *
     * @return array{
     *     da_kich_hoat: bool,
     *     host: string,
     *     port: int,
     *     username: string,
     *     password: string,
     *     co_mat_khau: bool,
     *     from_name: string
     * }
     */
    public static function doc(): array
    {
        $macDinh = [
            'da_kich_hoat' => false,
            'host' => (string) (config('mail.mailers.smtp.host') && config('mail.mailers.smtp.host') !== '127.0.0.1'
                ? config('mail.mailers.smtp.host')
                : 'smtp.gmail.com'),
            'port' => (int) (in_array((int) config('mail.mailers.smtp.port'), [465, 587], true)
                ? config('mail.mailers.smtp.port')
                : 587),
            'username' => (string) (config('mail.mailers.smtp.username') ?: 'beotan19@gmail.com'),
            'password' => '',
            'co_mat_khau' => false,
            'from_name' => (string) (config('mail.from.name') ?: 'ClassQuiz'),
        ];

        if (! Storage::disk('local')->exists(self::TEP_CAU_HINH)) {
            $envPass = trim((string) config('mail.mailers.smtp.password', ''));
            if (config('mail.default') === 'smtp' && $envPass !== '') {
                $macDinh['da_kich_hoat'] = true;
                $macDinh['password'] = $envPass;
                $macDinh['co_mat_khau'] = true;
            }

            return $macDinh;
        }

        $raw = json_decode((string) Storage::disk('local')->get(self::TEP_CAU_HINH), true);
        if (! is_array($raw)) {
            return $macDinh;
        }

        $matKhau = '';
        if (! empty($raw['mat_khau_ma_hoa']) && is_string($raw['mat_khau_ma_hoa'])) {
            try {
                $matKhau = Crypt::decryptString($raw['mat_khau_ma_hoa']);
            } catch (DecryptException) {
                $matKhau = '';
            }
        }

        $port = (int) ($raw['port'] ?? 587);
        if (! in_array($port, [25, 465, 587, 2525], true)) {
            $port = 587;
        }

        $username = trim((string) ($raw['username'] ?? $macDinh['username']));

        return [
            'da_kich_hoat' => (bool) ($raw['da_kich_hoat'] ?? true) && $username !== '' && $matKhau !== '',
            'host' => trim((string) ($raw['host'] ?? 'smtp.gmail.com')) ?: 'smtp.gmail.com',
            'port' => $port,
            'username' => $username,
            'password' => $matKhau,
            'co_mat_khau' => $matKhau !== '',
            'from_name' => trim((string) ($raw['from_name'] ?? 'ClassQuiz')) ?: 'ClassQuiz',
        ];
    }

    /**
     * Lưu cấu hình SMTP (mã hóa mật khẩu ứng dụng trước khi ghi xuống storage).
     *
     * @param  array{host: string, port: int, username: string, password?: ?string, from_name?: ?string, da_kich_hoat?: bool}  $duLieu
     */
    public static function luu(array $duLieu): void
    {
        $hienTai = self::doc();
        $matKhauNhap = preg_replace('/\s+/', '', trim((string) ($duLieu['password'] ?? ''))) ?? '';
        $matKhauCuoi = $matKhauNhap !== '' ? $matKhauNhap : $hienTai['password'];

        $banGhi = [
            'da_kich_hoat' => (bool) ($duLieu['da_kich_hoat'] ?? true),
            'host' => trim($duLieu['host']) ?: 'smtp.gmail.com',
            'port' => (int) $duLieu['port'],
            'username' => mb_strtolower(trim($duLieu['username'])),
            'mat_khau_ma_hoa' => $matKhauCuoi !== '' ? Crypt::encryptString($matKhauCuoi) : '',
            'from_name' => trim((string) ($duLieu['from_name'] ?? 'ClassQuiz')) ?: 'ClassQuiz',
            'cap_nhat_luc' => now()->toIso8601String(),
        ];

        Storage::disk('local')->put(
            self::TEP_CAU_HINH,
            (string) json_encode($banGhi, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );
    }

    /**
     * Nạp cấu hình SMTP vào Mailer hiện thời nếu đã được Quản trị viên kích hoạt.
     */
    public static function apDung(): bool
    {
        if (! Storage::disk('local')->exists(self::TEP_CAU_HINH)) {
            return config('mail.default') === 'smtp';
        }

        $cfg = self::doc();
        if (! $cfg['da_kich_hoat'] || $cfg['username'] === '' || $cfg['password'] === '') {
            return config('mail.default') === 'smtp';
        }

        $scheme = $cfg['port'] === 465 ? 'smtps' : 'smtp';

        config([
            'mail.default' => 'smtp',
            'mail.mailers.smtp.transport' => 'smtp',
            'mail.mailers.smtp.scheme' => $scheme,
            'mail.mailers.smtp.host' => $cfg['host'],
            'mail.mailers.smtp.port' => $cfg['port'],
            'mail.mailers.smtp.username' => $cfg['username'],
            'mail.mailers.smtp.password' => $cfg['password'],
            'mail.from.address' => $cfg['username'],
            'mail.from.name' => $cfg['from_name'],
        ]);

        $mailerRoot = Mail::getFacadeRoot();
        if ($mailerRoot instanceof \Illuminate\Mail\MailManager) {
            $mailerRoot->purge('smtp');
        }

        return true;
    }
}
