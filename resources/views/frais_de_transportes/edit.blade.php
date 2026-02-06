@extends('layouts.app')

@section('content')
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
        background-color: #ebcb17;
        border-color: #ebcb17;
        padding: 8px 10px;
        font-size: 0.9rem;
        border-radius: 8px;
        width: 10%;
        transition: background-color 0.3s;
        margin-top: 20px;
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

        .btn-success {
            width: 100%;
        }
    }
</style>

<div class="container">
    <div class="card">
        <div class="card-header">
            <h4>Modifier le Frais de Transport</h4>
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

            <form action="{{ route('frais_de_transportes.update', ['frais_de_transporte' => $frais_de_transport->id]) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-row">
                    <div class="form-column">
                        <div class="mb-3">
                            <label for="code" class="form-label">
                                <i class="fas fa-barcode"></i> Code
                            </label>
                            <input type="text" class="form-control" id="code" name="code" value="{{ $frais_de_transport->code }}" required>
                        </div>
                    </div>

                    <div class="form-column">
                        <div class="mb-3">
                            <label for="libllé" class="form-label">
                                <i class="fas fa-tag"></i> Libellé
                            </label>
                            <input type="text" class="form-control" id="libllé" name="libllé" value="{{ $frais_de_transport->libllé }}" required>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-success">
                    <i class="fas fa-sync-alt"></i> Modifier
                </button>
                <a href="{{ route('frais_de_transportes.index') }}" class="btn btn-secondary mt-3">Annuler</a>

            </form>
        </div>
    </div>
</div>

@endsection
