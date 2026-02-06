@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card shadow rounded-3">
        <div class="card-header bg-primary text-white">
            <h4><i class="fas fa-edit"></i> Modifier la consommation</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('consommations.update', $consommation->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="Souch" class="form-label">Souch :</label>
                        <select name="Souch" id="Souch" class="form-control">
                            @foreach($souches as $souch)
                                <option value="{{ $souch->id }}" {{ $consommation->Souch == $souch->id ? 'selected' : '' }}>
                                    {{ $souch->souch }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="type" class="form-label">Type :</label>
                        <select name="type" id="type" class="form-control">
                            @foreach($types as $type)
                                <option value="{{ $type->id }}" {{ $consommation->type == $type->id ? 'selected' : '' }}>
                                    {{ $type->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="Version" class="form-label">Version :</label>
                        <input type="number" name="Version" value="{{ $consommation->Version }}" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label for="De" class="form-label">De :</label>
                        <input type="number" name="De" value="{{ $consommation->De }}" class="form-control">
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="à" class="form-label">À :</label>
                        <input type="number" name="à" value="{{ $consommation->à }}" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label for="consommation" class="form-label">Consommation :</label>
                        <input type="number" name="consommation" value="{{ $consommation->consommation }}" class="form-control">
                    </div>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Modifier
                    </button>
                    <a href="{{ route(name: 'consommations.index') }}" class="btn btn-secondary mt-3">Annuler</a>

                </div>
            </form>
        </div>
    </div>
</div>
@endsection
