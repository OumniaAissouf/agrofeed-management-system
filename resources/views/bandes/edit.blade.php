@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Modifier la Bande</h1>

    <form method="POST" action="{{ route('bandes.update', $bande->id) }}">
        @csrf
        @method('PUT')

        <!-- Sélection du client, souche, éleveur, etc. -->
        <div class="row">
            <div class="col-md-4">
                <label>Client</label>
                <select name="client_id" class="form-control">
                    <option value="">Sélectionnez un client</option>
                    @foreach ($clients as $client)
                        <option value="{{ $client->id }}" {{ $client->id == $bande->client_id ? 'selected' : '' }}>{{ $client->nom_client }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4">
                <label>Souche</label>
                <select name="souche_id" class="form-control" id="souche_id" required>
                    @foreach ($souches as $souche)
                        <option value="{{ $souche->id }}" {{ $souche->id == $bande->souche_id ? 'selected' : '' }}>{{ $souche->souch }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4">
                <label>Éleveur</label>
                <select name="eleveur_id" class="form-control" required>
                    @foreach ($eleveurs as $eleveur)
                        <option value="{{ $eleveur->id }}" {{ $eleveur->id == $bande->eleveur_id ? 'selected' : '' }}>{{ $eleveur->code_eleveur }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Sélection de l'effectif et de la date de début -->
        <div class="row mt-3">
            <div class="col-md-4">
                <label>Effectif</label>
                <input type="number" name="effectif" class="form-control" value="{{ $bande->effectif }}" required>
            </div>

            <div class="col-md-4">
                <label>Date de début</label>
                <input type="date" name="date_debut" class="form-control" value="{{ $bande->date_debut }}" required>
            </div>

            <div class="col-md-4">
                <label>Version</label>
                <select name="version" class="form-control" id="version" required>
                    @foreach($versions as $version)
                        <option value="{{ $version->version }}" {{ $version->version == $bande->version ? 'selected' : '' }}>{{ $version->version }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Fin de bande -->
        <div class="row mt-3">
            <div class="col-md-4">
                <label>Fin de Bande</label>
                <select name="fin_bande" class="form-control" required>
                    <option value="1" {{ $bande->fin_bande == 1 ? 'selected' : '' }}>Oui</option>
                    <option value="0" {{ $bande->fin_bande == 0 ? 'selected' : '' }}>Non</option>
                </select>
            </div>
        </div>




        <div class="mt-3">
            <button type="submit" class="btn btn-primary">Modifier</button>
        </div>
        <a href="{{ route('bandes.index') }}" class="btn btn-secondary mt-3">Annuler</a>

        @if($errors->any())
            <div class="alert alert-danger">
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
