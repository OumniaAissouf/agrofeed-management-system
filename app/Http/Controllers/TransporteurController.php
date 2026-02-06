<?php

namespace App\Http\Controllers;

use App\Models\Transporteur;
use Illuminate\Http\Request;

class TransporteurController extends Controller
{
    // Afficher tous les transporteurs
    public function index(Request $request)
{
    $search = $request->input('search');  // Get search term

    // Using paginate() instead of get() to enable pagination and appends()
    $transporteurs = Transporteur::query()
        ->where('name', 'like', '%' . $search . '%')  // Apply search filter if needed
        ->paginate(10);  // Paginate with 10 items per page

    // Pass the data to the view along with the search query for pagination links
    return view('transporteurs.index', compact('transporteurs'));
}


    // Afficher le formulaire pour ajouter un nouveau transporteur
    public function create()
    {
        return view('transporteurs.create');
    }

    // Stocker un nouveau transporteur
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',

            'CIN' => 'required|unique:transporteurs,CIN',
            'adresse' => 'required',
        ]);

        Transporteur::create($request->all());

        return redirect()->route('transporteurs.index')->with('success', 'Transporteur ajouté avec succès.');
    }

    // Afficher le formulaire pour modifier un transporteur
    public function edit(Transporteur $transporteur)
    {
        return view('transporteurs.edit', compact('transporteur'));
    }

    // Mettre à jour un transporteur
    public function update(Request $request, Transporteur $transporteur)
    {
        $request->validate([
            'name' => 'required',

            'CIN' => 'required|unique:transporteurs,CIN,' . $transporteur->id,
            'adresse' => 'required',
        ]);

        $transporteur->update($request->all());

        return redirect()->route('transporteurs.index')->with('success', 'Transporteur mis à jour avec succès.');
    }

    // Supprimer un transporteur
    public function destroy(Transporteur $transporteur)
    {
        $transporteur->delete();

        return redirect()->route('transporteurs.index')->with('success', 'Transporteur supprimé avec succès.');
    }
}
