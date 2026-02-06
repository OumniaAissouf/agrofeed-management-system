@extends('layouts.app')

@section('title', 'Liste des Souches')

@section('content')
<div class="container-fluid p-0">
    <div class="row g-0">

        <form method="GET" action="{{ route('souches.index') }}" class="modern-search-form d-flex align-items-center">
            <input
                type="text"
                name="search"
                class="modern-search-input"
                placeholder="Rechercher..."
                value="{{ $search ?? '' }}">
            <button type="submit" class="modern-search-btn">🔍</button>

        </form>



        <div class="my-3">
            <a href="{{ route('souches.create') }}" class="btn btn-success">
                <i class="fas fa-plus"></i> Ajouter une Souch
            </a>
        </div>
        @if(session('success'))
        <div id="success-alert" class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
        <!-- Table -->
        <!-- Tableau des bandes -->
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover">
            <thead class="table-dark">
                    <tr>
                        <th>Nom de la Souch</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($souches as $souch)
                    <tr>
                        <td>{{ $souch->souch }}</td>
                        <td>
                            <a href="{{ route('souches.edit', $souch->id) }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i> Modifier
                            </a>
                            <form id="delete-form-{{ $souch->id }}" action="{{ route('souches.destroy', $souch->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn btn-danger btn-sm" onclick="confirmDelete({{ $souch->id }})">
                                    <i class="fas fa-trash-alt"></i> Supprimer
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-4">
            {{ $souches->links() }}
        </div>
    </div>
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

