<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Section extends Model
{
    protected $fillable = ['key', 'label', 'is_visible', 'sort_order'];

    protected $casts = [
        'is_visible' => 'boolean',
    ];

    /** هل القسم مرئي؟ (افتراضياً نعم إن لم يكن مُعرّفاً) */
    public static function visible(string $key): bool
    {
        $s = static::where('key', $key)->first();
        return $s ? $s->is_visible : true;
    }

    /** قائمة الأقسام المرئية مرتّبة (للصفحة الرئيسية) */
    public static function ordered()
    {
        return static::where('is_visible', true)->orderBy('sort_order')->get();
    }
}
