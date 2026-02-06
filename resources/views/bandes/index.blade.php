@extends('layouts.app')

@section('content')
        <div class="container">
    <h4 class="mb-4">Liste des Bandes</h4>
    <!-- Formulaire de filtrage -->
    <form method="GET" action="{{ route('bandes.index') }}">
        <div class="row">
            <!-- Sélecteur pour Client -->
            <div class="col-md-2">
                <div class="form-group">
                    <label for="client"><i class="fas fa-user"></i> Client</label>
                    <select name="client" class="form-control">
                        <option value="">Sélectionnez un client</option>
                        @foreach ($clients as $client)
                            <option value="{{ $client->id }}" {{ request('client') == $client->id ? 'selected' : '' }}>
                                {{ $client->nom_client }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Sélecteur pour Souche -->
            <div class="col-md-2">
                <div class="form-group">
                    <label for="souche"><i class="fas fa-leaf"></i> Souche</label>
                    <select name="souche" class="form-control">
                        <option value="">Sélectionnez une souche</option>
                        @foreach ($souches as $souche)
                            <option value="{{ $souche->id }}" {{ request('souche') == $souche->id ? 'selected' : '' }}>
                                {{ $souche->souch }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Sélecteur pour Éleveur -->
            <div class="col-md-2">
                <div class="form-group">
                    <label for="eleveur"><i class="fas fa-user-friends"></i> Éleveur</label>
                    <select name="eleveur" class="form-control">
                        <option value="">Sélectionnez un éleveur</option>
                        @foreach ($eleveurs as $eleveur)
                            <option value="{{ $eleveur->id }}" {{ request('eleveur') == $eleveur->id ? 'selected' : '' }}>
                                {{ $eleveur->code_eleveur }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Input pour le numéro de bande -->
            <div class="col-md-2">
                <div class="form-group">
                    <label for="num_bande"><i class="fas fa-tag"></i> Numéro de Bande</label>
                    <input type="text" name="num_bande" class="form-control" value="{{ request('num_bande') }}" placeholder="Numéro de Bande">
                </div>
            </div>

            <!-- Sélecteur pour Fin de Bande -->
            <div class="col-md-2">
                <div class="form-group">
                    <label for="fin_bande"><i class="fas fa-check-circle"></i> Fin de Bande</label>
                    <select name="fin_bande" class="form-control">
                        <option value="">Fin de bande</option>
                        <option value="Oui" {{ request('fin_bande') == 'Oui' ? 'selected' : '' }}>Oui</option>
                        <option value="Non" {{ request('fin_bande') == 'Non' ? 'selected' : '' }}>Non</option>
                    </select>
                </div>
            </div>

            <!-- Bouton de recherche -->
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100"><i class="fas fa-search"></i> Filtrer</button>
            </div>
        </div>
    </form>

    <!-- Bouton d'ajout de bande -->
    <a href="{{ route('bandes.create') }}" class="btn btn-primary mb-3"><i class="fas fa-plus-circle"></i> Ajouter Bande</a>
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
                <th>Numéro Bande</th>
                <th>Client</th>
                <th>Souche</th>
                <th>Éleveur</th>
                <th>Effectif</th>
                <th>Version</th>
                <th>Quantité</th>
                <th>Date de Début</th>
                <th>Date de Fin</th>
                <th>Fin Bande</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($bandes as $bande)
                <tr>
                    <td>{{ $bande->id }}</td>
                    <td>{{ $bande->client->nom_client ?? 'N/A' }}</td>
                    <td>{{ $bande->souche->souch ?? 'N/A' }}</td>
                    <td>{{ $bande->eleveur->code_eleveur ?? 'N/A' }}</td>
                    <td>{{ $bande->effectif }}</td>
                    <td>{{ $bande->version }}</td>
                    <td>{{ $bande->quantite_bande }} KG</td>
                    <td>{{ \Carbon\Carbon::parse($bande->date_debut)->format('d/m/Y') }}</td>
                    <td>{{ $bande->date_fin }}</td>
                    <td>{{ $bande->fin_bande ? 'Oui' : 'Non' }}</td>
                    <td>
                        <a href="{{ route('bandes.show', $bande->id) }}" class="btn btn-info btn-sm">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('bandes.edit', $bande->id) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form id="delete-form-{{ $bande->id }}" action="{{ route('bandes.destroy', $bande->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="btn btn-danger btn-sm" onclick="confirmDelete({{ $bande->id }})">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </form>

                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="11" class="text-center">Aucune bande trouvée.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Pagination -->
    <div class="d-flex justify-content-center">
        {{ $bandes->links() }}
    </div>
</div>
@endsection

<script>
    function calculateQuantiteBande() {
        let totalQuantite = 0;

        document.querySelectorAll('.row-effectif').forEach(function(row) {
            let effectif = parseFloat(row.querySelector('.effectif').value);
            let consommation = parseFloat(row.querySelector('.consommation').value);
            totalQuantite += effectif * consommation;
        });

        document.getElementById('quantite_bande_total').innerText = totalQuantite + ' KG';
    }

    document.querySelectorAll('.effectif, .consommation').forEach(function(input) {
        input.addEventListener('input', calculateQuantiteBande);
    });

    window.onload = calculateQuantiteBande;  // Calculate on page load
</script>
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
