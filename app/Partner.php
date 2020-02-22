<?php

namespace App;

use EndyJasmi\Cuid;
use Illuminate\Database\Eloquent\Model;

class Partner extends Model
{
    protected $table = 'partners';
    protected $guarded = ['id'];
    protected $casts = [
        'id' => 'integer',
        'min' => 'integer',
        'max' => 'integer',
        'rate' => 'float',
        'mix_age' => 'integer',
        'max_age' => 'integer',
        'min_term' => 'integer',
        'max_term' => 'integer',
    ];

    public static function boot()
    {
        parent::boot();
        self::creating(function($model) {
            $model->hash = self::generateHash();
        });
    }

    static function generateHash()
    {
        while(true) {
            $hash = Cuid::slug();
            if (self::query()->where('hash', $hash)->count() === 0) {
                return $hash;
            }
        }
    }

    public function clicks()
    {
        return $this->hasMany(Click::class);
    }

    public function getUrlAttribute()
    {
        return url('partners/' . $this->attributes['hash']);
    }
}
