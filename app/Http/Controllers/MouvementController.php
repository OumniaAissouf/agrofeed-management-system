<?php
namespace App\Http\Controllers;

use App\Models\Mouvement;
use Illuminate\Http\Request;

class MouvementController extends Controller
{
    /**
     * Afficher la liste des mouvements.
     */
    public function index()
{
    $mouvements = Mouvement::paginate(10);  

    return view('mouvements.index', compact('mouvements'));
}


    /**
     * Afficher le formulaire pour créer un mouvement.
     */
    public function create()
    {
        return view('mouvements.create');
    }

    /**
     * Enregistrer un nouveau mouvement dans la base de données.
     */
    public function store(Request $request)
    {
        // Validation des données
        $request->validate([
            'code' => 'required|string|max:255',
            'type_mouvement' => 'required|string|max:255',
            'mouvement_type' => 'required|in:recette,depense',
        ]);

        // Créer un nouveau mouvement
        Mouvement::create([
            'code' => $request->code,
            'type_mouvement' => $request->type_mouvement,
            'mouvement_type' => $request->mouvement_type,
        ]);

        // Rediriger avec un message de succès
        return redirect()->route('mouvements.index')->with('success', 'Mouvement enregistré avec succès !');
    }

    /**
     * Afficher un mouvement spécifique (non utilisé ici mais disponible).
     */
    public function show()
    {

    }

    /**
     * Afficher le formulaire d'édition d'un mouvement (non utilisé ici mais disponible).
     */
    public function edit($id)
    {
        $mouvement = Mouvement::findOrFail($id);
        return view('mouvements.edit', compact('mouvement'));
    }

    /**
     * Mettre à jour un mouvement spécifique (non utilisé ici mais disponible).
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'code' => 'required|string|max:255',
            'type_mouvement' => 'required|string|max:255',
            'mouvement_type' => 'required|in:recette,depense',
        ]);

        $mouvement = Mouvement::findOrFail($id);
        $mouvement->update($request->all());

        return redirect()->route('mouvements.index')->with('success', 'Mouvement mis à jour avec succès !');
    }

    /**
     * Supprimer un mouvement spécifique (non utilisé ici mais disponible).
     */
    public function destroy($id)
    {
        $mouvement = Mouvement::findOrFail($id);
        $mouvement->delete();

        return redirect()->route('mouvements.index')->with('success', 'Mouvement supprimé avec succès !');
    }
}
