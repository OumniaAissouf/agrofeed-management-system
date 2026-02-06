<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>


@extends('layouts.app')

@section('title', 'Liste des Véhicules')

@section('content')

<div class="container">
    <form method="GET" action="{{ route('vehicules.index') }}" class="modern-search-form d-flex align-items-center">
        <input
            type="text"
            name="search"
            class="modern-search-input"
            placeholder="Rechercher..."
            value="{{ $search ?? '' }}">
        <button type="submit" class="modern-search-btn">🔍</button>

    </form>
    <a href="{{ route('vehicules.create') }}" class="btn btn-primary mb-3">
        <i class="fas fa-plus"></i> Ajouter un Véhicule
    </a>
    @if(session('success'))
    <div id="success-alert" class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
    <div class="table-responsive mt-4">
        @if($vehicules->isEmpty())
            <p>Aucun véhicule trouvé. Essayez de modifier vos critères de recherche.</p>
        @else
            <!-- Tableau des bandes -->
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover">
            <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Matricule</th>
                        <th>Propriétaire</th>
                        <th>Tare</th>
                        <th>Capacité</th>
                        <th>Chauffeur</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($vehicules as $vehicule)
                        <tr>
                            <td>{{ $vehicule->id }}</td>
                            <td>{{ $vehicule->matricule }}</td>
                            <td>{{ $vehicule->proprietaire }}</td>
                            <td>{{ $vehicule->tare }} kg</td>
                            <td>{{ $vehicule->capacite }} kg</td>
                            <td>{{ $vehicule->chauffeur->name ?? 'Aucun' }}</td>
                            <td>
                                <!-- Bouton Modifier -->
                                <a href="{{ route('vehicules.edit', $vehicule->id) }}" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i> Modifier
                                </a>

                                <!-- Supprimer -->
                                <form action="{{ route('vehicules.destroy', $vehicule->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash-alt"></i> Supprimer
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
@endsection
</body>
</html>
