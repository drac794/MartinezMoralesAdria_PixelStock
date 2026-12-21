@extends('layouts.app')

@section('content')
    <h1 class="h3 mb-3">{{ $producte->nom }}</h1>

    @if (!$producte->actiu)
        <p class="text-danger fw-bold">Inactiu</p>
    @endif

    <div class="card mb-3">
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">SKU</dt>
                <dd class="col-sm-9">{{ $producte->sku }}</dd>

                <dt class="col-sm-3">Nom</dt>
                <dd class="col-sm-9">{{ $producte->nom }}</dd>

                <dt class="col-sm-3">Plataforma</dt>
                <dd class="col-sm-9">{{ $producte->plataforma->value }}</dd>

                <dt class="col-sm-3">Categoria</dt>
                <dd class="col-sm-9">{{ $producte->categoria?->nom }}</dd>

                <dt class="col-sm-3">Preu de venda</dt>
                <dd class="col-sm-9">{{ number_format($producte->preu_venda, 2, ',', '.') }} €</dd>
            </dl>
        </div>
    </div>

    <a href="{{ route('productes.edit', $producte) }}" class="btn btn-primary">Editar</a>
    @if ($producte->actiu)
        <a href="{{ route('productes.desactivar', $producte) }}" class="btn btn-danger">Desactivar</a>
    @endif
    <a href="{{ route('productes.index') }}" class="btn btn-outline-secondary">Tornar</a>
@endsection
