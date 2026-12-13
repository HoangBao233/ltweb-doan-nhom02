<?php

namespace App\Providers;

use App\Models\HocPhan;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Schema::defaultStringLength(191);
        Paginator::defaultView('partials.phan-trang');

        // Sinh trường CSRF thuần HTML5 không kèm autocomplete="off" trên input hidden (đạt chuẩn W3C).
        Blade::directive('csrf', function (): string {
            return '<?php echo \'<input type="hidden" name="_token" value="\' . e(csrf_token()) . \'">\'; ?>';
        });

        View::composer(['partials.header', 'trang-chu'], function ($view): void {
            try {
                if (Schema::hasTable('hoc_phan')) {
                    $dsHocPhanHeader = HocPhan::query()
                        ->withCount('chuongs')
                        ->where('hien_tren_header', true)
                        ->orderBy('thu_tu')
                        ->get();
                } else {
                    $dsHocPhanHeader = collect();
                }
            } catch (Throwable) {
                $dsHocPhanHeader = collect();
            }

            $view->with('dsHocPhanHeader', $dsHocPhanHeader);
        });
    }
}
