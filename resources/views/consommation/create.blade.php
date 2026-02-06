@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card shadow rounded-3">
        <div class="card-header bg-primary text-white">
            <h4><i class="fas fa-plus-circle"></i> Ajouter une consommation</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('consommations.store') }}" method="POST">
                @csrf
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="Souch" class="form-label">Souch :</label>
                        <select name="Souch" id="Souch" class="form-control">
                            @foreach($souches as $souch)
                                <option value="{{ $souch->id }}">{{ $souch->souch }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="type" class="form-label">Type :</label>
                        <select name="type" id="type" class="form-control">
                            @foreach($types as $type)
                                <option value="{{ $type->id }}">{{ $type->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="Version" class="form-label">Version :</label>
                        <input type="number" name="Version" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label for="De" class="form-label">De :</label>
                        <input type="number" name="De" class="form-control" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="à" class="form-label">À :</label>
                        <input type="number" name="à" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label for="consommation" class="form-label">Consommation :</label>
                        <input type="number" name="consommation" class="form-control" required>
                    </div>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Ajouter
                    </button>
                    <a href="{{ route('consommations.index') }}" class="btn btn-secondary mt-3">Annuler</a>

                </div>
            </form>
        </div>
    </div>
</div>
@endsection
