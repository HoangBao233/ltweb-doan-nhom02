#!/bin/sh
set -e

cd /var/www/html

# 1. Khởi tạo tệp .env nội bộ trong container nếu chưa có
if [ ! -f .env ]; then
    cp .env.example .env
fi

# 2. Đảm bảo đầy đủ thư mục lưu trữ & tải lên khi gắn Docker Volume
mkdir -p \
    storage/app/private \
    storage/app/public \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache \
    public/uploads/avatars \
    logs

# 3. Sinh và lưu bền vững APP_KEY để dữ liệu mã hóa (như cấu hình SMTP) không mất khi dựng lại container
KEY_FILE="storage/app/private/.docker_app_key"
if [ -z "$APP_KEY" ]; then
    if [ -f "$KEY_FILE" ] && [ -s "$KEY_FILE" ]; then
        SAVED_KEY=$(cat "$KEY_FILE")
        sed -i "s|^APP_KEY=.*|APP_KEY=${SAVED_KEY}|" .env
    elif ! grep -q "^APP_KEY=base64:" .env; then
        php artisan key:generate --force
        grep "^APP_KEY=" .env | cut -d '=' -f2- > "$KEY_FILE"
    fi
fi

php artisan config:clear
php artisan view:clear

# 4. Đợi dịch vụ MySQL sẵn sàng nhận kết nối PDO
if [ "${DB_CONNECTION:-mysql}" = "mysql" ] && [ -n "$DB_HOST" ]; then
    echo "[ClassQuiz] Đang kiểm tra kết nối MySQL tại ${DB_HOST}:${DB_PORT:-3306}..."
    THU_LAI=0
    until php -r '
        try {
            $dsn = sprintf("mysql:host=%s;port=%s;dbname=%s", getenv("DB_HOST"), getenv("DB_PORT") ?: "3306", getenv("DB_DATABASE"));
            new PDO($dsn, getenv("DB_USERNAME"), getenv("DB_PASSWORD"), [PDO::ATTR_TIMEOUT => 3]);
            exit(0);
        } catch (Throwable $e) {
            exit(1);
        }
    '; do
        THU_LAI=$((THU_LAI + 1))
        if [ "$THU_LAI" -ge 30 ]; then
            echo "[ClassQuiz] Không thể kết nối MySQL sau 60 giây." >&2
            exit 1
        fi
        sleep 2
    done
    echo "[ClassQuiz] Kết nối MySQL thành công!"

    # 5. Tự động chạy Migration và nạp dữ liệu mẫu ở lần khởi chạy đầu tiên
    php artisan migrate --force

    SO_NGUOI_DUNG=$(php -r '
        require "vendor/autoload.php";
        $app = require_once "bootstrap/app.php";
        $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
        echo Illuminate\Support\Facades\DB::table("nguoi_dung")->count();
    ' 2>/dev/null || echo "0")

    if [ "$SO_NGUOI_DUNG" = "0" ]; then
        echo "[ClassQuiz] CSDL đang trống — tự động nạp dữ liệu mẫu (DatabaseSeeder)..."
        php artisan db:seed --force
    fi
fi

# 6. Tạo liên kết storage công khai và cấp quyền ghi chuẩn cho tiến trình Apache (www-data)
php artisan storage:link >/dev/null 2>&1 || true
chown -R www-data:www-data storage bootstrap/cache public/uploads logs

echo "[ClassQuiz] Hệ thống đã sẵn sàng phục vụ!"
exec "$@"

