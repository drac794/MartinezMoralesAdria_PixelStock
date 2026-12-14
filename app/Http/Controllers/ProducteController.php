<?php

namespace App\Http\Controllers;

use App\Enums\Plataforma;
use App\Models\Producte;

class ProducteController extends Controller
{
    public function index()
    {
        $productes = Producte::orderBy('nom')->get();
        $titol = 'Productes';
        return view('productes.index', compact('productes', 'titol'));
    }

    public function perPlataforma(Plataforma $plataforma)
    {
        $productes = Producte::where('plataforma', $plataforma)->orderBy('nom')->get();
        $titol = 'Productes de ' . $plataforma->value;
        return view('productes.index', compact('productes', 'titol'));
    }
}
