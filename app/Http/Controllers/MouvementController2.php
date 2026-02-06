<?php

namespace App\Http\Controllers;

use App\Models\Mouvement2;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MouvementController2 extends Controller
{

    public function index(Request $request)
{
    // Récupérer les dates de la requête, si elles existent
    $dateDu = $request->input('date_du');
    $dateAu = $request->input('date_au');

    // Initialiser la requête pour récupérer tous les mouvements
    $mouvements = Mouvement2::query();

    // Appliquer les filtres si les dates sont fournies
    if ($dateDu) {
        $mouvements = $mouvements->whereDate('date', '>=', Carbon::parse($dateDu));
    }

    if ($dateAu) {
        $mouvements = $mouvements->whereDate('date', '<=', Carbon::parse($dateAu));
    }

    // Récupérer les mouvements avec tri par date décroissante
    $mouvements = $mouvements->orderBy('date', 'desc')->get();

    // Retourner la vue avec les mouvements filtrés
    return view('gestion.index', compact('mouvements'));
}

    public function create()
    {        $typesMouvement = DB::table('mouvements')->distinct()->pluck('type_mouvement');
        $factures = DB::table('BANDES')->select('id', 'ID')->get();


        // Retourner la vue pour créer un nouveau mouvement
        return view( 'GESTION.create', data: compact('typesMouvement','factures'));
    }

    public function store(Request $request)
    {
        // Validation des données
        $request->validate([
            'type_mouvement' => 'required|string|max:255',
            'commentaire' => 'nullable|string|max:255',
            'date' => 'required|date',
            'montant' => 'required|numeric',
            'type' => 'required|in:Recette,Dépense',
            'numero_facture' => 'nullable|exists:BANDEs,id', // Vérifie si le `numero_facture` existe dans la table `mouvements`
            'exp_sage' => 'required|boolean',
        ]);

        // Création du mouvement dans la base de données
        Mouvement2::create($request->all());

        // Redirection avec un message de succès
        return redirect()->route('GESTION.index')->with('success', 'Mouvement ajouté avec succès.');
    }

    public function destroy($id)
{
    // Récupérer le mouvement par son ID
    $mouvement = Mouvement2::findOrFail($id);

    // Supprimer le mouvement
    $mouvement->delete();

    // Rediriger vers la liste des mouvements avec un message de succès
    return redirect()->route('GESTION.index')->with('success', 'Mouvement supprimé avec succès.');
}
public function edit($id)
{
    // Récupérer le mouvement par son ID
    $mouvement = Mouvement2::findOrFail($id);

    // Récupérer les types de mouvements et les factures pour le formulaire
    $typesMouvement = DB::table('mouvements')->distinct()->pluck('type_mouvement');
    $factures = DB::table('BANDES')->select('id', 'ID')->get();

    // Retourner la vue avec les données du mouvement et des options de formulaire
    return view('GESTION.edit', compact('mouvement', 'typesMouvement', 'factures'));
}
public function update(Request $request, $id)
{
    // Validation des données
    $request->validate([
        'type_mouvement' => 'required|string|max:255',
        'commentaire' => 'nullable|string|max:255',
        'date' => 'required|date',
        'montant' => 'required|numeric',
        'type' => 'required|in:Recette,Dépense',
        'numero_facture' => 'nullable|exists:BANDEs,id',
        'exp_sage' => 'required|boolean',
    ]);

    // Récupérer le mouvement à mettre à jour
    $mouvement = Mouvement2::findOrFail($id);

    // Mettre à jour le mouvement avec les nouvelles données
    $mouvement->update($request->all());

    // Rediriger vers la liste des mouvements avec un message de succès
    return redirect()->route('GESTION.index')->with('success', 'Mouvement mis à jour avec succès.');
}

}
