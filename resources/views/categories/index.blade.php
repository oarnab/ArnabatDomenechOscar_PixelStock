@extends('layouts.app')

@section('content')
    <h1 class="h3">Categories</h1>

    <table class="table table-striped bg-white">
        <thead>
        <tr>
            <th>Nom</th>
            <th>Productes</th>
        </tr>
        </thead>
        <tbody>
        @forelse ($categories as $categoria)
            <tr>
                <td><a href={{ route('productes.categoria', $categoria->nom) }}>{{ $categoria->nom }}</a></td>
                <td>{{ $categoria->productes_count }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="text-muted">No hi ha cap categoria.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
@endsection
