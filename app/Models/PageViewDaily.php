<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageViewDaily extends Model
{
    protected $fillable = ['date', 'path', 'views', 'unique_estimate'];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'views' => 'integer',
            'unique_estimate' => 'integer',
        ];
    }
}
