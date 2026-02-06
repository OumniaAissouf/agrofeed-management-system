<?php

namespace App\Http\Controllers;

use App\Models\Vehicules;
use App\Models\transporteur;
use Illuminate\Http\Request;

class VehiculesController extends Controller
{
    // Afficher la liste des véhicules
    public function index(Request $request)
{
    $search = $request->input('search');

    // Construire la requête avec un filtre sur le 'matricule'
    $query = Vehicules::query();

    if ($search) {
        // Ajouter la condition de recherche sur 'matricule' seulement
        $query->where('matricule', 'like', "%{$search}%");
    }

    // Récupérer les résultats paginés (10 éléments par page)
    $vehicules = $query->paginate(10);

    // Retourner la vue avec les résultats
    return view('vehicules.index', compact('vehicules', 'search'));
}



    // Afficher le formulaire pour créer un nouveau véhicule
    public function create()
    {
        $chauffeurs = transporteur::all(); // Récupérer tous les chauffeurs
        return view('vehicules.create', compact('chauffeurs'));
    }

    // Enregistrer un nouveau véhicule
    public function store(Request $request)
    {
        $request->validate([
            'matricule' => 'required|unique:vehicules',
            'proprietaire' => 'required',
            'tare' => 'required|integer',
            'capacite' => 'required|integer',
            'chauffeur_id' => 'required|exists:transporteurs,id', // Validation du chauffeur
        ]);

        Vehicules::create($request->all());

        return redirect()->route('vehicules.index')->with('success', 'Véhicule ajouté avec succès.');
    }

    // Afficher un véhicule spécifique
    public function show(Vehicules $vehicules)
    {
        return view('vehicules.show', compact('vehicules'));
    }

    // Afficher le formulaire pour modifier un véhicule existant
    public function edit(Vehicules $vehicules , $id)
    {
        $vehicule = Vehicules::findOrFail( $id); // Remplace 'Vehicule' par le nom de ton modèle

        $chauffeurs = transporteur::all(); // Récupérer tous les chauffeurs
        return view('vehicules.edit', compact('vehicule', 'chauffeurs'));
    }

    // Mettre à jour les informations d'un véhicule
    public function update(Request $request, $id)
    {
        $vehicule = Vehicules::findOrFail($id);

        // Validation rules
        $request->validate([
            'matricule' => 'required|unique:vehicules,matricule,' . $vehicule->id,
            'proprietaire' => 'required',
            'tare' => 'required|integer',
            'capacite' => 'required|integer',
            'chauffeur_id' => 'required|exists:transporteurs,id', // Ensure it matches your column name
        ]);

        // Update the vehicle with the request data
        $vehicule->update($request->all());

        return redirect()->route('vehicules.index')->with('success', 'Véhicule mis à jour avec succès.');
    }


    // Supprimer un véhicule
    public function destroy($id)
    {
        $vehicule = Vehicules::findOrFail($id);
        $vehicule->delete();

        return redirect()->route('vehicules.index')->with('success', 'Véhicule supprimé avec succès.');
    }
}
