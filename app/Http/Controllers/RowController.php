<?php

namespace App\Http\Controllers;

use App\Models\Bande;
use App\Models\Row;
use App\Models\Consommation;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class RowController extends Controller
{
    // In RowController.php
    public function index()
    {
        // Get all rows related to the specific band

        $rows = Row::all();

        $bande=Bande::all();

        // Pass the rows and bandeId to the view
        return view('bandes.show', compact('rows', 'bande'));
    }


    // Enregistrer une nouvelle ligne
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'bande_id' => 'required|exists:bandes,id',
            'type' => 'required|string',
            'consommation' => 'required|numeric',
            'effectif' => 'required|integer',
            'date_debut' => 'required|date',
            'souche_id' => 'required|exists:consommation,souch',
            'version' => 'required|exists:consommation,version',
        ]);

        $consommation = Consommation::where('souch', $request->souche_id)
            ->where('version', $request->version)
            ->first();

        if (!$consommation || is_null($consommation->DE) || $consommation->DE <= 0) {
            return redirect()->back()->withErrors(['consommation' => 'La consommation ou DE est incorrecte.']);
        }

        $quantite = $validatedData['effectif'] * $validatedData['consommation'];
        $date_debut = Carbon::parse($validatedData['date_debut']);
        $date_fin = $date_debut->copy()->addDays($consommation->DE);

        Row::create([
            'bande_id' => $validatedData['bande_id'],
            'type' => $validatedData['type'],
            'consommation' => $validatedData['consommation'],
            'effectif' => $validatedData['effectif'],
            'date_debut' => $date_debut,
            'date_fin' => $date_fin,
            'souche_id' => $validatedData['souche_id'],
            'version' => $validatedData['version'],
            'quantite' => $quantite,
        ]);

        return redirect()->back()->with('success', 'Ligne ajoutée avec succès.');
    }

    // Supprimer une ligne

    public function edit($id)
    {
        // Find the row by its ID (assuming the model is named Row)
        $row = Row::findOrFail($id);

        // Pass the row to the edit view
        return view('rows.edit', compact('row'));
    }
    public function update(Request $request, $id)
{
    // Validation des données entrantes
    $validatedData = $request->validate([
        'effectif' => 'required|numeric|min:1',
    ]);

    DB::beginTransaction();
    try {
        // Trouver la ligne (row) correspondante
        $row = Row::findOrFail($id);

        // Mettre à jour l'effectif
        $row->effectif = $validatedData['effectif'];

        // Recalculer la quantité
        $row->quantite = $row->effectif * $row->consommation;

        // Enregistrer les modifications
        $row->save();

        // Récupérer la bande associée
        $bande = $row->bande; // Assurez-vous que la relation est bien définie dans le modèle Row

        // Recalculer la somme des quantités de toutes les lignes de cette bande
        $bande->quantite_bande = $bande->rows->sum('quantite');
        $bande->save();

        DB::commit();

        return redirect()->route('bandes.show', $bande->id)
            ->with('success', 'L\'effectif de la ligne et la somme des quantités de la bande ont été mis à jour avec succès.');
    } catch (\Exception $e) {
        DB::rollBack();
        return redirect()->back()->withErrors(['error' => $e->getMessage()]);
    }
}


public function destroy(Row $row)
{
    DB::beginTransaction();
    try {
        // Identifier la bande associée
        $bandeId = $row->bande_id;

        // Réduire la quantité totale dans la bande
        $quantiteARetirer = $row->quantite;

        // Supprimer la ligne
        $row->delete();

        // Mettre à jour la quantité totale dans la table Bande
        $bande = Bande::findOrFail($bandeId);
        $bande->quantite_bande -= $quantiteARetirer;
        $bande->save();

        DB::commit();

        return redirect()->back()->with('success', 'Ligne supprimée et quantité totale mise à jour avec succès.');
    } catch (\Exception $e) {
        DB::rollBack();
        return redirect()->back()->withErrors(['error' => $e->getMessage()]);
    }
}

public function show($id)
{
    $bande = Bande::findOrFail($id);

    // Calculer la quantité, selon votre logique
    $quantite = $bande->effectif * $bande->consommation;

    return view('bandes.show', compact('bande', 'quantite'));
}

}
