<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;

class Language extends Model
{
    protected $fillable = [
        'sort_order',
        'name_en', 'name_ar', 'name_de', 'name_ckb', 'name_bad',
        'level_en', 'level_ar', 'level_de', 'level_ckb', 'level_bad',
    ];

    public function name(): string
    {
        $col = 'name_' . App::getLocale();
        return $this->{$col} ?: $this->name_en ?: '';
    }

    public function level(): string
    {
        $col = 'level_' . App::getLocale();
        return $this->{$col} ?: $this->level_en ?: '';
    }
}
