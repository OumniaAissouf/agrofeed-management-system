@extends('layouts.app')

@section('content')
<style>
    .mb-3 {
        margin-bottom: 10px; /* Reduce space between form elements */
    }

    .form-label {
        font-size: 1rem;
        color: #b3764e;
        font-weight: 600;
    }

    .form-control {
        width: 100%;
        border-radius: 8px;
        border: 1px solid #dddddd;
        padding: 8px;
        font-size: 1rem;
        transition: border-color 0.3s;
    }

    .form-control:focus {
        border-color: #007bff;
        box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
    }

    .btn-success {
        background-color: #28a745;
        border-color: #28a745;
        padding: 10px 10px;
        font-size: 1.1rem;
        border-radius: 8px;
        width: 100%;
        transition: background-color 0.3s;
        margin-top: 10px;
    }

    .btn-success:hover {
        background-color: #218838;
        border-color: #1e7e34;
    }

    .form-row {
        display: flex;
        flex-wrap: wrap;
        gap: 10px; /* Reduced gap between columns */
        justify-content: space-between;
    }

    .form-column {
        flex: 1 1 30%; /* Each form column will take 30% of the space */
    }

    /* Ensure full width for small screens */
    @media (max-width: 768px) {
        .form-column {
            flex: 1 1 100%; /* Stack the form columns on smaller screens */
        }

        .btn-success {
            width: 100%; /* Ensure button is full width on small screens */
        }
    }
</style>

<div class="container">
    <div class="card">
        <div class="card-header">
            <h4>Ajouter un Mouvement</h4>
        </div>
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('GESTION.store') }}" method="POST">
                @csrf

                <!-- Form Row 1 -->
                <div class="form-row">
                    <div class="form-column">
                        <div class="mb-3">
                            <label for="code" class="form-label">
                                <i class="fas fa-barcode"></i> Code
                            </label>
                            <input type="text" class="form-control" id="code" name="code" required>
                        </div>
                    </div>

                    <div class="form-column">
                        <div class="mb-3">
                            <label for="date" class="form-label">
                                <i class="fas fa-calendar-alt"></i> Date
                            </label>
                            <input type="date" class="form-control" id="date" name="date" required>
                        </div>
                    </div>

                    <div class="form-column">
                        <div class="mb-3">
                            <label for="montant" class="form-label">
                                <i class="fas fa-money-bill-wave"></i> Montant
                            </label>
                            <input type="number" class="form-control" id="montant" name="montant" step="0.01" required>
                        </div>
                    </div>
                </div>

                <!-- Form Row 2 -->
                <div class="form-row">
                    <div class="form-column">
                        <div class="mb-3">
                            <label for="type_mouvement" class="form-label">
                                <i class="fas fa-exchange-alt"></i> Type Mouvement
                            </label>
                            <select class="form-control" id="type_mouvement" name="type_mouvement" required>
                                @foreach($typesMouvement as $type)
                                    <option value="{{ $type }}">{{ $type }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="form-column">
                        <div class="mb-3">
                            <label for="numero_facture" class="form-label">
                                <i class="fas fa-file-invoice"></i> N° Facture
                            </label>
                            <select class="form-control" id="numero_facture" name="numero_facture">
                                @foreach($factures as $facture)
                                    <option value="{{ $facture->id }}">{{ $facture->ID }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="form-column">
                        <div class="mb-3">
                            <label for="exp_sage" class="form-label">
                                <i class="fas fa-cogs"></i> Exp Sage
                            </label>
                            <select class="form-control" id="exp_sage" name="exp_sage" required>
                                <option value="1">Oui</option>
                                <option value="0">Non</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Form Row 3 -->
                <div class="form-row">
                    <div class="form-column" style="flex: 1 1 100%;">
                        <div class="mb-3">
                            <label for="commentaire" class="form-label">
                                <i class="fas fa-comment-dots"></i> Commentaire
                            </label>
                            <textarea class="form-control" id="commentaire" name="commentaire" rows="4" style="height: 70px"></textarea>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-success">Ajouter </button>
                <a href="{{ route('GESTION.index') }}" class="btn btn-secondary mt-3">Annuler</a>

            </form>
        </div>
    </div>
</div>

@endsection
