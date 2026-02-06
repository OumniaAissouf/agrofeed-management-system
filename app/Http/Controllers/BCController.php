<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\PDF;
use App\Models\BC;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BCController extends Controller
{
    // Méthode pour afficher les 100 premiers enregistrements
    public function index()
    {
        // Récupérer les données de la table T_BC_BLOCAGE avec les informations supplémentaires
        $blocages = BC::selectRaw('
            [ID], [BC],
            isnull((select top 1 ct_intitule from f_comptet where ct_num=client ),\'\') as client,
            isnull((select top 1 CO_Nom +\' \' + CO_Prenom from F_COLLABORATEUR where co_no=rep),\'\') as rep,
            format([DATES],\'dd/MM/yyyy\') as DATES,
            isnull([Plafond],0) as Plafond,
            isnull([solde],0) as solde,
            isnull([NonEchu],0) as portefeuille,
            isnull([Encours_REGL],0) as encours,
            isnull(mont_bloque,0) as mbc,
            isnull([Preparations],0) as Preparations,
            isnull([cmd_encours],0) as cmd_encours,
            isnull([depasement],0) as depasement,
            isnull([IMPAYE],0) as IMPAYE,
            [STATUTS],
            isnull([PERSON_AUTORISE],\'\') as PERSON_AUTORISE,
            [chemin]
        ')
        ->from('T_BC_BLOCAGE')
        ->orderBy('ID', 'desc')
        ->limit(100)
        ->get();

        return view('bc.index', compact('blocages'));
    }

    // Méthode pour télécharger le PDF
    public function downloadPdf($id)
    {
        // Récupérer les données du blocage en fonction de l'ID
        $blocages = BC::selectRaw('
            [ID], [BC],
            isnull((select top 1 ct_intitule from f_comptet where ct_num=client ),\'\') as client,
            isnull((select top 1 CO_Nom +\' \' + CO_Prenom from F_COLLABORATEUR where co_no=rep),\'\') as rep,
            format([DATES],\'dd/MM/yyyy\') as DATES,
            isnull([Plafond],0) as Plafond,
            isnull([solde],0) as solde,
            isnull([NonEchu],0) as portefeuille,
            isnull([Encours_REGL],0) as encours,
            isnull(mont_bloque,0) as mbc,
            isnull([Preparations],0) as Preparations,
            isnull([cmd_encours],0) as cmd_encours,
            isnull([depasement],0) as depasement,
            isnull([IMPAYE],0) as IMPAYE,
            [STATUTS],
            isnull([PERSON_AUTORISE],\'\') as PERSON_AUTORISE,
            [chemin]
        ')
        ->from('T_BC_BLOCAGE')
        ->where('ID', $id)
        ->first();

        // Vérifier si le blocage existe
        if ($blocages) {
            // Générer le PDF à partir de la vue
            $pdf = PDF::loadView('bc.pdf', compact('blocages'));

            // Ajouter une signature cachée dans le PDF (texte en bas de page)

            // Télécharger le PDF
            return $pdf->download('blocages_' . $blocages->BC . '_' . $blocages->client . '.pdf');
        } else {
            return redirect()->route('bc.index')->with('error', 'Blocage non trouvé.');
        }
    }

}
