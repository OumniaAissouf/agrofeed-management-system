@extends('layouts.app')

@section('content')
<div class="container mt-4 d-flex justify-content-center" style="min-height: 40vh;">
    <!-- Card for the form -->
    <div class="card" style="width: 60%;">
        <div class="card-header">
            <h3>Modifier le Transporteur</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('transporteurs.update', $transporteur->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="name">Nom Complet :</label>
                    <input type="text" class="form-control" id="name" name="name" value="{{ $transporteur->name }}" required>
                </div>
                <div class="form-group">
                    <label for="CIN">Numéro CIN :</label>
                    <input type="text" class="form-control" id="CIN" name="CIN" value="{{ $transporteur->CIN }}" required>
                </div>
                <div class="form-group">
                    <label for="adresse">Adresse :</label>
                    <input type="text" class="form-control" id="adresse" name="adresse" value="{{ $transporteur->adresse }}" required>
                </div>
                <button type="submit" class="btn btn-warning mt-2">Modifier</button>
                <a href="{{ route('transporteurs.index') }}" class="btn btn-secondary mt-3">Annuler</a>

            </form>
        </div>
    </div>
</div>
@endsection
