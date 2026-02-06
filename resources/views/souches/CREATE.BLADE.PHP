@extends('layouts.app')

@section('title', 'Ajouter une Souch')

@section('content')
<div class="container-fluid p-0">
    <div class="row g-0">

        <div class="col-12 col-md-6 mx-auto">
            <!-- Card Design -->
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4>Ajouter une Souch</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('souches.store') }}" method="POST">
                        @csrf
                        <div class="form-group mb-3">
                            <label for="souch">Nom de la Souch :</label>
                            <input type="text" class="form-control" id="souch" name="souch" required>
                        </div>
                        <button type="submit" class="btn btn-success mt-3">Ajouter</button>
                        <a href="{{ route('souches.index') }}" class="btn btn-secondary mt-3">Annuler</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
