@extends('layouts.app')

@section('content')
<div class="container">



    <form method="GET" action="{{ route('frais_de_transportes.index') }}" class="modern-search-form d-flex align-items-center">
        <input
            type="text"
            name="search"
            class="modern-search-input"
            placeholder="Rechercher..."
            value="{{ $search ?? '' }}">
        <button type="submit" class="modern-search-btn">🔍</button>

    </form>


    <a href="{{ route('frais_de_transportes.create') }}" class="btn btn-primary mb-3">Ajouter un Frais de Transport</a>
    @if(session('success'))
    <div id="success-alert" class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover">
            <thead class="table-dark">
            <tr>
                <th>Code</th>
                <th>Libellé</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($frais_de_transportes as $frais)
                <tr>
                    <td>{{ $frais->code }}</td>
                    <td>{{ $frais->libllé }}</td>
                    <td>
                        <a href="{{ route('frais_de_transportes.edit', $frais->id) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i> Modifier
                        </a>

                        <form id="delete-form-{{ $frais->id }}" action="{{ route('frais_de_transportes.destroy', $frais->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="btn btn-danger btn-sm" onclick="confirmDelete({{ $frais->id }})">
                                <i class="fas fa-trash"></i> Supprimer
                            </button>
                        </form>

                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $frais_de_transportes->links() }}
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
