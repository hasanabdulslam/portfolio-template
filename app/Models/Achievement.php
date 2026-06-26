<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;

class Achievement extends Model
{
    protected $fillable = [
        'sort_order',
        'text_en', 'text_ar', 'text_de', 'text_ckb', 'text_bad',
    ];

    public function text(): string
    {
        $col = 'text_' . App::getLocale();
        return $this->{$col} ?: $this->text_en ?: '';
    }
}
