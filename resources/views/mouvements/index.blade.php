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


    <form method="GET" action="{{ route('mouvements.index') }}" class="modern-search-form d-flex align-items-center mb-4">
        <input
            type="text"
            name="search"
            class="modern-search-input"
            placeholder="Rechercher..."
            value="{{ $search ?? '' }}">
        <button type="submit" class="modern-search-btn">🔍</button>

    </form>
    </div>
    <a href="{{ route('mouvements.create') }}" class="btn btn-primary mb-3"><i class="bi bi-plus-circle"></i> Ajouter un mouvement</a>
    @if(session('success'))
    <div id="success-alert" class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Code</th>
                    <th>Type de Mouvement</th>
                    <th>Type (Recette/Dépense)</th>
                    <th>Date de création</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($mouvements as $mouvement)
                    <tr>
                        <td>{{ $mouvement->id }}</td>
                        <td>{{ $mouvement->code }}</td>
                        <td>{{ $mouvement->type_mouvement }}</td>
                        <td>
                            <span class="badge {{ $mouvement->mouvement_type == 'recette' ? 'bg-success' : 'bg-danger' }}">
                                {{ ucfirst($mouvement->mouvement_type) }}
                            </span>
                        </td>
                        <td>{{ $mouvement->created_at->format('d/m/Y') }}</td>
                        <td>
                            <a href="{{ route('mouvements.edit', $mouvement->id) }}" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil-square"></i> Modifier
                            </a>

                            <form id="delete-form-{{ $mouvement->id }}" action="{{ route('mouvements.destroy', $mouvement->id) }}" method="POST" style="display: inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn btn-danger btn-sm" onclick="confirmDelete({{ $mouvement->id }})">
                                    <i class="bi bi-trash"></i> Supprimer
                                </button>
                            </form>

                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center">
        {{ $mouvements->links() }}
    </div>
</div>

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

@endsection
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

</body>
</html>
