<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;

class Project extends Model
{
    protected $fillable = [
        'title', 'tech_stack', 'description', 'link', 'image', 'sort_order',
        // الأعمدة الجديدة لكل لغة
        'title_en', 'title_ar', 'title_de', 'title_ckb', 'title_bad',
        'description_en', 'description_ar', 'description_de', 'description_ckb', 'description_bad',
    ];

    // دالة ذكية تُرجع العنوان حسب اللغة الحالية
    public function title(): string
    {
        $column = 'title_' . App::getLocale();
        return $this->{$column} ?: $this->title_en ?: $this->title ?: '';
    }

    // دالة ذكية تُرجع الوصف حسب اللغة الحالية
    public function description(): string
    {
        $column = 'description_' . App::getLocale();
        return $this->{$column} ?: $this->description_en ?: $this->description ?: '';
    }
}