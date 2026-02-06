<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>


@extends('layouts.app')

@section('content')
<div class="container">
<form method="GET" action="{{ route('sous_clients.index') }}" class="modern-search-form d-flex align-items-center mb-4">
    <input
        type="text"
        name="search"
        class="modern-search-input"
        placeholder="Rechercher..."
        value="{{ $search ?? '' }}">
    <button type="submit" class="modern-search-btn">🔍</button>

</form>




    </div>
        <a href="{{ route('sous_clients.create') }}" class="btn btn-primary mb-3">Ajouter un Sous Client</a>
        @if(session('success'))
        <div id="success-alert" class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif

        <!-- Tableau des bandes -->
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Client Principal</th>
                    <th>Sous Client</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($sous_clients as $sous_client)
                    <tr>
                        <td>{{ $sous_client->id }}</td>
                        <td>{{ $sous_client->client->nom_client ?? 'Non disponible' }}</td>
                        <td>{{ $sous_client->sous_client }}</td>
                        <td>
                            <a href="{{ route('sous_clients.edit', $sous_client->id) }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i> Éditer
                            </a>

                            <form id="delete-form-{{ $sous_client->id }}" action="{{ route('sous_clients.destroy', $sous_client->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn btn-danger btn-sm" onclick="confirmDelete({{ $sous_client->id }})">
                                    <i class="fas fa-trash"></i> Supprimer
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $sous_clients->links() }}
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmDelete(id) {
            Swal.fire({
                title: 'Êtes-vous sûr ?',
                text: "Cette action est irréversible !",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Oui, supprimer',
                cancelButtonText: 'Annuler'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(`delete-form-${id}`).submit();
                }
            });
        }
    </script>
@endsection
</body>
</html>
