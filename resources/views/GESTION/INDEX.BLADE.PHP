@extends('layouts.app')
<head><link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.0/dist/sweetalert2.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.0/dist/sweetalert2.all.min.js"></script>

</head>
@section('content')
<div class="container">


    <form method="GET" action="{{ route('GESTION.index') }}" class="modern-search-form d-flex align-items-center mb-4">
        <input
            type="text"
            name="search"
            class="modern-search-input"
            placeholder="Rechercher..."
            value="{{ $search ?? '' }}">
        <button type="submit" class="modern-search-btn">🔍</button>

    </form>
    </div><body>

</body>
    <a href="{{ route('GESTION.create') }}" class="btn btn-primary mb-3">
        <i class="fas fa-plus"></i> Nouveau
    </a>
    @if(session('success'))
    <div id="success-alert" class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover">
            <thead class="table-dark">
            <tr>
                <th>Type Mouvement</th>
                <th>Commentaire</th>
                <th>Date</th>
                <th>Montant</th>
                <th>Type</th>
                <th>N° Facture</th>
                <th>Exp Sage</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($mouvements as $mouvement)
            <tr>
                <td>{{ $mouvement->type_mouvement }}</td>
                <td>{{ $mouvement->commentaire }}</td>
                <td>{{ $mouvement->date }}</td>
                <td>{{ $mouvement->montant }}</td>
                <td>{{ $mouvement->type }}</td>
                <td>{{ $mouvement->numero_facture }}</td>
                <td>
                    <i class="fas fa-check-circle" style="color: {{ $mouvement->exp_sage ? 'green' : 'red' }}"></i>
                    {{ $mouvement->exp_sage ? "OUI" : "NON" }}
                </td>
                <td>
                    <a href="{{ route('GESTION.edit', $mouvement->id) }}" class="btn btn-warning btn-sm">
                        <i class="fas fa-edit"></i> Modifier
                    </a>

                    <form id="delete-form-{{ $mouvement->id }}" action="{{ route('GESTION.destroy', $mouvement->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="btn btn-danger btn-sm" onclick="confirmDelete({{ $mouvement->id }})">
                            <i class="fas fa-trash-alt"></i> Supprimer
                        </button>
                    </form>

                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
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
