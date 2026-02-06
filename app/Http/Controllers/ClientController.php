<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    // Affiche la liste des clients
    public function index(Request $request)
    {
        // Récupérer le terme de recherche
        $search = $request->input('search');

        // Récupérer tous les clients avec pagination et filtre de recherche
        $clients = Client::when($search, function ($query, $search) {
            return $query->where('code_client', 'like', "%{$search}%")
                         ->orWhere('nom_client', 'like', "%{$search}%"); // Ajoutez d'autres colonnes si nécessaire
        })->paginate(10); // Modifiez le nombre selon vos besoins

        return view('clients.index', compact('clients', 'search'));
    }


    // Affiche le formulaire de création d'un client
    public function create()
    {
        return view('clients.create');
    }

    // Enregistre un nouveau client dans la base de données
    public function store(Request $request)
    {
        $request->validate([
            'code_client' => 'required|unique:clients|max:255',
            'nom_client' => 'required|max:255',
        ]);

        Client::create($request->all());

        return redirect()->route('clients.index')
                         ->with('success', 'Client ajouté avec succès.');
    }

    // Affiche un client spécifique
    public function show()
    {
        }

    // Affiche le formulaire d'édition d'un client
    public function edit($id)
    {
        $client = Client::findOrFail($id);
        return view('clients.edit', compact('client'));
    }

    // Met à jour les informations du client dans la base de données
    public function update(Request $request, $id)
    {
        $request->validate([
            'code_client' => 'required|max:255|unique:clients,code_client,'.$id,
            'nom_client' => 'required|max:255',
        ]);

        $client = Client::findOrFail($id);
        $client->update($request->all());

        return redirect()->route('clients.index')
                         ->with('success', 'Client mis à jour avec succès.');
    }

    // Supprime un client
    public function destroy($id)
    {
        $client = Client::findOrFail($id);
        $client->delete();

        return redirect()->route('clients.index')
                         ->with('success', 'Client supprimé avec succès.');
    }
}
