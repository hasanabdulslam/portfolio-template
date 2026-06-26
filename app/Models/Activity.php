<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;

class Activity extends Model
{
    protected $fillable = [
        'title', 'body', 'activity_date',
        // الأعمدة الجديدة لكل لغة
        'title_en', 'title_ar', 'title_de', 'title_ckb', 'title_bad',
        'body_en', 'body_ar', 'body_de', 'body_ckb', 'body_bad',
    ];

    protected $casts = [
        'activity_date' => 'date',
    ];

    // دالة ذكية تُرجع العنوان حسب اللغة الحالية
    public function title(): string
    {
        $column = 'title_' . App::getLocale();
        return $this->{$column} ?: $this->title_en ?: $this->title ?: '';
    }

    // دالة ذكية تُرجع المحتوى حسب اللغة الحالية
    public function body(): string
    {
        $column = 'body_' . App::getLocale();
        return $this->{$column} ?: $this->body_en ?: $this->body ?: '';
    }
}