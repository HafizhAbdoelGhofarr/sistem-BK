<?php

namespace App\Models;

use App\Support\DigiselfDefaults;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Schema;

class DigiselfConfig extends Model
{
    protected $table = 'digiself_configs';

    protected $fillable = [
        'modul',
        'payload',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'payload' => 'array',
        ];
    }

    public function editor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public static function loadModule(string $modul): array
    {
        $defaults = DigiselfDefaults::for($modul);

        if (! Schema::hasTable('digiself_configs')) {
            return $defaults;
        }

        $record = static::where('modul', $modul)->first();
        if (! $record || ! is_array($record->payload)) {
            return $defaults;
        }

        return array_replace($defaults, $record->payload);
    }

    public static function saveModule(string $modul, array $payload, ?int $userId = null): void
    {
        static::updateOrCreate(
            ['modul' => $modul],
            [
                'payload' => $payload,
                'updated_by' => $userId,
            ]
        );
    }
}
