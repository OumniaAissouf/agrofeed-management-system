@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Créer une Nouvelle Bande</h1>

    <form id="bandeForm" action="{{ route('bandes.store') }}" method="POST">
        @csrf

        <!-- Sélection du client, souche, éleveur, etc. -->
        <div class="row mb-3">
            <div class="col-md-4">
                <label for="client_id">Client</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                    <select name="client_id" id="client_id" class="form-control">
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}">{{ $client->nom_client }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-md-4">
                <label for="souche_id">Souche</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-leaf"></i></span>
                    <select name="souche_id" id="souche_id" class="form-control" required>
                        @foreach($souches as $souche)
                            <option value="{{ $souche->id }}">{{ $souche->souch }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-md-4">
                <label for="eleveur_id">Éleveur</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-user-tie"></i></span>
                    <select name="eleveur_id" id="eleveur_id" class="form-control" required>
                        @foreach($eleveurs as $eleveur)
                            <option value="{{ $eleveur->id }}">{{ $eleveur->code_eleveur }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <!-- Sélection de l'effectif et de la date de début -->
        <div class="row mb-3">
            <div class="col-md-4">
                <label for="effectif">Effectif</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-users"></i></span>
                    <input type="number" name="effectif" id="effectif" class="form-control" required>
                </div>
            </div>

            <div class="col-md-4">
                <label for="date_debut">Date de début</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
                    <input type="date" name="date_debut" id="date_debut" class="form-control" required>
                </div>
            </div>

            <div class="col-md-4">
                <label for="version">Version</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-cogs"></i></span>
                    <select name="version" id="version" class="form-control" required>
                        @foreach($versions as $version)
                            <option value="{{ $version->version }}">{{ $version->version }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-4">
                <label for="fin_bande">Fin de Bande</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-check-circle"></i></span>
                    <select name="fin_bande" id="fin_bande" class="form-control" required>
                        <option value="" disabled {{ old('fin_bande') === null ? 'selected' : '' }}>-- Sélectionnez --</option>
                        <option value="1" {{ old('fin_bande') == '1' ? 'selected' : '' }}>Oui</option>
                        <option value="0" {{ old('fin_bande') == '0' ? 'selected' : '' }}>Non</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="mt-3" id="consommationList">
            <!-- Les consommations filtrées s'afficheront ici -->
        </div>

        <input type="hidden" id="consommationsJson" name="consommations">

        <div class="mt-3">
            <button type="submit" class="btn btn-success">Ajouter</button>
        </div>
        <a href="{{ route('bandes.index') }}" class="btn btn-secondary mt-3">Annuler</a>

        @if($errors->any())
            <div class="alert alert-danger mt-3">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </form>
</div>

<script>
// Your existing JavaScript logic
document.getElementById('filterBtn').addEventListener('click', function () {
    const soucheId = document.getElementById('souche_id').value;
    const version = document.getElementById('version').value;
    const effectif = document.querySelector('input[name="effectif"]').value;
    const dateDebut = document.querySelector('input[name="date_debut"]').value;

    if (!soucheId || !version || !effectif || !dateDebut) {
        alert('Veuillez remplir tous les champs obligatoires avant de filtrer les consommations.');
        return;
    }

    fetch(`/get-consommations?souche_id=${soucheId}&version=${version}`)
        .then((response) => response.json())
        .then((data) => {
            const consommationList = document.getElementById('consommationList');
            consommationList.innerHTML = `
                <table class="table table-bordered mt-3">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Consommation (KG)</th>
                            <th>Effectif</th>
                            <th>Total Consommation (KG)</th>
                            <th>Type</th>
                            <th>Date Début</th>
                            <th>Date Fin</th>
                        </tr>
                    </thead>
                    <tbody id="filteredConsommations"></tbody>
                </table>
            `;

            const filteredConsommations = document.getElementById('filteredConsommations');

            if (data.consommations.length === 0) {
                alert('Aucune consommation disponible pour les critères sélectionnés.');
                return;
            }

            data.consommations.forEach((consommation) => {
                const totalConsommation = consommation.consommation * effectif;

                const dateFin = new Date(dateDebut);
                dateFin.setDate(dateFin.getDate() + consommation.De);

                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${consommation.id}</td>
                    <td>${consommation.consommation} KG</td>
                    <td>${effectif}</td>
                    <td>${totalConsommation.toFixed(2)} KG</td>
                    <td>${consommation.type}</td>
                    <td>${dateDebut}</td>
                    <td>${dateFin.toISOString().split('T')[0]}</td>
                `;
                filteredConsommations.appendChild(row);
            });
        })
        .catch((error) => {
            console.error('Erreur:', error);
            alert('Une erreur est survenue lors de la récupération des consommations.');
        });
});
</script>
@endsection
