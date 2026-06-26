<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;

class Certification extends Model
{
    protected $fillable = [
        'issuer', 'year', 'link', 'image', 'sort_order',
        'name_en', 'name_ar', 'name_de', 'name_ckb', 'name_bad',
    ];

    public function name(): string
    {
        $col = 'name_' . App::getLocale();
        return $this->{$col} ?: $this->name_en ?: '';
    }
}
