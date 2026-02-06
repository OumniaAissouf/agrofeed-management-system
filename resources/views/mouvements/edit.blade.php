@extends('layouts.app')

<head>
    <style>
          .mb-3 {
            margin-bottom: 20px;
        }

        .form-label {
            font-size: 1rem;
            font-weight: 600;
        }

        .form-control {
            width: 100%;
            border-radius: 8px;
            border: 1px solid #dddddd;
            padding: 1px;
            font-size: 1rem;
            transition: border-color 0.3s;
        }

        .form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
        }

        .btn-success {
            background-color: #f1e208;
            border-color: #f1e208;
            padding: 12px 20px;
            font-size: 1.1rem;
            border-radius: 8px;
            width: 48%;
            transition: background-color 0.3s, transform 0.2s ease-in-out;
            margin-top: 20px;
        }

        .btn-success:hover {
            background-color: #218838;
            border-color: #1e7e34;
            transform: translateY(-2px);
        }

        .btn-secondary {
            background-color: #6c757d;
            border-color: #6c757d;
            padding: 12px 20px;
            font-size: 1.1rem;
            border-radius: 8px;
            width: 48%;
            transition: background-color 0.3s, transform 0.2s ease-in-out;
            margin-top: 20px;
        }

        .btn-secondary:hover {
            background-color: #5a6268;
            border-color: #545b62;
            transform: translateY(-2px);
        }

        .form-row {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }

        .form-column {
            flex: 1 1 32%;
        }

        @media (max-width: 768px) {
            .form-column {
                flex: 1 1 100%;
            }

            .btn-success, .btn-secondary {
                width: 100%;
            }
        }

        .btn-container {
            display: flex;
            justify-content: space-between;
            gap: 400px;
            margin-top: 20px;
        }

    </style>
</head>

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">
            <h4 class="mb-4">{{ __('Modifier le Mouvement') }}</h4>
        </div>
        <div class="card-body">
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('mouvements.update', $mouvement->id) }}" method="POST" class="needs-validation" novalidate>
                @csrf
                @method('PUT')

                <div class="form-row">
                    <div class="form-column">
                        <div class="mb-3">
                            <label for="code" class="form-label">{{ __('Code:') }} <i class="fas fa-barcode"></i></label>
                            <input type="text" class="form-control" id="code" name="code" value="{{ $mouvement->code }}" required>
                            <div class="invalid-feedback">
                                {{ __('Veuillez saisir un code valide.') }}
                            </div>
                        </div>
                    </div>

                    <div class="form-column">
                        <div class="mb-3">
                            <label for="type_mouvement" class="form-label">{{ __('Type de Mouvement:') }} <i class="fas fa-exchange-alt"></i></label>
                            <input type="text" class="form-control" id="type_mouvement" name="type_mouvement" value="{{ $mouvement->type_mouvement }}" required>
                            <div class="invalid-feedback">
                                {{ __('Veuillez saisir le type de mouvement.') }}
                            </div>
                        </div>
                    </div>

                    <div class="form-column">
                        <div class="mb-3">
                            <label class="form-label">{{ __('Type (Recette/Dépense):') }} <i class="fas fa-money-bill-wave"></i></label><br>
                            <div class="form-check form-check-inline">
                                <input type="radio" class="form-check-input" id="recette" name="mouvement_type" value="recette" {{ $mouvement->mouvement_type == 'recette' ? 'checked' : '' }} required>
                                <label class="form-check-label" for="recette">{{ __('Recette') }}</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input type="radio" class="form-check-input" id="depense" name="mouvement_type" value="depense" {{ $mouvement->mouvement_type == 'depense' ? 'checked' : '' }} required>
                                <label class="form-check-label" for="depense">{{ __('Dépense') }}</label>
                            </div>
                            <div class="invalid-feedback">
                                {{ __('Veuillez sélectionner un type de mouvement.') }}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="btn-container">
                    <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> {{ __('Modifier') }}</button>

                    <a href="{{ route('mouvements.index') }}" class="btn btn-secondary"><i class="fas fa-list"></i> {{ __('Annuler') }}</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    (function () {
        'use strict'

        var forms = document.querySelectorAll('.needs-validation')

        Array.prototype.slice.call(forms)
            .forEach(function (form) {
                form.addEventListener('submit', function (event) {
                    if (!form.checkValidity()) {
                        event.preventDefault()
                        event.stopPropagation()
                    }

                    form.classList.add('was-validated')
                }, false)
            })
    })()
</script>

@endsection
