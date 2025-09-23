<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ingredientes extends Model
{
    use HasFactory;

    protected $fillable = [
        'nome',
    ];

    public function receitas() {
        return $this->belongsToMany(Receita::class)
                    ->withPivot('quantidade', 'unidade_medida')
                    ->withTimestamps();
    }
}
