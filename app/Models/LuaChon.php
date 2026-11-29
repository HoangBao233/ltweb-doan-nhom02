<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LuaChon extends Model
{
    protected $table = 'lua_chon';

    protected $fillable = [
        'cau_hoi_id',
        'noi_dung',
        'la_dap_an',
        'thu_tu',
    ];

    protected function casts(): array
    {
        return [
            'la_dap_an' => 'boolean',
            'thu_tu' => 'integer',
        ];
    }

    public function cauHoi(): BelongsTo
    {
        return $this->belongsTo(CauHoi::class, 'cau_hoi_id');
    }
}
