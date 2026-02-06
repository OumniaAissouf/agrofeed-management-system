<?php

 namespace App\Http\Controllers;

use App\Models\Row;
use App\Models\Bande;
use App\Models\Client;
use App\Models\Souch;
use App\Models\Consommation;
use App\Models\Eleveur;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class BandeController extends Controller
{
    // Afficher une liste de bandes avec filtres
    public function index(Request $request)
    {
        $client = $request->input('client');
        $souche = $request->input('souche');
        $eleveur = $request->input('eleveur');
        $num_bande = $request->input('num_bande');
        $date_debut = $request->input('date_debut');
        $date_fin = $request->input('date_fin');
        $fin_bande = $request->input('fin_bande');

        $query = Bande::query()->with(['client', 'souche', 'eleveur']);

        if ($client) $query->where('client_id', $client);
        if ($souche) $query->where('souche_id', $souche);
        if ($eleveur) $query->where('eleveur_id', $eleveur);
        if ($num_bande) $query->where('id', $num_bande);
        if ($date_debut && $date_fin) $query->whereBetween('date_debut', [$date_debut, $date_fin]);
        if ($fin_bande) $query->where('fin_bande', $fin_bande == 'Oui' ? 1 : 0);

        $bandes = $query->get();
        $clients = Client::all();
        $souches = Souch::all();
        $eleveurs = Eleveur::all();
        $bandes = $query->paginate(10);

        return view('bandes.index', compact('bandes', 'clients', 'souches', 'eleveurs'));
    }

    // Formulaire de création
    public function create()
    {
        $clients = Client::all();
        $souches = Souch::all();
        $eleveurs = Eleveur::all();

        $versions = Consommation::select('version')->distinct()->get();
        $consommations = Consommation::all();
        $bande = Bande::all();

        return view('bandes.create', compact('clients', 'souches', 'eleveurs', 'versions',"consommations","bande"));
    }

    // Enregistrer une nouvelle bande


    public function store(Request $request)
{
    $validatedData = $request->validate([
        'client_id' => 'required|exists:clients,id',
        'souche_id' => 'required|exists:souch,id',
        'eleveur_id' => 'required|exists:eleveurs,id',
        'effectif' => 'required|integer|min:1',
        'date_debut' => 'required|date',
        'version' => 'required|string',
'fin_bande' => 'required|in:1,0',
    ]);
    $maxDateFin = DB::table('rows')->max('date_fin');
    $dateFinBande = $maxDateFin ? Carbon::parse($maxDateFin) : now();

    DB::beginTransaction();
    try {
        $bande = Bande::create([
            'client_id' => $validatedData['client_id'],
            'souche_id' => $validatedData['souche_id'],
            'eleveur_id' => $validatedData['eleveur_id'],
            'effectif' => $validatedData['effectif'],
            'date_debut' => $validatedData['date_debut'],
            'version' => $validatedData['version'],
            'date_fin' => $dateFinBande,
        ]);

        $bande->refresh();


        // Vérifie si $bande->souche_id et $bande->version ne sont pas null
        if (is_null($bande->souche_id) || is_null($bande->version)) {
            throw new \Exception('Erreur lors de la récupération des données de la bande.');
        }

        // Récupérer les consommations associées à la souche et version
        $consommations = Consommation::where('souch', $bande->souche_id)
            ->where('version', $bande->version)
            ->get();

        if ($consommations->isEmpty()) {
            throw new \Exception('Aucune consommation trouvée pour cette souche et version.');
        }

        // Boucle pour chaque consommation et ajout des lignes associées
        foreach ($consommations as $consommation) {
            Row::create([
                'bande_id' => $bande->id,
                'type' => $consommation->type ?? 'valeur_par_defaut',
                'quantite' => $bande->effectif * $consommation->consommation,
                'effectif' => $bande->effectif,
                'consommation' => $consommation->consommation,
               'a' => $consommation->à,
    'de' => $consommation->De,
    'date_debut' => $bande->date_debut,
    'date_fin' => Carbon::parse($bande->date_debut)->addDays((int)$consommation->à ?? 0),
    'qteliv' => $request->input('qteliv'), ]);
        }

        // Calculer la quantité totale pour cette bande
        $totalQuantite = Row::where('bande_id', $bande->id)->sum('quantite');
        $bande->update(['quantite_bande' => (int) $totalQuantite]);

        DB::commit();
        return redirect()->route('bandes.index')->with('success', 'Bande créée avec succès.');
    } catch (\Exception $e) {
        DB::rollBack();
        return redirect()->back()->withErrors(['error' => $e->getMessage()]);
    }
}


    // Supprimer une bande
    public function destroy(Bande $bande)
    {
        $bande->delete();
        return redirect()->route('bandes.index')->with('success', 'Bande supprimée avec succès.');
    }

    // App\Http\Controllers\BandeController.php

public function edit($id)
{
    // Trouver la bande à modifier par son ID
    $bande = Bande::with(['client', 'souche', 'eleveur'])->findOrFail($id);

    // Récupérer les autres données nécessaires à l'édition (comme les clients, souches, etc.)
    $clients = Client::all();
    $souches = Souch::all();
    $eleveurs = Eleveur::all();
    $versions = Consommation::select('version')->distinct()->get();

    // Retourner la vue avec la bande à modifier
    return view('bandes.edit', compact('bande', 'clients', 'souches', 'eleveurs', 'versions'));
}

    // Calcul de la date de fin

    public function update(Request $request, $id)
{
    $validatedData = $request->validate([
        'client_id' => 'required|exists:clients,id',
        'souche_id' => 'required|exists:souch,id',
        'eleveur_id' => 'required|exists:eleveurs,id',
        'effectif' => 'required|integer|min:1',
        'date_debut' => 'required|date',
        'date_fin' => 'nullable|date',
        'fin_bande' => 'required|in:1,0',
    ]);

    DB::beginTransaction();
    try {
        // Trouver la bande
        $bande = Bande::findOrFail($id);

        // Mettre à jour les détails de la bande
        $bande->client_id = $validatedData['client_id'];
        $bande->souche_id = $validatedData['souche_id'];
        $bande->eleveur_id = $validatedData['eleveur_id'];
        $bande->effectif = $validatedData['effectif'];
        $bande->date_debut = $validatedData['date_debut'];
        $bande->date_fin = $validatedData['date_fin'] ?? $bande->date_fin;
        $bande->fin_bande = $validatedData['fin_bande'];

        $bande->save();

        // Recalculer les lignes (rows) associées
        $rows = $bande->rows; // Assurez-vous que la relation 'rows' est bien définie dans le modèle Bande
        foreach ($rows as $row) {
            $row->effectif = $bande->effectif;
            $row->quantite = $bande->effectif * $row->consommation;
            $row->save();
        }

        // Recalculer la somme des quantités
        $totalQuantite = $bande->rows->sum('quantite');
        $bande->quantite_bande = $totalQuantite;
        $bande->save();

        DB::commit();

        return redirect()->route('bandes.index')->with('success', 'Bande mise à jour avec succès.');
    } catch (\Exception $e) {
        DB::rollBack();
        return redirect()->back()->withErrors(['error' => $e->getMessage()]);
    }
}


    public function getConsommations(Request $request)
    {


        // Valider les paramètres pour éviter les erreurs


        // Récupérer les consommations filtrées
        $consommations = Consommation::where('souch', $request->souche_id)
        ->where('version', operator: $request->version)
                                      ->get();

        return response()->json(['consommations' => $consommations]);
    }

    public function show($id)
    {
        $bande = Bande::with('rows')->findOrFail($id);


        return view('bandes.show', compact('bande'));
    }





}
