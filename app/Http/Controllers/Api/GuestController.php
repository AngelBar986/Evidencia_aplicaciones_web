<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Guest;
use Illuminate\Http\Request;

class GuestController extends Controller
{
    public function index()
    {
        return response()->json(Guest::all(), 200);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:guests,email',
            'phone' => 'nullable|string|max:50',
        ]);

        $guest = Guest::create($data);

        return response()->json([
            'message' => 'Invitado creado correctamente',
            'data' => $guest
        ], 201);
    }

    public function show($id)
    {
        $guest = Guest::find($id);

        if (!$guest) {
            return response()->json(['message' => 'Invitado no encontrado'], 404);
        }

        return response()->json($guest, 200);
    }

    public function update(Request $request, $id)
    {
        $guest = Guest::find($id);

        if (!$guest) {
            return response()->json(['message' => 'Invitado no encontrado'], 404);
        }

        $data = $request->validate([
            'name'  => 'string|max:255',
            'email' => 'email|unique:guests,email,' . $guest->id,
            'phone' => 'nullable|string|max:50',
        ]);

        $guest->update($data);

        return response()->json([
            'message' => 'Invitado actualizado correctamente',
            'data' => $guest
        ], 200);
    }

    public function destroy($id)
    {
        $guest = Guest::find($id);

        if (!$guest) {
            return response()->json(['message' => 'Invitado no encontrado'], 404);
        }

        $guest->delete();

        return response()->json(['message' => 'Invitado eliminado'], 200);
    }
}
