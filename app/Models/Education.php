<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;

class Education extends Model
{
    // اسم الجدول education (وليس educations)
    protected $table = 'education';

    protected $fillable = [
        'date_range', 'institution', 'sort_order',
        'degree_en', 'degree_ar', 'degree_de', 'degree_ckb', 'degree_bad',
        'desc_en', 'desc_ar', 'desc_de', 'desc_ckb', 'desc_bad',
    ];

    public function degree(): string
    {
        $col = 'degree_' . App::getLocale();
        return $this->{$col} ?: $this->degree_en ?: '';
    }

    public function desc(): string
    {
        $col = 'desc_' . App::getLocale();
        return $this->{$col} ?: $this->desc_en ?: '';
    }
}
