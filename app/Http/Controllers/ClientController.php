<?php

namespace App\Http\Controllers;

use App\Models\client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    /**
     * Listar todos los clientes
     */
    public function index()
    {
        $clients = client::all();

        return response()->json($clients, 200);
    }

    /**
     * Registrar un nuevo cliente
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'rut' => 'required|unique:clients',
            'name' => 'required',
            'last_name' => 'required',
            'email' => 'required|email|unique:clients',
            'phone' => 'required'
        ]);

        $client = client::create($validated);

        return response()->json([
            'message' => 'Client created successfully',
            'data' => $client
        ], 201);
    }

    /**
     * Obtener cliente por ID
     */
    public function show($id)
    {
        $client = client::find($id);

        if (!$client) {
            return response()->json([
                'message' => 'Client not found'
            ], 404);
        }

        return response()->json($client, 200);
    }

    /**
     * Actualizar cliente
     */
    public function update(Request $request, $id)
    {
        $client = Client::find($id);

        if (!$client) {
            return response()->json([
                'message' => 'Client not found'
            ], 404);
        }

        $validated = $request->validate([
            'rut' => 'required|unique:clients,rut,' . $id,
            'name' => 'required',
            'last_name' => 'required',
            'email' => 'required|email|unique:clients,email,' . $id,
            'phone' => 'required'
        ]);

        $client->update($validated);

        return response()->json([
            'message' => 'Client updated successfully',
            'data' => $client
        ], 200);
    }

    /**
     * Desactivar cliente 
     */
    public function destroy($id)
    {
        $client = client::find($id);

        if (!$client) {
            return response()->json([
                'message' => 'Client not found'
            ], 404);
        }

        $client->status = 'inactive';
        $client->save();

        return response()->json([
            'message' => 'Client deactivated successfully',
            'data' => $client
        ], 200);
    }
}