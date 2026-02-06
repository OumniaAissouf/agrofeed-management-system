<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>


@extends('layouts.app')

@section('title', 'Liste des Types de Véhicules')

@section('content')
<div class="container-fluid p-0">
    <div class="row g-0">

        <div class="container">




            <!-- Formulaire de recherche -->
            <form method="GET" action="{{ route('types.index') }}" class="modern-search-form d-flex align-items-center">
                <input
                    type="text"
                    name="search"
                    class="modern-search-input"
                    placeholder="Rechercher..."
                    value="{{ $search ?? '' }}">
                <button type="submit" class="modern-search-btn">🔍</button>

            </form>

            <a href="{{ route('types.create') }}" class="btn btn-primary mb-3">
                <i class="fas fa-plus"></i> Ajouter un Type
            </a>
            @if(session('success'))
            <div id="success-alert" class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
            <!-- Table -->
            <div class="table-responsive mt-4">
                @if($types->isEmpty())
                    <p>Aucun type  trouvé. Essayez de modifier vos critères de recherche.</p>
                @else
                    <!-- Tableau des bandes -->
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover">
            <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Nom du Type</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($types as $type)
                                <tr>
                                    <td>{{ $type->id }}</td>
                                    <td>{{ $type->name }}</td>
                                    <td>
                                        <a href="{{ route('types.edit', $type->id) }}" class="btn btn-warning btn-sm">
                                            <i class="fas fa-edit"></i> Modifier
                                        </a>

                                        <form id="delete-form-{{ $type->id }}" action="{{ route('types.destroy', $type->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-danger btn-sm" onclick="confirmDelete({{ $type->id }})">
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
    </div>
</div>

@endsection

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

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>
</html>
