<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'guest_id',
        'status'
    ];

    // Reservación pertenece a un evento
    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    // Reservación pertenece a un invitado
    public function guest()
    {
        return $this->belongsTo(Guest::class);
    }
}
