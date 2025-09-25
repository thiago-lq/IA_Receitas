<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class IngredienteResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'nome' => $this->nome,
            'quantidade' => $this->quantidade,
            'unidade_medida' => $this->unidade_medida,
             
        ];
    }
}
