<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChevrutaPair extends Model
{
    protected $table = 'chevruta_pairs';

    protected $fillable = ['pair_name', 'text_name', 'next_on', 'place_name', 'daf_or_parasha', 'weekly', 'question'];

    protected $casts = ['next_on' => 'date', 'weekly' => 'boolean'];
}
