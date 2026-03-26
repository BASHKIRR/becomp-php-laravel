<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
      'name',
      'price',
      'discount',
      'rating',
      'review',
      'status',
      'description',
      'category_id',
      'imagePath'
    ];

    /*
    public function category()
    {
        return $this->hasOne('App\Category');
    }
    */



}
