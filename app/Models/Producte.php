<?php

namespace App\Models;

use App\Enums\Plataforma;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producte extends Model
{
    use HasFactory;

    protected $table = 'productes';

    protected $fillable = ['sku', 'nom', 'plataforma', 'preu_venda', 'categoria_id', 'actiu'];

    protected function casts(): array
    {
        return ['plataforma' => Plataforma::class, 'actiu' => 'boolean'];
    }

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }
}
