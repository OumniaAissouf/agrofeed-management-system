@extends('layouts.app')

@section('content')
<div class="container mt-4 d-flex justify-content-center" style="min-height: 40vh;">
    <!-- Card for the form -->
    <div class="card" style="width: 60%;">
        <div class="card-header">
            <h3>Modifier le Sous Client</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('sous_clients.update', $sous_client->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label for="nom_client">Client Principal :</label>
                    <select class="form-control" id="nom_client" name="nom_client" required>
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}" {{ $client->id == $sous_client->client_id ? 'selected' : '' }}>
                                {{ $client->nom_client }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="sous_client">Sous Client :</label>
                    <input type="text" class="form-control" id="sous_client" name="sous_client" value="{{ $sous_client->sous_client }}" required>
                </div>
                <button type="submit" class="btn btn-warning mt-2">Modifier</button>
                <a href="{{ route('sous_clients.index') }}" class="btn btn-secondary mt-3">Annuler</a>

            </form>
        </div>
    </div>
</div>
@endsection
