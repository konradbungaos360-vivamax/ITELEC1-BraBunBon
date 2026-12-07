<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name',
        'description',
    ];

    public function accommodations()
    {
        return $this->hasMany(Accommodation::class);
    }
}