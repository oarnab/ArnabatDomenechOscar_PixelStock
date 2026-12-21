@extends('layouts.app')

@section('content')
    <h1 class="h3">Productes @isset($plataforma) de {{ $plataforma->value }} @endisset @isset($categoria) de {{ $categoria->nom }} @endisset</h1>
    <p class="text-muted">{{ $productes->count() }} productes</p>

    <table class="table table-striped bg-white">
        <thead>
        <tr>
            <th>SKU</th>
            <th>Nom</th>
            <th>Plaforma</th>
            <th>Categoria</th>
            <th class="text-end">Preu</th>
        </tr>
        </thead>
        <tbody>
        @forelse ($productes as $producte)
            <tr>
                <td>{{ $producte->sku }}</td>
                <td>{{ $producte->nom }}</td>
                <td><a href={{ route('productes.plataforma', $producte->plataforma->value) }}>{{ $producte->plataforma->value }}</a></td>
                <td>@if ($producte->categoria) <a href={{ route('productes.categoria', $producte->categoria->nom) }}>{{ $producte->categoria?->nom }}</a> @else - @endif</td>
                <td class="text-end">{{ number_format($producte->preu_venda, 2, ',', '.') }} €</td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="text-muted">No hi ha cap producte.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
@endsection
