<?php

namespace App\Http\Controllers;

use App\Models\Type;
use Illuminate\Http\Request;

class TypeController extends Controller
{
    public function index(Request $request)
{
    // Rechercher les types si une recherche est effectuée
    $search = $request->input('search');
    $types = Type::where('name', 'like', '%' . $search . '%')->paginate(10);
    // Si un ID de type est passé dans la requête, on charge ce type pour l'édition
    if ($request->has('edit')) {
        $editType = Type::find($request->edit);
    } else {
        $editType = null;
    }

    return view('types.index', compact('types', 'editType'));
}



    public function create()
    {
        return view('types.create'); // Afficher le formulaire de création
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Type::create($request->all()); // Créer un nouveau type

        return redirect()->route('types.index')->with('success', 'Type créé avec succès.');
    }

    public function show(Type $type)
    {
        return view('types.show', compact('type')); // Afficher un type spécifique
    }

    public function edit(Type $type)
    {
        return view('types.edit', compact('type')); // Afficher le formulaire d'édition
    }

    public function update(Request $request, Type $type)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $type->update($request->all()); // Mettre à jour le type

        return redirect()->route('types.index')->with('success', 'Type mis à jour avec succès.');
    }

    public function destroy($id)
    {
        try {
            // Code de suppression du type
            $type = Type::findOrFail($id);
            $type->delete();

            return redirect()->route('types.index')->with('success', 'Type deleted successfully.');

        } catch (\Illuminate\Database\QueryException $e) {
            // Gestion de l'erreur
            if ($e->getCode() == 23000) {
                // Conflit de clé étrangère
                return response()->view('errors.500', ['message' => 'Ce type est encore utilisé.'], 500);
            }

            return response()->view( 'errors.500', ['message' => 'Une erreur est survenue lors de la suppression.'], 500);
        }
    }

}
