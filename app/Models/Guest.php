<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guest extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone'
    ];

    // Un invitado puede tener muchas reservaciones
    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }
}
