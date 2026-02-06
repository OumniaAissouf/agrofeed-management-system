<?php

namespace App\Http\Controllers;

use App\Models\Eleveur;
use App\Models\Client;
use App\Models\frais_de_Transport;
use Illuminate\Http\Request;

class EleveurController extends Controller
{
    // Afficher la liste des éleveurs avec la recherche par nom du client
    public function index(Request $request)
    {
        $search = $request->input('search');

        // Recherche des éleveurs en fonction du nom du client
        $eleveurs = Eleveur::whereHas('client', function ($query) use ($search) {
            if ($search) {
                $query->where('nom_client', 'like', '%' . $search . '%');
            }
        })
        ->paginate(8); // Pagination avec 3 éleveurs par page

        return view('eleveurs.index', compact('eleveurs', 'search'));
    }

    // Afficher le formulaire de création d'un éleveur
    public function create()
    {
        $clients = Client::all(); // Récupérer tous les clients
        $fraisDeTransport = frais_de_Transport::all(); // Récupérer tous les types de frais de transport
        return view('eleveurs.create', compact('clients', 'fraisDeTransport'));
    }

    // Enregistrer un nouvel éleveur
    public function store(Request $request)
    {
        // Validation des données du formulaire
        $request->validate([
            'client_id' => 'required',
            'code_eleveur' => 'required',
            'code_postal' => 'required',
            'commune' => 'required',
            'ferme' => 'required',
            'adresse' => 'required',
            'KILOM' => 'required',
            'type_transport' => 'required',
            'mode_livraison' => 'required',
            'duree_forfait' => 'required_if:forfait,true',
        ]);

        // Récupération du client
        $client = Client::find($request->client_id);

        // Générer le code éleveur avec l'ID du client et le code entré
        $code_eleveur = $client->id . '-' . $request->input('code_eleveur');

        // Créer un nouvel éleveur
        $eleveur = new Eleveur();
        $eleveur->client_id = $request->client_id;
        $eleveur->code_eleveur = $code_eleveur;
        $eleveur->code_postal = $request->code_postal;
        $eleveur->commune = $request->commune;
        $eleveur->ferme = $request->ferme;
        $eleveur->KILOM = $request->KILOM;
        $eleveur->adresse = $request->adresse;
        $eleveur->tel = $request->tel;
        $eleveur->fax = $request->fax;
        $eleveur->type_transport = $request->type_transport;
        $eleveur->mode_livraison = $request->mode_livraison;
        $eleveur->modifiable_dans_le_bascule = $request->modifiable_dans_le_bascule ? true : false;
        $eleveur->facturation = $request->facturation ? true : false;
        $eleveur->forfait = $request->forfait ? true : false;
        $eleveur->gestion_bandes = $request->gestion_bandes ? true : false;
        $eleveur->gestion_stock = $request->gestion_stock ? true : false;
        $eleveur->duree_forfait = $request->forfait ? $request->duree_forfait : null;

        $eleveur->save();

        return redirect()->route('eleveurs.index')->with('success', 'Éleveur ajouté avec succès.');
    }

    // Afficher le formulaire d'édition d'un éleveur
    public function edit(Eleveur $eleveur)
{
    $clients = Client::all(); // Récupérer tous les clients
    $fraisDeTransport = frais_de_Transport::all(); // Récupérer tous les frais de transport
    return view('eleveurs.edit', compact('eleveur', 'clients', 'fraisDeTransport'));
}


    // Mettre à jour un éleveur existant
    public function update(Request $request, Eleveur $eleveur)
    {
        // Validation des données mises à jour
        $request->validate([
            'client_id' => 'required',
            'code_eleveur' => 'required',
            'code_postal' => 'required',
            'commune' => 'required',
            'ferme' => 'required',
            'adresse' => 'required',
            'KILOM' => 'required',
            'type_transport' => 'required',
            'mode_livraison' => 'required',
            'duree_forfait' => 'required_if:forfait,true',
        ]);

        // Récupérer le client
        $client = Client::find($request->client_id);

        // Générer le code éleveur
        $code_eleveur = $client->id . '-' . $request->input('code_eleveur');

        // Mettre à jour les informations de l'éleveur
        $eleveur->client_id = $request->client_id;
        $eleveur->code_eleveur = $code_eleveur;
        $eleveur->code_postal = $request->code_postal;
        $eleveur->commune = $request->commune;
        $eleveur->ferme = $request->ferme;
        $eleveur->KILOM = $request->KILOM;
        $eleveur->adresse = $request->adresse;
        $eleveur->tel = $request->tel;
        $eleveur->fax = $request->fax;
        $eleveur->type_transport = $request->type_transport;
        $eleveur->mode_livraison = $request->mode_livraison;
        $eleveur->modifiable_dans_le_bascule = $request->modifiable_dans_le_bascule ? true : false;
        $eleveur->facturation = $request->facturation ? true : false;
        $eleveur->forfait = $request->forfait ? true : false;
        $eleveur->gestion_bandes = $request->gestion_bandes ? true : false;
        $eleveur->gestion_stock = $request->gestion_stock ? true : false;
        $eleveur->duree_forfait = $request->forfait ? $request->duree_forfait : null;

        $eleveur->save();

        return redirect()->route('eleveurs.index')->with('success', 'Éleveur mis à jour avec succès.');
    }

    // Supprimer un éleveur
    public function destroy($id)
{
    try {
        // Trouver l'eleveur par son ID
        $eleveur = Eleveur::findOrFail($id);
        $eleveur->delete();

        return redirect()->route('eleveurs.index')->with('success', 'Éleveur supprimé avec succès.');

    } catch (\Illuminate\Database\QueryException $e) {
        // Gestion de l'erreur
        if ($e->getCode() == 23000) {
            // Conflit de clé étrangère
            return response()->view('errors.500', ['message' => 'Cet éleveur est encore utilisé.'], 500);
        }

        return response()->view('errors.500', ['message' => 'Une erreur est survenue lors de la suppression.'], 500);
    }
}


}
