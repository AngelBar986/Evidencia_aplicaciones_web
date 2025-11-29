<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index()
    {
        return response()->json(
            Reservation::with(['event', 'guest'])->get(),
            200
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'event_id' => 'required|exists:events,id',
            'guest_id' => 'required|exists:guests,id',
            'status'   => 'nullable|in:confirmed,pending,canceled',
        ]);

        $reservation = Reservation::create($data);

        return response()->json([
            'message' => 'Reservación registrada correctamente',
            'data' => $reservation
        ], 201);
    }

    public function show($id)
    {
        $reservation = Reservation::with(['event', 'guest'])->find($id);

        if (!$reservation) {
            return response()->json(['message' => 'Reservación no encontrada'], 404);
        }

        return response()->json($reservation, 200);
    }

    public function update(Request $request, $id)
    {
        $reservation = Reservation::find($id);

        if (!$reservation) {
            return response()->json(['message' => 'Reservación no encontrada'], 404);
        }

        $data = $request->validate([
            'event_id' => 'exists:events,id',
            'guest_id' => 'exists:guests,id',
            'status'   => 'in:confirmed,pending,canceled',
        ]);

        $reservation->update($data);

        return response()->json([
            'message' => 'Reservación actualizada correctamente',
            'data' => $reservation
        ], 200);
    }

    public function destroy($id)
    {
        $reservation = Reservation::find($id);

        if (!$reservation) {
            return response()->json(['message' => 'Reservación no encontrada'], 404);
        }

        $reservation->delete();

        return response()->json(['message' => 'Reservación eliminada'], 200);
    }
}
