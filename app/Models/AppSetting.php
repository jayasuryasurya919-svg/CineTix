<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppSetting extends Model
{
    protected $fillable = [
        'key',
        'value',
    ];

    /**
     * @param array<string, mixed> $defaults
     * @return array<string, string>
     */
    public static function getValues(array $defaults): array
    {
        $keys = array_keys($defaults);

        $stored = static::query()
            ->whereIn('key', $keys)
            ->pluck('value', 'key')
            ->all();

        $resolved = [];
        foreach ($defaults as $key => $default) {
            $value = $stored[$key] ?? $default;
            $resolved[$key] = is_scalar($value) || $value === null ? (string) ($value ?? '') : '';
        }

        return $resolved;
    }

    /**
     * @param array<string, mixed> $values
     */
    public static function putValues(array $values): void
    {
        foreach ($values as $key => $value) {
            static::query()->updateOrCreate(
                ['key' => $key],
                ['value' => is_scalar($value) || $value === null ? (string) ($value ?? '') : '']
            );
        }
    }
}
