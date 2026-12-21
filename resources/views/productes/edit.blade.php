@extends('layouts.app')

@section('content')
    <h1 class="h3 mb-3">Editar {{ $producte->nom }}</h1>

    <form method="POST" action="{{ route('productes.update', $producte) }}" class="card card-body">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">SKU</label>
            <input type="text" name="sku" class="form-control" value="{{ old('sku', $producte->sku) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Nom</label>
            <input type="text" name="nom" class="form-control" value="{{ old('nom', $producte->nom) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Plataforma</label>
            <select name="plataforma" class="form-select">
                @foreach ($plataformes as $plataforma)
                    <option value="{{ $plataforma->value }}" @selected(old('plataforma', $producte->plataforma->value) == $plataforma->value)>{{ $plataforma->value }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Categoria</label>
            <select name="categoria_id" class="form-select">
                @foreach ($categories as $categoria)
                    <option value="{{ $categoria->id }}" @selected(old('categoria_id', $producte->categoria_id) == $categoria->id)>{{ $categoria->nom }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Preu de venda</label>
            <input type="number" step="0.01" name="preu_venda" class="form-control" value="{{ old('preu_venda', $producte->preu_venda) }}">
        </div>

        <div>
            <button type="submit" class="btn btn-success">Desar</button>
            <a href="{{ route('productes.show', $producte) }}" class="btn btn-outline-secondary">Cancel·lar</a>
        </div>
    </form>
@endsection
