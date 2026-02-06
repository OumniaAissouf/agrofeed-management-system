@extends('layouts.app')

@section('title', 'Modifier le Type de Véhicule')

@section('content')
<div class="container-fluid p-0">
    <div class="row g-0">

        <div class="col-12 col-md-6 mx-auto">
            <!-- Card Design -->
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4>Modifier le Type de Véhicule</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('types.update', $type->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group mb-3">
                            <label for="name">Nom du Type :</label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ $type->name }}" required>
                        </div>

                        <button type="submit" class="btn btn-warning mt-3">Modifier</button>
                        <a href="{{ route('types.index') }}" class="btn btn-secondary mt-3">Annuler</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
