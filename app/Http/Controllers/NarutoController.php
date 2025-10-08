<?php

namespace App\Http\Controllers;

use App\Models\Naruto;
use Illuminate\Http\Request;

class NarutoController extends Controller
{
    // Listar todos os personagens
    public function index()
    {
        return response()->json(Naruto::all());
    }

    // Criar um novo personagem
    public function store(Request $request)
    {
        $data = $request->validate([
            'nome' => 'required|string|max:100',
            'aldeia' => 'nullable|string|max:50',
            'rank' => 'nullable|string|max:50',
            'natureza_chakra' => 'nullable|string|max:50',
            'cla' => 'nullable|string|max:50',
        ]);

        $personagem = Naruto::create($data);

        return response()->json($personagem, 201);
    }

    // Mostrar um personagem específico
    public function show($id)
    {
        $personagem = Naruto::findOrFail($id);
        return response()->json($personagem);
    }

    // Atualizar um personagem
    public function update(Request $request, $id)
    {
        $personagem = Naruto::findOrFail($id);

        $data = $request->validate([
            'nome' => 'sometimes|string|max:100',
            'aldeia' => 'nullable|string|max:50',
            'rank' => 'nullable|string|max:50',
            'natureza_chakra' => 'nullable|string|max:50',
            'cla' => 'nullable|string|max:50',
        ]);

        $personagem->update($data);

        return response()->json($personagem);
    }

    // Deletar um personagem
    public function destroy($id)
    {
        $personagem = Naruto::findOrFail($id);
        $personagem->delete();

        return response()->json(['message' => 'Personagem deletado com sucesso.']);
    }
}
