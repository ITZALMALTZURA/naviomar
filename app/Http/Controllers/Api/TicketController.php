<?php

namespace App\Http\Controllers\Api;

use App\Models\Ticket;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\TicketRequest;

class TicketController extends Controller
{
    public function index()
    {
        try {
            $tickets = Ticket::orderBy('estatus', 'desc')->get();
            return response()->json($tickets, 200);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error al obtener las Tickets',
                'details' => $e->getMessage()
            ], 500);
        }
    }

    public function store(TicketRequest $request)
    {
        try {
            $ticket = Ticket::create($request->validated());

            return response()->json([
                'message' => 'Ticket creado',
                'ticket' => $ticket
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'error' => 'Validación fallida',
                'details' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error al crear el Ticket',
                'details' => $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $ticket = Ticket::find($id);

            if (!$ticket) {
                return response()->json([
                    'status' => 'error',
                    'data' => 'Ticket no encontrado'
                ], 404);
            }

            return response()->json([
                'status' => 'ok',
                'data' => $ticket
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'error' => 'Ticket no encontrado'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error al buscar el Ticket',
                'details' => $e->getMessage()
            ], 500);
        }
    }

    public function update(TicketRequest $request, $id)
    {
        try {
            $ticket = Ticket::find($id);

            if (!$ticket) {
                return response()->json([
                    'status' => 'error',
                    'data' => 'Ticket no encontrado'
                ], 404);
            }

            $ticket->update($request->validated());

            return response()->json([
                'status' => 'ok',
                'data' => $ticket
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'error' => 'Ticket no encontrado'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error al actualizar el Ticket',
                'details' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $ticket = Ticket::find($id);

            if (!$ticket) {
                return response()->json([
                    'status' => 'error',
                    'data' => 'Ticket no encontrado'
                ], 404);
            }

            $ticket->delete();

            return response()->json([
                'status' => 'ok',
                'data' => 'Ticket eliminado correctamente'
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'error' => 'Ticket no encontrado'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error al eliminar el Ticket',
                'details' => $e->getMessage()
            ], 500);
        }
    }

    public function updateStatus($id)
    {
        try {
            $ticket = Ticket::find($id);

            if (!$ticket) {
                return response()->json([
                    'status' => 'error',
                    'data' => 'Ticket no encontrado'
                ], 404);
            }

            $ticket->estatus = request('estatus');
            $ticket->save();

            return response()->json([
                'status' => 'ok',
                'data' => $ticket
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'error' => 'Ticket no encontrado'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error al actualizar el Ticket',
                'details' => $e->getMessage()
            ], 500);
        }
    }
}
