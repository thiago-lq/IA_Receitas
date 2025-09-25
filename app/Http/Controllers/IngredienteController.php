<?php

namespace App\Http\Controllers;

use App\Models\Ingrediente;
use Illuminate\Http\Request;
use App\Http\Resources\IngredienteResource;

class IngredienteController extends Controller
{
    public function index()
    {
        return IngredienteResource::collection(Ingrediente::all());
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
            'quantidade' => 'required|integer|min:1',
            'unidade_medida' => 'required|string|max:50',
        ]);

        $ingrediente = Ingrediente::create($request->all());

        return new IngredienteResource($ingrediente);
    }

    public function show($id)
    {
        $ingrediente = Ingrediente::findOrFail($id);
        return new IngredienteResource($ingrediente);
    }

    public function update(Request $request, $id) {
        $request->validate([
            'nome' => 'sometimes|required|string|max:50',
            'quantidade' => 'sometimes|required|integer|min:1',
            'unidade_medida' => 'sometimes|required|string|max:50'
        ]);

        $ingrediente = Ingrediente::findOrFail($id);
        $ingrediente->update($request->all());

        return new IngredienteResource($ingrediente);
    }

   public function buscar(Request $request) {
    $nome = $request->query('nome');

    $ingredientes = Ingrediente::where('nome', 'like', "%{$nome}%")->get();

    return IngredienteResource::collection($ingredientes);
}

    public function destroy($id)
    {
         $ingrediente = Ingrediente::findOrFail($id);
         $ingrediente->delete();

         return response()->json([
        'message' => 'Ingrediente removido com sucesso!'
    ], 200);
    }
}
