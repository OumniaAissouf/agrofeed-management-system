@extends('layouts.app')

@section('content')
<div class="container">
    <form action="{{  route('eleveurs.update', $eleveur->id) }}" method="POST">
        @csrf
        @if (isset($eleveur))
            @method('PUT')
        @endif
        <div class="card p-3 shadow-sm">
            <div class="card-body" >
                <h4 class="card-title text-center">Modifier Éleveur</h4>
        <div class="row">
            <div class="col-md-4">
                <div class="card mb-3 border-maroon">
                    <div class="card-body">
                        <h5 class="card-title text-maroon">Informations Client</h5>
                        <div class="form-group">
                            <label for="client_id" class="text-maroon">Client</label>
                            <select name="client_id" id="client_id" class="form-control" required>
                                @foreach ($clients as $client)
                                    <option value="{{ $client->id }}" {{ (isset($eleveur) && $eleveur->client_id == $client->id) ? 'selected' : '' }}>
                                        {{ $client->nom_client }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="client_id_display" class="text-maroon">ID du Client (automatique)</label>
                            <input type="text" id="client_id_display" class="form-control" readonly>
                        </div>

                        <div class="form-group">
                            <label for="code_eleveur" class="text-maroon">Code Éleveur</label>
                            <input type="text" name="code_eleveur" id="code_eleveur" class="form-control" required value="{{ old('code_eleveur', $eleveur->code_eleveur ?? '') }}">
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card mb-3 border-maroon">
                    <div class="card-body">
                        <h5 class="card-title text-maroon">Adresse et Contact</h5>
                        <div class="form-group">
                            <label for="code_postal" class="text-maroon">Code Postal</label>
                            <input type="text" name="code_postal" id="code_postal" class="form-control" value="{{ old('code_postal', $eleveur->code_postal ?? '') }}" required>
                        </div>

                        <div class="form-group">
                            <label for="commune" class="text-maroon">Commune</label>
                            <input type="text" name="commune" id="commune" class="form-control" value="{{ old('commune', $eleveur->commune ?? '') }}" required>
                        </div>

                        <div class="form-group">
                            <label for="ferme" class="text-maroon">Ferme</label>
                            <input type="text" name="ferme" id="ferme" class="form-control" value="{{ old('ferme', $eleveur->ferme ?? '') }}" required>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card mb-3 border-maroon">
                    <div class="card-body">
                        <h5 class="card-title text-maroon">Contact et Transport</h5>
                        <div class="form-group">
                            <label for="adresse" class="text-maroon">Adresse</label>
                            <input type="text" name="adresse" id="adresse" class="form-control" value="{{ old('adresse', $eleveur->adresse ?? '') }}" required>
                        </div>

                        <div class="form-group">
                            <label for="tel" class="text-maroon">Téléphone</label>
                            <input type="text" name="tel" id="tel" class="form-control" value="{{ old('tel', $eleveur->tel ?? '') }}">
                        </div>

                        <div class="form-group">
                            <label for="fax" class="text-maroon">Fax</label>
                            <input type="text" name="fax" id="fax" class="form-control" value="{{ old('fax', $eleveur->fax ?? '') }}">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4">
                <div class="card mb-3 border-maroon">
                    <div class="card-body">
                        <h5 class="card-title text-maroon">Transport et Livraison</h5>
                        <div class="form-group">
                            <label for="KILOM" class="text-maroon">KILOM</label>
                            <input type="text" name="KILOM" id="KILOM" class="form-control" value="{{ old('KILOM', $eleveur->KILOM ?? '') }}">
                        </div>

                        <div class="form-group">
                            <label for="type_transport" class="text-maroon">Type de Frais de Transport</label>
                            <select name="type_transport" id="type_transport" class="form-control" required>
                                @foreach($fraisDeTransport as $frais)
                                    <option value="{{ $frais->id }}" {{ (isset($eleveur) && $eleveur->type_transport == $frais->id) ? 'selected' : '' }}>
                                        {{ $frais->libllé }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="mode_livraison" class="text-maroon">Mode de Livraison</label>
                            <select name="mode_livraison" id="mode_livraison" class="form-control" required>
                                <option value="livraison" {{ (isset($eleveur) && $eleveur->mode_livraison == 'livraison') ? 'selected' : '' }}>Livraison</option>
                                <option value="expedition" {{ (isset($eleveur) && $eleveur->mode_livraison == 'expedition') ? 'selected' : '' }}>Expédition</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card mb-3 border-maroon">
                    <div class="card-body">
                        <h5 class="card-title text-maroon">Options Supplémentaires</h5>
                        <div class="form-group">
                            <label class="text-maroon">
                                <input type="checkbox" name="modifiable_dans_le_bascule" value="1" {{ (isset($eleveur) && $eleveur->modifiable_dans_le_bascule) ? 'checked' : '' }}>
                                Modifiable dans le Bascule
                            </label>
                        </div>

                        <div class="form-group">
                            <label class="text-maroon">
                                <input type="checkbox" name="facturation" value="1" {{ (isset($eleveur) && $eleveur->facturation) ? 'checked' : '' }}>
                                Facturation
                            </label>
                        </div>
                        <div class="form-group">
                            <label class="text-maroon">
                                <input type="checkbox" name="gestion_stock" value="1"
                                    {{ (isset($eleveur) && $eleveur->gestion_stock) ? 'checked' : '' }}>
                                Gestion de Stock
                            </label>
                        </div>

                        <div class="form-group">
                            <label class="text-maroon">
                                <input type="checkbox" name="bande" value="1"
                                    {{ (isset($eleveur) && $eleveur->bande) ? 'checked' : '' }}>
                                Bande
                            </label>
                        </div>

                        <div class="form-group">
                            <label class="text-maroon">
                                <input type="checkbox" name="forfait" id="forfait" value="1" {{ (isset($eleveur) && $eleveur->forfait) ? 'checked' : '' }}>
                                Forfait
                            </label>
                        </div>

                        <div id="duree_forfait_group" style="display: none;">
                            <label for="duree_forfait" class="text-maroon">Durée du Forfait (en jours)</label>
                            <input type="number" name="duree_forfait" id="duree_forfait" class="form-control" value="{{ old('duree_forfait', $eleveur->duree_forfait ?? '') }}" min="1">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-warning">{{'Modifier' }}</button>
        <a href="{{ route('eleveurs.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        toggleForfaitInput();
    });

    function toggleForfaitInput() {
        const forfaitCheckbox = document.getElementById('forfait');
        const dureeForfaitInput = document.getElementById('duree_forfait_group');
        dureeForfaitInput.style.display = forfaitCheckbox.checked ? 'block' : 'none';
    }

    document.getElementById('forfait').addEventListener('change', toggleForfaitInput);
</script>
@endsection
<style>
    .card {
        margin-bottom: 1px; /* Réduit l'espace entre les cartes */
        padding: 0px; /* Réduit l'espace intérieur des cartes */
        box-shadow: none; /* Supprime l'ombre pour un aspect plus simple */
        border: 3px solid #0f0f0f; /* Ajoute une bordure fine */
        border-radius: 4px; /* Réduit les coins arrondis */
    }
    .form-group {
        margin-bottom: 0px; /* Réduit l'espace entre les champs du formulaire */
    }
    h5.card-title {
        font-size: 0.975rem; /* Diminue la taille des titres */
        margin-bottom: 1px; /* Réduit l'espace sous les titres */
    }
    .btn {
        padding: 2px 6px; /* Diminue l'espace à l'intérieur des boutons */
        font-size: 0.75rem; /* Réduit la taille du texte dans les boutons */
    }
    .container {
        max-width: 90%; /* Resserre légèrement la largeur globale */
    }
    .row {
        margin-left: 0;
        margin-right: 0; /* Réduit l'espace latéral entre les colonnes */
    }
</style>

