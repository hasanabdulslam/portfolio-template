<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;

class Setting extends Model
{
    protected $fillable = ['key', 'value', 'is_translatable'];

    protected $casts = [
        'is_translatable' => 'boolean',
    ];

    /**
     * يُرجع قيمة الإعداد حسب اللغة الحالية (للمترجَم)، أو القيمة العادية.
     * إن لم تُوجد ترجمة للغة الحالية يرجع للإنجليزية، ثم القيمة الافتراضية.
     */
    public static function get(string $key, string $default = ''): string
    {
        $setting = static::where('key', $key)->first();
        if (! $setting) {
            return $default;
        }

        if ($setting->is_translatable) {
            $data = json_decode($setting->value ?? '', true) ?: [];
            $locale = App::getLocale();
            return $data[$locale] ?? $data['en'] ?? $default;
        }

        return $setting->value ?? $default;
    }

    /**
     * يُرجع رابط ملف مرفوع (صورة/CV) إن وُجد، وإلا يرجع الرابط الافتراضي.
     * $default مثل asset('images/hasan.png')
     */
    public static function file(string $key, string $default = ''): string
    {
        $setting = static::where('key', $key)->first();
        if ($setting && $setting->value) {
            return asset('storage/' . $setting->value);
        }
        return $default;
    }

    /**
     * يُرجع مصفوفة الترجمات الكاملة لمفتاح مترجَم (للوحة الأدمن).
     */
    public static function translations(string $key): array
    {
        $setting = static::where('key', $key)->first();
        if (! $setting || ! $setting->is_translatable) {
            return [];
        }
        return json_decode($setting->value ?? '', true) ?: [];
    }
}
