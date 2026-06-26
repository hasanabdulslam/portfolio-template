<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TerminalLine extends Model
{
    protected $fillable = ['type', 'content', 'sort_order'];
}
