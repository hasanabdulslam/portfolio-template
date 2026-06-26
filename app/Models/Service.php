<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;

class Service extends Model
{
    protected $fillable = [
        'title', 'icon', 'description', 'sort_order',
        // [1] الأعمدة الجديدة لكل لغة
        'title_en', 'title_ar', 'title_de', 'title_ckb', 'title_bad',
        'description_en', 'description_ar', 'description_de', 'description_ckb', 'description_bad',
    ];

    // [2] دالة ذكية تُرجع العنوان حسب اللغة الحالية
    public function title(): string
    {
        $locale = App::getLocale();              // اللغة الحالية (مثل ar أو en)
        $column = 'title_' . $locale;            // اسم العمود المطلوب (مثل title_ar)

        // إذا وُجدت الترجمة لهذه اللغة، أرجعها
        // وإلا أرجع الإنجليزية، وإلا العمود القديم القديم title
        return $this->{$column} ?: $this->title_en ?: $this->title ?: '';
    }

    // [3] نفس الفكرة للوصف
    public function description(): string
    {
        $locale = App::getLocale();
        $column = 'description_' . $locale;

        return $this->{$column} ?: $this->description_en ?: $this->description ?: '';
    }
}