<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Accommodation extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'description',
        'rental_rate',
        'capacity',
        'vacancies',
    ];

    protected $casts = [
        'rental_rate' => 'decimal:2',
        'capacity' => 'integer',
        'vacancies' => 'integer',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }
}