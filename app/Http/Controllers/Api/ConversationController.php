<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use Illuminate\Http\Request;

class ConversationController extends Controller
{
    /**
     * Listar todas las conversaciones
     */
    public function index(Request $request)
    {
        $query = Conversation::with(['contact', 'assignedUser'])
            ->orderBy('last_message_at', 'desc');

        // Filtro opcional por estado
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filtro opcional por usuario asignado
        if ($request->has('assigned_user_id')) {
            $query->where('assigned_user_id', $request->assigned_user_id);
        }

        $conversations = $query->paginate(20);

        return response()->json($conversations);
    }

    /**
     * Crear una conversación
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'contact_id' => 'required|exists:contacts,id',
            'assigned_user_id' => 'nullable|exists:users,id',
            'status' => 'sometimes|in:open,pending,closed',
        ]);

        $conversation = Conversation::create($validated);

        return response()->json(
            $conversation->load(['contact', 'assignedUser']),
            201
        );
    }

    /**
     * Ver una conversación específica con sus mensajes
     */
    public function show(Conversation $conversation)
    {
        $conversation->load([
            'contact',
            'assignedUser',
            'messages' => function ($query) {
                $query->orderBy('created_at', 'asc');
            }
        ]);

        return response()->json($conversation);
    }

    /**
     * Actualizar una conversación
     */
    public function update(Request $request, Conversation $conversation)
    {
        $validated = $request->validate([
            'assigned_user_id' => 'nullable|exists:users,id',
            'status' => 'sometimes|in:open,pending,closed',
        ]);

        $conversation->update($validated);

        return response()->json(
            $conversation->load(['contact', 'assignedUser'])
        );
    }

    /**
     * Eliminar una conversación
     */
    public function destroy(Conversation $conversation)
    {
        $conversation->delete();

        return response()->json(null, 204);
    }
}