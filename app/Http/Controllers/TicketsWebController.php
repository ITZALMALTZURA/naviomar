<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Ticket;

class TicketsWebController extends Controller
{
    public function index()
    {
       
        $tickets = Ticket::orderBy('id', 'DESC')->get();
        return view('tickets', compact('tickets'));
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'titulo' => 'required|string|max:255',
                'descripcion' => 'nullable|string',
                'estatus' => 'required|string'
            ]);

            Ticket::create([
                'titulo' => $request->titulo,
                'descripcion' => $request->descripcion,
                'estatus' => $request->estatus
            ]);

            return response()->json([
                'type' => 'success',
                'message' => 'Ticket creado correctamente'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'type' => 'error',
                'message' => 'Error al crear ticket: '.$e->getMessage()
            ]);
        }
    }

    public function show($id)
    {
        $ticket = Ticket::find($id);

        if (!$ticket) {
            return response()->json([
                'type' => 'error',
                'message' => 'Ticket no encontrado'
            ], 404);
        }

        return response()->json($ticket);
    }

    public function update(Request $request)
    {
        try {
            $request->validate([
                'tickets' => 'required|numeric',
                'titulo' => 'required|string',
                'descripcion' => 'required|string',
                'estatus' => 'required|string'
            ]);

            $ticket = Ticket::find($request->tickets);

            if (!$ticket) {
                return response()->json([
                    'type' => 'error',
                    'message' => 'Ticket no encontrado'
                ]);
            }

            $ticket->update([
                'titulo' => $request->titulo,
                'descripcion' => $request->descripcion,
                'estatus' => $request->estatus
            ]);

            return response()->json([
                'type' => 'success',
                'message' => 'Ticket actualizado correctamente'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'type' => 'error',
                'message' => 'Error al actualizar: '.$e->getMessage()
            ]);
        }
    }

    public function destroy($id)
    {
        try {
            $ticket = Ticket::find($id);

            if (!$ticket) {
                return response()->json([
                    'type' => 'error',
                    'message' => 'Ticket no encontrado'
                ]);
            }

            $ticket->delete();

            return response()->json([
                'type' => 'success',
                'message' => 'Ticket eliminado correctamente'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'type' => 'error',
                'message' => 'Error al eliminar: '.$e->getMessage()
            ]);
        }
    }
}
