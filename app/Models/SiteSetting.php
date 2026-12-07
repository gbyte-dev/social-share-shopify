<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $table = 'site_settings';

    protected $fillable = [
        'key',
        'value',
    ];

    public static function getValue(string $key, ?string $default = null): ?string
    {
        return static::where('key', $key)->value('value') ?? $default;
    }

    /**
     * Resolve the valid public URL of a stored branding asset, or null if empty/missing.
     */

    public static function getAssetUrl(string $key): ?string
    {
        $value = static::getValue($key);

        if (blank($value)) {
            return null;
        }

        // Preserve valid external URLs.
        if (filter_var($value, FILTER_VALIDATE_URL)) {
            return $value;
        }

        // Normalize stored relative path.
        $cleanPath = ltrim(str_replace('\\', '/', $value), '/');

        // Remove accidental public/ prefix.
        if (str_starts_with($cleanPath, 'public/')) {
            $cleanPath = substr($cleanPath, 7);
        }

        // Verify physical file.
        $fullPath = public_path($cleanPath);

        if (!is_file($fullPath)) {
            if (str_starts_with($cleanPath, 'storage/')) {
                $storageRelative = substr($cleanPath, 8);
                $storageFull = storage_path('app/public/' . $storageRelative);

                if (!is_file($storageFull)) {
                    return null;
                }
            } else {
                return null;
            }
        }

        // Hosting requires /public/ in the browser URL.
        return url('/public/' . $cleanPath);
    }
}
