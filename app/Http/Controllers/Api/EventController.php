<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    // Listar todos los eventos
    public function index()
    {
        return response()->json(Event::all(), 200);
    }

    // Crear nuevo evento
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'date' => 'required|date',
            'location' => 'required|string|max:255'
        ]);

        $event = Event::create($data);

        return response()->json([
            'message' => 'Evento creado correctamente',
            'data' => $event
        ], 201);
    }

    // Mostrar un evento
    public function show($id)
    {
        $event = Event::find($id);

        if (!$event) {
            return response()->json(['message' => 'Evento no encontrado'], 404);
        }

        return response()->json($event, 200);
    }

    // Actualizar evento
    public function update(Request $request, $id)
    {
        $event = Event::find($id);

        if (!$event) {
            return response()->json(['message' => 'Evento no encontrado'], 404);
        }

        $data = $request->validate([
            'title' => 'string|max:255',
            'description' => 'nullable|string',
            'date' => 'date',
            'location' => 'string|max:255'
        ]);

        $event->update($data);

        return response()->json([
            'message' => 'Evento actualizado correctamente',
            'data' => $event
        ], 200);
    }

    // Eliminar evento
    public function destroy($id)
    {
        $event = Event::find($id);

        if (!$event) {
            return response()->json(['message' => 'Evento no encontrado'], 404);
        }

        $event->delete();

        return response()->json(['message' => 'Evento eliminado'], 200);
    }
}
