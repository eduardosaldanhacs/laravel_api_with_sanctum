<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;

class ClientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //returnar todos clientes 
        return response()->json(Client::all(), 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //validar o request
        $request->validate([
            'name' => 'required',
            'email' => 'required|unique:clients', //unico na tabela dos clients
            'phone' => 'required'
        ]);

        //adicionar novo cliente
        $client = Client::create($request->all());

        return response()->json(
            [
                'message' => 'Cliente criado com sucesso',
                'data' => $client,
            ], 201
        );
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //buscar um cliente
        $client = Client::find($id);
        if ($client) {
            return response()->json($client, 200);
        } else {
            return response()->json(['message' => 'Cliente não encontrado'], 404);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:clients,email,'.$id, //unico na tabela dos clients exceto o proprio cliente
            'phone' => 'required'
        ]);

        $client = Client::find($id);

        if ($client) {
            $client->update($request->all());
            return response()->json([
                'message' => 'Cliente atualizado com sucesso',
                'data' => $client
            ], 200);
        } else {
            return response()->json(['message' => 'Cliente não encontrado'], 404);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //deletar um cliente
        $cliente = Client::find($id);
        if ($cliente) {
            $cliente->delete();
            return response()->json(['message' => 'Cliente deletado com sucesso'], 200);
        } else {
            return response()->json(['message' => 'Cliente não encontrado'], 404);
        }
    }
}
