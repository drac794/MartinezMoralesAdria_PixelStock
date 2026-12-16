@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3">Categories</h1>
    </div>

    <table class="table table-striped bg-white">
        <thead>
        <tr>
            <th>Nom</th>
            <th class="text-end">Productes</th>
        </tr>
        </thead>
        <tbody>
        @forelse ($categories as $categoria)
            <tr>
                <td>{{ $categoria->nom }}</td>
                <td class="text-end">{{ $categoria->productes_count }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="2" class="text-muted">No hi ha cap categoria.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
@endsection
