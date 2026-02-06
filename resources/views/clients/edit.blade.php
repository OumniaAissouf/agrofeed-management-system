@extends('layouts.app1')


@section('content')
    <h1 class="mb-4">Modifier le client</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('clients.update', $client->id) }}" method="POST" class="row g-3">
        @csrf
        @method('PUT')

        <div class="col-md-6">
            <label for="code_client" class="form-label">Code Client</label>
            <input type="text" class="form-control" id="code_client" name="code_client" value="{{ $client->code_client }}" required>
        </div>
        <div class="col-md-6">
            <label for="nom_client" class="form-label">Nom Client</label>
            <input type="text" class="form-control" id="nom_client" name="nom_client" value="{{ $client->nom_client }}" required>
        </div>
        <div class="col-12">
            <button type="submit" class="btn btn-success">Mettre à jour</button>
        </div>
    </form>
@endsection
