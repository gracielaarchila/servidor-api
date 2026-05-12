<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    /**
     * Listar mensajes (filtrados por conversación)
     */
    public function index(Request $request)
    {
        $request->validate([
            'conversation_id' => 'required|exists:conversations,id',
        ]);

        $messages = Message::where('conversation_id', $request->conversation_id)
            ->orderBy('created_at', 'asc')
            ->paginate(50);

        return response()->json($messages);
    }

    /**
     * Crear (enviar) un nuevo mensaje
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'conversation_id' => 'required|exists:conversations,id',
            'type' => 'sometimes|in:text,image,document,audio,video,template',
            'content' => 'required_if:type,text|nullable|string',
            'media_url' => 'required_unless:type,text|nullable|url',
            'metadata' => 'nullable|array',
        ]);

        // Forzamos los valores por defecto
        $validated['direction'] = 'outbound';
        $validated['status'] = 'pending';
        $validated['type'] = $validated['type'] ?? 'text';

        $message = Message::create($validated);

        // Actualizamos la fecha del último mensaje en la conversación
        Conversation::where('id', $validated['conversation_id'])
            ->update(['last_message_at' => now()]);

        // TODO: Aquí más adelante llamaremos al servicio de WhatsApp
        // para enviar el mensaje real a Meta

        return response()->json($message, 201);
    }

    /**
     * Ver un mensaje específico
     */
    public function show(Message $message)
    {
        return response()->json($message);
    }

    /**
     * Actualizar un mensaje (principalmente el estado)
     */
    public function update(Request $request, Message $message)
    {
        $validated = $request->validate([
            'status' => 'sometimes|in:pending,sent,delivered,read,failed',
            'whatsapp_message_id' => 'sometimes|string',
        ]);

        $message->update($validated);

        return response()->json($message);
    }

    /**
     * Eliminar un mensaje
     */
    public function destroy(Message $message)
    {
        $message->delete();

        return response()->json(null, 204);
    }
}