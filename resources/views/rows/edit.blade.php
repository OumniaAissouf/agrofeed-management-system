@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Modifier l'effectif de la ligne</h2>

        <!-- Affichage des messages de succès ou d'erreurs -->
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Liste des lignes (si nécessaire) -->
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Type</th>
                    <th>Consommation</th>
                    <th>Effectif</th>
                    <th>Dates</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ $row->type }}</td>
                    <td>{{ $row->consommation }}</td>
                    <td>{{ $row->effectif }}</td>
                    <td>{{ $row->date_debut }} - {{ $row->date_fin }}</td>
                    <td>
                        <!-- Bouton pour ouvrir le formulaire de modification -->
                        <button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#editEffectifModal">
                            Modifier Effectif
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>

        <!-- Modal pour modifier l'effectif -->
        <div class="modal fade" id="editEffectifModal" tabindex="-1" role="dialog" aria-labelledby="editEffectifModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editEffectifModalLabel">Modifier l'effectif</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form action="{{ route('rows.update', $row->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="form-group">
                                <label for="type">Type</label>
                                <input type="text" name="type" value="{{ $row->type }}" class="form-control" disabled>
                            </div>

                            <div class="form-group">
                                <label for="consommation">Consommation</label>
                                <input type="number" name="consommation" value="{{ $row->consommation }}" class="form-control" disabled>
                            </div>

                            <div class="form-group">
                                <label for="effectif">Effectif</label>
                                <input type="number" name="effectif" value="{{ old('effectif', $row->effectif) }}" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label for="date_debut">Date de Début</label>
                                <input type="date" name="date_debut" value="{{ $row->date_debut }}" class="form-control" disabled>
                            </div>

                            <div class="form-group">
                                <label for="date_fin">Date de Fin</label>
                                <input type="date" name="date_fin" value="{{ $row->date_fin }}" class="form-control" disabled>
                            </div>

                            <button type="submit" class="btn btn-primary">Modifier l'effectif</button>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Inclusion de Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
@endsection
