@extends('layouts.app')

@section('content')
<div class="container mt-4 d-flex justify-content-center" style="min-height: 40vh;">
    <!-- Card for the form -->
    <div class="card" style="width: 60%;">
        <div class="card-header">
            <h3>Ajouter un Transporteur</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('transporteurs.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="name">Nom Complet :</label>
                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required>
                </div>
                <div class="form-group">
                    <label for="CIN">Numéro CIN :</label>
                    <input type="text" class="form-control" id="CIN" name="CIN" value="{{ old('CIN') }}" required>
                </div>
                <div class="form-group">
                    <label for="adresse">Adresse :</label>
                    <input type="text" class="form-control" id="adresse" name="adresse" value="{{ old('adresse') }}" required>
                </div>
                <button type="submit" class="btn btn-primary mt-2">Ajouter</button>
                <a href="{{ route('transporteurs.index') }}" class="btn btn-secondary mt-3">Annuler</a>

            </form>
        </div>
    </div>
</div>
@endsection
