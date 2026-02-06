<?php

namespace App\Http\Controllers;

use App\Models\Consommation;
use App\Models\Souch;
use App\Models\TYPE; 
use Illuminate\Http\Request;

class ConsommationController extends Controller
{
    // عرض جميع الاستهلاكات
    public function index()
{
    $consommations = consommation::with(['souch', 'type'])->paginate(10);
    return view('consommation.index', compact('consommations'));
}


    public function create()
    {

        $souches = Souch::all();
        $types = $types = TYPE::all(); // Cela doit être correct si Type est bien défini
        return view('consommation.create', compact('souches', 'types'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'Souch' => 'required|exists:souch,id',
            'type' => 'required|exists:types_consommation,id', // استخدم "types" الذي هو اسم الجدول الصحيح
            'Version' => 'required|integer',
            'De' => 'required|integer',
            'à' => 'required|integer',
            'consommation' => 'required|integer',

        ]);

        Consommation::create($validatedData);

        return redirect()->route('consommations.index')->with('success', 'Consommation ajoutée avec succès.');
    }

    public function edit($id)
    {
        $consommation = Consommation::findOrFail($id);
        $souches = Souch::all();
        $types = $types = TYPE::all(); // Cela doit être correct si Type est bien défini
        return view('consommation.edit', compact('consommation', 'souches', 'types'));
    }

    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'Souch' => 'required|exists:souch,id',
            'type' => 'required|exists:types_consommation,id', // استخدم "types" الذي هو اسم الجدول الصحيح
            'Version' => 'required|integer',
            'De' => 'required|integer',
            'à' => 'required|integer',
            'consommation' => 'required|integer',

        ]);

        $consommation = Consommation::findOrFail($id);
        $consommation->update($validatedData);

        return redirect()->route('consommations.index')->with('success', 'Consommation mise à jour avec succès.');
    }

    public function destroy($id)
    {
        $consommation = Consommation::findOrFail($id);
        $consommation->delete();
        return redirect()->route('consommations.index')->with('success', 'Consommation supprimée avec succès.');
    }
}
