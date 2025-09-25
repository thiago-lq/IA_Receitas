<?php

namespace App\Http\Controllers;

use App\Models\Receita;
use App\Http\Resources\ReceitaResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ReceitaController extends Controller
{
    public function index()
    {
        return ReceitaResource::collection(Receita::all());
    }

   public function store()
{
    
    $ingredientes = \App\Models\Ingrediente::pluck('nome')->toArray();

    if (empty($ingredientes)) {
        return response()->json(['error' => 'Nenhum ingrediente encontrado no banco'], 404);
    }

    $ingredientesTexto = implode(',', $ingredientes);
    $prompt = "Crie uma receita usando os seguintes ingredientes: {$ingredientesTexto}. e tambem  o
    tempo de preparo";
    $apikey = env('HUGGINGFACE_API_KEY');
    
    $response = Http::timeout(30)->withHeaders([
        'Authorization' => 'Bearer ' . $apikey,
        'Content-Type' => 'application/json',
    ])->post('https://router.huggingface.co/v1/chat/completions', [
        'messages' => [
            [
                'role' => 'user',
                'content' => $prompt
            ]
        ],
        'model' => 'meta-llama/Llama-3.1-8B-Instruct',
        'max_tokens' => 500,
        'temperature' => 0.7,
        'stream' => false
    ]);

    

    $data = $response->json();
    $textoReceita = $data['choices'][0]['message']['content'] ?? null;

    if ($textoReceita) {
        $receita = \App\Models\Receita::create([
            'nome' => "Receita com {$ingredientesTexto}",
            'descricao' => $textoReceita,
        ]);

        return new ReceitaResource($receita);
    }

    return response()->json(['error' => 'Não foi possível gerar a receita'], 500);
}

    public function show($id)
    {
        $receita = Receita::findOrFail($id);
        return new ReceitaResource($receita);
    }

    public function destroy($id)
    {
        $receita = Receita::findOrFail($id);
        $receita->delete();

        return response()->json([
            'message' => 'Receita removida com sucesso!'
        ], 200);
    }
}
