@extends('layouts.app')

@section('content')
<div class="container">
    <form method="GET" action="{{ route('consommations.index') }}" class="modern-search-form d-flex align-items-center mb-4">
        <input
            type="text"
            name="search"
            class="modern-search-input"
            placeholder="Rechercher..."
            value="{{ $search ?? '' }}">
        <button type="submit" class="modern-search-btn">🔍</button>

    </form>

    </div>
    <a href="{{ route('consommations.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Ajouter une consommation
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
                <th>ID</th>
                <th>Souch</th>
                <th>Type</th>
                <th>Version</th>
                <th>De</th>
                <th>À</th>
                <th>Consommation</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($consommations as $consommation)
                <tr>
                    <td>{{ $consommation->id }}</td>
                    <td>{{ $consommation->souch->souch ?? 'N/A' }}</td>
                    <td>{{ $consommation->type ?? 'Non défini' }}</td>
                    <td>{{ $consommation->Version }}</td>
                    <td>{{ $consommation->De }}</td>
                    <td>{{ $consommation->à }}</td>
                    <td>{{ $consommation->consommation }}kg</td>
                    <td>
                        <a href="{{ route('consommations.edit', $consommation->id) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i> Modifier
                        </a>
                        <form id="delete-form-{{ $consommation->id }}" action="{{ route('consommations.destroy', $consommation->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="btn btn-danger btn-sm" onclick="confirmDelete({{ $consommation->id }})">
                                <i class="fas fa-trash"></i> Supprimer
                            </button>
                        </form>

                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    {{ $consommations->links() }}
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
            confirmButtonText: ' Oui, supprimer',
            cancelButtonText: ' Annuler',
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById(`delete-form-${id}`).submit();
            }
        });
    }
</script>
