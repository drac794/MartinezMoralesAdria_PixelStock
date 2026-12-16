<?php

namespace App\Http\Controllers;

use App\Enums\Plataforma;
use App\Models\Categoria;
use App\Models\Producte;
use Illuminate\Http\Request;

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

    public function create()
    {
        return view('productes.create', ['plataformes' => Plataforma::cases(), 'categories' => Categoria::all()]);
    }

    public function store(Request $request)
    {
        Producte::create($request->all());
        return redirect()->route('productes.index');
    }
}
