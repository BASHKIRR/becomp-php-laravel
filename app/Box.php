<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Box extends Model
{
    protected $fillable = [
        'name',
        'price',
        'user_id',
        'imagePath'
    ];

    public function user()
    {
        return $this->belongsTo('App\User');
    }
}
