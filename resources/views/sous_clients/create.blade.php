@extends('layouts.app')

@section('content')
<div class="container mt-4 d-flex justify-content-center" style="min-height: 40vh;">
    <!-- Card for the form -->
    <div class="card" style="width: 60%;">
        <div class="card-header">
            <h3>Ajouter un Sous Client</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('sous_clients.store') }}" method="POST">
                @csrf
                <div class="form-row">
                    <!-- Client Principal Input inside Card -->
                    <div class="form-group col-md-6">
                        <label for="nom_client">Client Principal :</label>
                        <select class="form-control @error('nom_client') is-invalid @enderror" id="nom_client" name="nom_client" required>
                            @foreach($clients as $client)
                                <option value="{{ $client->id }}">{{ $client->nom_client }}</option>
                            @endforeach
                        </select>
                        @error('nom_client')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Sous Client Input inside Card -->
                    <div class="form-group col-md-6">
                        <label for="sous_client">Sous Client :</label>
                        <input type="text" class="form-control @error('sous_client') is-invalid @enderror" id="sous_client" name="sous_client" required>
                        @error('sous_client')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>

                <button type="submit" class="btn btn-primary mt-3">Ajouter</button>
                <a href="{{ route('sous_clients.index') }}" class="btn btn-secondary mt-3">Annuler</a>

            </form>
        </div>
    </div>
</div>
@endsection
