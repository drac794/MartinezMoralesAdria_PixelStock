<?php

namespace App\Http\Controllers;

use App\Enums\Plataforma;
use App\Models\Categoria;
use App\Models\Producte;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProducteController extends Controller
{
    public function index()
    {
        $productes = Producte::where('actiu', true)->orderBy('nom')->get();
        $titol = 'Productes';
        return view('productes.index', compact('productes', 'titol'));
    }

    public function perPlataforma(Plataforma $plataforma)
    {
        $productes = Producte::where('actiu', true)->where('plataforma', $plataforma)->orderBy('nom')->get();
        $titol = 'Productes de ' . $plataforma->value;
        return view('productes.index', compact('productes', 'titol'));
    }

    public function create()
    {
        return view('productes.create', ['plataformes' => Plataforma::cases(), 'categories' => Categoria::all()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sku' => ['required', 'max:12', 'unique:productes,sku', 'regex:/^[A-Za-z]+-[0-9]{4}$/'],
            'nom' => 'required|max:100',
            'plataforma' => ['required', Rule::enum(Plataforma::class)],
            'categoria_id' => 'required|exists:categories,id',
            'preu_venda' => 'required|numeric|gt:0',
        ], [
            'sku.regex' => 'El SKU ha de tenir el format LLETRES-0000, per exemple NES-0001.',
        ]);

        $validated['sku'] = strtoupper($validated['sku']);

        Producte::create($validated);
        return redirect()->route('productes.index')->with('success', 'Producte creat');
    }

    public function show(Producte $producte)
    {
        return view('productes.show', compact('producte'));
    }

    public function edit(Producte $producte)
    {
        return view('productes.edit', ['producte' => $producte, 'plataformes' => Plataforma::cases(), 'categories' => Categoria::all()]);
    }

    public function update(Request $request, Producte $producte)
    {
        $validated = $request->validate([
            'sku' => ['required', 'max:12', Rule::unique('productes', 'sku')->ignore($producte->id), 'regex:/^[A-Za-z]+-[0-9]{4}$/'],
            'nom' => 'required|max:100',
            'plataforma' => ['required', Rule::enum(Plataforma::class)],
            'categoria_id' => 'required|exists:categories,id',
            'preu_venda' => 'required|numeric|gt:0',
        ], [
            'sku.regex' => 'El SKU ha de tenir el format LLETRES-0000, per exemple NES-0001.',
        ]);

        $validated['sku'] = strtoupper($validated['sku']);

        $producte->update($validated);
        return redirect()->route('productes.show', $producte)->with('success', 'Producte actualitzat');
    }

    public function desactivar(Producte $producte)
    {
        $producte->actiu = false;
        $producte->save();
        return redirect()->route('productes.index')->with('success', 'Producte desactivat');
    }
}
