<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Receita;

class Ingrediente extends Model
{
    use HasFactory;

    protected $fillable = [
        'nome',
        'quantidade',
        'unidade_medida'
    ];

    public function receitas() {
        return $this->belongsToMany(Receita::class)
                    ->withPivot('quantidade', 'unidade_medida')
                    ->withTimestamps();
    }
}
