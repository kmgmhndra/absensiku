<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanySetting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'type',
        'group',
        'description',
    ];

    /**
     * Get a setting value by key
     */
    public static function getValue(string $key, $default = null)
    {
        $setting = static::where('key', $key)->first();

        if (!$setting) {
            return $default;
        }

        return match ($setting->type) {
            'integer' => (int) $setting->value,
            'boolean' => filter_var($setting->value, FILTER_VALIDATE_BOOLEAN),
            'json' => json_decode($setting->value, true),
            'float', 'decimal' => (float) $setting->value,
            default => $setting->value,
        };
    }

    /**
     * Set a setting value
     */
    public static function setValue(string $key, $value, string $type = 'string', string $group = 'general'): void
    {
        if ($type === 'json' && is_array($value)) {
            $value = json_encode($value);
        }

        static::updateOrCreate(
            ['key' => $key],
            ['value' => (string) $value, 'type' => $type, 'group' => $group]
        );
    }

    /**
     * Get office latitude
     */
    public static function getOfficeLatitude(): ?float
    {
        return static::getValue('office_latitude');
    }

    /**
     * Get office longitude
     */
    public static function getOfficeLongitude(): ?float
    {
        return static::getValue('office_longitude');
    }

    /**
     * Get allowed attendance radius in meters
     */
    public static function getAllowedRadius(): int
    {
        return static::getValue('allowed_radius', 100);
    }
}
