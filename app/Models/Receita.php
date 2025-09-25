<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Ingrediente;
class Receita extends Model
{
    use HasFactory;

    protected $fillable = [
        'nome',
        'descricao'
    ];

    public function ingredientes() {
        return $this->belongsToMany(Ingrediente::class)
                    ->withPivot('quantidade', 'unidade_medida')
                    ->withTimestamps();
    }
}
