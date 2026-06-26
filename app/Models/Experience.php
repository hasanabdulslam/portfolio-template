<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;

class Experience extends Model
{
    protected $fillable = [
        'date_range', 'org', 'sort_order',
        'title_en', 'title_ar', 'title_de', 'title_ckb', 'title_bad',
        'desc_en', 'desc_ar', 'desc_de', 'desc_ckb', 'desc_bad',
    ];

    // دالة ذكية تُرجع العنوان حسب اللغة الحالية
    public function title(): string
    {
        $column = 'title_' . App::getLocale();
        return $this->{$column} ?: $this->title_en ?: '';
    }

    // دالة ذكية تُرجع الوصف حسب اللغة الحالية
    public function desc(): string
    {
        $column = 'desc_' . App::getLocale();
        return $this->{$column} ?: $this->desc_en ?: '';
    }
}