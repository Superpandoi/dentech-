<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Treatment extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'price',
        'duration',
        'status',
    ];

    public function appointments()
    {
        return $this->hasMany(Appointment::class, 'treatment', 'name');
    }

    public function scopeAvailable($query)
    {
        return $query->where('status', 'available');
    }
}
