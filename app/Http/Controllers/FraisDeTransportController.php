<?php

namespace App\Http\Controllers;

use App\Models\frais_de_transport;
use Illuminate\Http\Request;

class FraisDeTransportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Get the search term from the request
        $search = $request->input('search');

        // Query the frais_de_transport model, adding a search filter if provided
        $query = frais_de_transport::query();

        if ($search) {
            $query->where('libllé', 'like', "%{$search}%");
        }

        // Paginate the results (10 items per page)
        $frais_de_transportes = $query->paginate();

        // Pass the current search term to the view to keep it in the search input
        return view('frais_de_transportes.index', compact('frais_de_transportes', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view(view: 'frais_de_transportes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:25',

            'libllé' => 'required|string|max:255',
        ]);

        frais_de_transport::create($request->all());

        return redirect()->route('frais_de_transportes.index')->with('success', 'frais_de_transport ajoutée avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(frais_de_transport $frais_de_transport)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
{
    $frais_de_transport = frais_de_transport::findOrFail($id);  // Ensure the correct variable name
    return view('frais_de_transportes.edit', compact('frais_de_transport'));
}


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
{
    // Validation des données
    $request->validate([
        'code' => 'required|string|max:255',
        'libllé' => 'required|string|max:255',
    ]);

    // Récupération de l'élément à mettre à jour
    $frais_de_transport = frais_de_transport::findOrFail($id);

    // Mise à jour des champs
    $frais_de_transport->code = $request->input('code');
    $frais_de_transport->libllé = $request->input('libllé');
    $frais_de_transport->save();

    // Redirection avec message de succès
    return redirect()->route('frais_de_transportes.index')->with('success', 'Frais de transport modifié avec succès.');
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
{
    $frais_de_transport = Frais_De_Transport::findOrFail($id);
    $frais_de_transport->delete();
    return redirect()->route('frais_de_transportes.index')->with('success', 'Frais de transport supprimé avec succès.');
}
}
