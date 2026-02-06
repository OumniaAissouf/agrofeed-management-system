@extends('layouts.app')

@section('content')
<div class="container">

    <form method="GET" action="{{ route('eleveurs.index') }}" class="modern-search-form d-flex align-items-center mb-4">
        <input
            type="text"
            name="search"
            class="modern-search-input"
            placeholder="Rechercher..."
            value="{{ $search ?? '' }}">
        <button type="submit" class="modern-search-btn">🔍</button>

    </form>



    <a href="{{ route('eleveurs.create') }}" class="btn btn-primary mb-3">Ajouter Éleveur</a>
    @if(session('success'))
    <div id="success-alert" class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover">
            <thead class="table-dark">
            <tr>
                <th>Client</th>
                <th>Code Éleveur</th>
                <th>Ferme</th>
                <th>Adresse</th>
                <th>Téléphone</th>
                <th>Fax</th>
                <th>KILOM</th>
                <th>Code Postal</th>
                <th>Commune</th>
                <th>Gestion Bandes</th>
                <th>Gestion Stock</th>
                <th>Mode Livraison</th>
                <th>Type Transport</th>
                <th>Modifiable</th>
                <th>Facturation</th>
                <th>Forfait</th>
                <th>Durée Forfait</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($eleveurs as $eleveur)
                <tr>
                    <td>{{ $eleveur->client->nom_client }}</td>
                    <td>{{ $eleveur->code_eleveur }}</td>
                    <td>{{ $eleveur->ferme }}</td>
                    <td>{{ $eleveur->adresse }}</td>
                    <td>{{ $eleveur->tel }}</td>
                    <td>{{ $eleveur->fax }}</td>
                    <td>{{ $eleveur->KILOM }} km</td>
                    <td>{{ $eleveur->code_postal }}</td>
                    <td>{{ $eleveur->commune }}</td>
                    <td>{{ $eleveur->gestion_bandes ? 'Oui' : 'Non' }}</td>
                    <td>{{ $eleveur->gestion_stock ? 'Oui' : 'Non' }}</td>
                    <td>{{ $eleveur->mode_livraison }}</td>
                    <td>{{ $eleveur->type_transport }}</td>
                    <td>{{ $eleveur->modifiable_dans_le_bascule ? 'Oui' : 'Non' }}</td>
                    <td>{{ $eleveur->facturation ? 'Oui' : 'Non' }}</td>
                    <td>{{ $eleveur->forfait ? 'Oui' : 'Non' }}</td>
                    <td>{{ $eleveur->forfait ? $eleveur->duree_forfait . ' jours' : '-' }}</td>

                    <td>
                        <a href="{{ route('eleveurs.edit', $eleveur->id) }}" class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil-square"></i>
                        </a>
                        <form id="delete-form-{{ $eleveur->id }}" action="{{ route('eleveurs.destroy', $eleveur->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="btn btn-danger btn-sm" onclick="confirmDelete({{ $eleveur->id }})">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>

                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $eleveurs->links() }}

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
                // Soumettre le formulaire après confirmation
                document.getElementById(`delete-form-${id}`).submit();
            }
        });
    }
</script>
