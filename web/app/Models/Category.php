<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    public $timestamps = false;
    protected $fillable = ['name', 'slug'];

    public function campaigns()
    {
        return $this->hasMany(Campaign::class);
    }
}