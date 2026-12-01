<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DigiselfKonten extends Model
{
    protected $table = 'digiself_konten';

    protected $fillable = [
        'modul',
        'kategori',
        'tahun_ajaran',
        'judul',
        'isi',
        'catatan_tambahan',
        'urutan',
        'is_active',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'urutan' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function editor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
