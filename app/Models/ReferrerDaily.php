<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReferrerDaily extends Model
{
    protected $fillable = ['date', 'referrer_domain', 'views'];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'views' => 'integer',
        ];
    }
}
