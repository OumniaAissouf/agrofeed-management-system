<?php
namespace App\Http\Controllers;

use App\Models\Souch;
use Illuminate\Http\Request;

class SouchController extends Controller
{
    // Affiche la liste des souches

        public function index(Request $request)
        {
            // Get the search term from the request
            $search = $request->input('search');

            // Query the Souch model, adding a search filter if provided
            $query = Souch::query();

            if ($search) {
                $query->where('souch', 'like', "%{$search}%");
            }

            // Paginate the results (10 items per page)
            $souches = $query->paginate(perPage: 10);

            // Pass the current search term to the view to keep it in the search input
            return view('souches.index', compact('souches', 'search'));
        }



    // Affiche le formulaire pour créer une nouvelle souch
    public function create()
    {
        return view('souches.create');
    }

    // Enregistre une nouvelle souch
    public function store(Request $request)
    {
        $request->validate([
            'souch' => 'required|string|max:255',
        ]);

        Souch::create($request->all());

        return redirect()->route('souches.index')->with('success', 'Souch ajoutée avec succès.');
    }

    // Affiche le formulaire pour modifier une souch existante
    public function edit(Souch $souch)
    {
        return view('souches.edit', compact('souch'));
    }

    // Met à jour une souch existante
    public function update(Request $request, Souch $souch)
    {
        $request->validate([
            'souch' => 'required|string|max:255',
        ]);

        $souch->update($request->all());

        return redirect()->route('souches.index')->with('success', 'Souch modifiée avec succès.');
    }

    // Supprime une souch
    public function destroy(Souch $souch)
    {
        $souch->delete();

        return redirect()->route('souches.index')->with('success', 'Souch supprimée avec succès.');
    }
    public function deleteSelected(Request $request)
    {
        $ids = $request->input('ids');

        // Delete the selected souches
        Souch::whereIn('id', $ids)->delete();

        return response()->json(['success' => true]);
    }
}

