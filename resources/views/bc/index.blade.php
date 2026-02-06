@extends('layouts.app')

@section('content')
<div class="container">
    <!-- Search Form -->
    <form method="GET" action="{{ route('bc.index') }}" class="modern-search-form d-flex align-items-center mb-4">
        <input
            type="text"
            name="search"
            class="modern-search-input"
            placeholder="Rechercher..."
            value="{{ $search ?? '' }}">
        <button type="submit" class="modern-search-btn">🔍</button>
    </form>

    <!-- Check if there are any blocages -->
    @if($blocages->isEmpty())
        <p>Aucun blocage trouvé</p>
    @else
        <!-- Table -->
        <div style="overflow-x: auto;">

       <!-- Tableau des bandes -->
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover">
            <thead class="table-dark">
            
                <tr>
                    <th>ID</th>
                    <th>BC</th>
                    <th>Client</th>
                    <th>Représentant</th>
                    <th>Date</th>
                    <th>Plafond</th>
                    <th>Solde</th>
                    <th>Portefeuille</th>
                    <th>Encours</th>
                    <th>Montant Bloqué</th>
                    <th>Préparations</th>
                    <th>Commandes En Cours</th>
                    <th>Dépasement</th>
                    <th>Impayé</th>
                    <th>Statut</th>
                    <th>Personne Autorisée</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($blocages as $blocage)
                    <tr>
                        <td>{{ $blocage->ID }}</td>
                        <td>{{ $blocage->BC }}</td>
                        <td>{{ $blocage->client }}</td>
                        <td>{{ $blocage->rep }}</td>
                        <td>{{ $blocage->DATES }}</td>
                        <td>{{ $blocage->Plafond }}</td>
                        <td>{{ $blocage->solde }}</td>
                        <td>{{ $blocage->portefeuille }}</td>
                        <td>{{ $blocage->encours }}</td>
                        <td>{{ $blocage->mbc }}</td>
                        <td>{{ $blocage->Preparations }}</td>
                        <td>{{ $blocage->cmd_encours }}</td>
                        <td>{{ $blocage->depasement }}</td>
                        <td>{{ $blocage->IMPAYE }}</td>
                        <td>{{ $blocage->STATUTS }}</td>
                        <td>{{ $blocage->PERSON_AUTORISE }}</td>
                        <td>
                            <a href="{{ route('bc.downloadPdf', $blocage->ID) }}" class="btn btn-primary">Télécharger PDF</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
