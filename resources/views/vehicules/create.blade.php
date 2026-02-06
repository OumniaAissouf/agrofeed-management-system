@extends('layouts.app')

@section('title', 'Ajouter un Véhicule')

@section('content')
<div class="container mt-4 d-flex justify-content-center" style="min-height: 60vh;">
    <!-- Card for the form -->
    <div class="card" style="width: 60%;">
        <div class="card-header">
            <h3 class="text-center">Ajouter un Véhicule</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('vehicules.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="matricule">Matricule :</label>
                    <input type="text" class="form-control" id="matricule" name="matricule" required>
                </div>
                <div class="form-group">
                    <label for="proprietaire">Propriétaire :</label>
                    <input type="text" class="form-control" id="proprietaire" name="proprietaire" required>
                </div>
                <div class="form-group">
                    <label for="tare">Tare :</label>
                    <input type="number" class="form-control" id="tare" name="tare" required>
                </div>
                <div class="form-group">
                    <label for="capacite">Capacité :</label>
                    <input type="number" class="form-control" id="capacite" name="capacite" required>
                </div>
                <div class="form-group">
                    <label for="chauffeur_id">Chauffeur :</label>
                    <select class="form-control" id="chauffeur_id" name="chauffeur_id" required>
                        <option value="">Sélectionner un chauffeur</option>
                        @foreach($chauffeurs as $chauffeur)
                            <option value="{{ $chauffeur->id }}">{{ $chauffeur->name }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-success mt-2">Ajouter</button>
                <a href="{{ route('vehicules.index') }}" class="btn btn-secondary mt-3">Annuler</a>

            </form>
        </div>
    </div>
</div>
@endsection
