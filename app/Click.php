<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Click extends Model
{
    protected $table = 'clicks';
    protected $guarded = ['id'];
    protected $casts = [
        'id' => 'integer',
        'partner_id' => 'integer',
    ];
}
