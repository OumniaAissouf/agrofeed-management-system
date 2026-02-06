<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Sous_Client;
use Illuminate\Http\Request;

class SousClientController extends Controller
{
    // Afficher la liste des sous-clients
    public function index(Request $request)
{
    // Récupérer le terme de recherche
    $search = $request->input('search');

    // Construire la requête pour récupérer les sous_clients avec une condition de recherche si nécessaire
    $query = Sous_Client::query();

    if ($search) {
        // Ajouter un filtre sur le nom du sous_client (ou tout autre champ comme email, etc.)
        $query->where('nom_client', 'like', "%{$search}%");
    }

    // Récupérer les sous_clients paginés (10 éléments par page)
    $sous_clients = $query->paginate(10);

    // Récupérer tous les clients (ou appliquer un filtre si nécessaire)
    $clients = Client::all();

    // Retourner la vue avec les sous_clients et les clients
    return view('sous_clients.index', compact('sous_clients', 'clients', 'search'));
}




    // Afficher le formulaire de création d'un sous-client
    public function create()
    {
        // Récupérer tous les clients pour les afficher dans le select
        $clients = Client::all();
        return view('sous_clients.create', compact('clients'));
    }



    // Méthode pour stocker un sous-client
    public function store(Request $request)
    {
        // Validation du formulaire
        $request->validate([
            'nom_client' => 'required|exists:clients,id', // Vérifie que le client existe
            'sous_client' => 'required|string|exists:clients,nom_client', // Vérifie si le sous-client existe dans les clients
        ], [
            'sous_client.exists' => 'Ce sous-client n\'est pas reconnu. Veuillez entrer un nom valide qui existe dans la table clients.',
        ]);

        // Si la validation passe, créez le sous-client
        Sous_Client::create([
            'nom_client' => $request->nom_client,
            'sous_client' => $request->sous_client,
        ]);

        return redirect()->route('sous_clients.index')->with('success', 'Sous Client créé avec succès.');
    }


    // Afficher le formulaire d'édition d'un sous-client
    public function edit($id)
    {
        // Récupérer le sous-client à éditer et tous les clients
        $sous_client = Sous_Client::findOrFail($id);
        $clients = Client::all();
        return view('sous_clients.edit', compact('sous_client', 'clients'));
    }

    // Mettre à jour les informations du sous-client

    // Méthode pour mettre à jour un sous-client
    public function update(Request $request, $id)
    {
        // Récupérer le sous-client par ID
        $sousClient = Sous_Client::findOrFail($id);

        // Validation du formulaire
        $request->validate([
            'nom_client' => 'required|exists:clients,id', // Vérifie que le client existe
            'sous_client' => 'required|string|exists:clients,nom_client', // Vérifie si le sous-client existe dans les clients
        ], [
            'sous_client.exists' => 'Ce sous-client n\'est pas reconnu. Veuillez entrer un nom valide qui existe dans la table clients.',
        ]);

        // Mise à jour des informations du sous-client
        $sousClient->update([
            'nom_client' => $request->nom_client,
            'sous_client' => $request->sous_client,
        ]);

        return redirect()->route('sous_clients.index')->with('success', 'Sous Client mis à jour avec succès.');
    }

    // Supprimer un sous-client
    public function destroy($id)
    {
        // Récupérer et supprimer le sous-client
        $sousClient = Sous_Client::findOrFail($id);
        $sousClient->delete();

        return redirect()->route('sous_clients.index')->with('success', 'Sous Client supprimé avec succès.');
    }
}
