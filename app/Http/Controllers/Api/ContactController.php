<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * Listar todos los contactos
     */
    public function index()
    {
        $contacts = Contact::orderBy('created_at', 'desc')->paginate(20);

        return response()->json($contacts);
    }

    /**
     * Crear un nuevo contacto
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'whatsapp_id' => 'required|string|unique:contacts,whatsapp_id',
            'phone' => 'required|string',
            'name' => 'nullable|string|max:255',
            'profile_name' => 'nullable|string|max:255',
        ]);

        $contact = Contact::create($validated);

        return response()->json($contact, 201);
    }

    /**
     * Ver un contacto específico
     */
    public function show(Contact $contact)
    {
        return response()->json($contact);
    }

    /**
     * Actualizar un contacto
     */
    public function update(Request $request, Contact $contact)
    {
        $validated = $request->validate([
            'phone' => 'sometimes|string',
            'name' => 'nullable|string|max:255',
            'profile_name' => 'nullable|string|max:255',
        ]);

        $contact->update($validated);

        return response()->json($contact);
    }

    /**
     * Eliminar un contacto
     */
    public function destroy(Contact $contact)
    {
        $contact->delete();

        return response()->json(null, 204);
    }
}