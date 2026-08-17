<?php

namespace App\Http\Controllers;

use App\Models\Echantillon;
use Illuminate\Http\Request;
use App\Exports\EchantillonsExport; // Import de la classe que nous avons créée
use Maatwebsite\Excel\Facades\Excel; // Import de la façade Excel

class EchantillonController extends Controller
{
    // --- GESTION DE LA PAGE D'ACCUEIL AVEC RECHERCHE SUR PLACE ---

    public function welcome(Request $request) {
        $query = $request->input('q');
        $resultats = null;

        if ($query) {
            // Recherche instantanée sur l'accueil par nom, numéro RM ou gamme
            $resultats = Echantillon::where('nom_reference', 'LIKE', "%{$query}%")
                ->orWhere('rm_numero', 'LIKE', "%{$query}%")
                ->orWhere('gamme', 'LIKE', "%{$query}%")
                ->orderByRaw('CAST(rm_numero AS UNSIGNED) ASC')
                ->get();
        }

        return view('welcome', compact('resultats'));
    }

    public function create() {
        return view('formulaire');
    }

    public function index() {
        $echantillonsP1 = Echantillon::where('partie', 'Partie 1')->orderByRaw('CAST(rm_numero AS UNSIGNED) ASC')->get();
        $echantillonsP2 = Echantillon::where('partie', 'Partie 2')->orderByRaw('CAST(rm_numero AS UNSIGNED) ASC')->get();

        return view('liste', compact('echantillonsP1', 'echantillonsP2'));
    }

    // --- Enregistrements ---

    public function storePartie1(Request $request) {
        $request->validate(['p1_nom' => 'required', 'p1_numero' => 'required', 'p1_gamme' => 'required']);

        $doublon = Echantillon::where('partie', 'Partie 1')
            ->where(function($query) use ($request) {
                $query->where('rm_numero', $request->p1_numero)->orWhere('nom_reference', $request->p1_nom);
            })->exists();

        if ($doublon) return back()->withErrors(['p1_error' => 'Ce numéro ou ce nom existe déjà dans la Partie 1.'])->withInput();

        Echantillon::create([
            'partie' => 'Partie 1',
            'nom_reference' => $request->p1_nom,
            'rm_numero' => $request->p1_numero,
            'gamme' => $request->p1_gamme
        ]);

        return back()->with('success_p1', 'Partie 1 enregistrée avec succès !');
    }

    public function storePartie2(Request $request) {
        $request->validate(['p2_nom' => 'required', 'p2_numero' => 'required', 'p2_gamme' => 'required']);

        $doublon = Echantillon::where('partie', 'Partie 2')
            ->where(function($query) use ($request) {
                $query->where('rm_numero', $request->p2_numero)->orWhere('nom_reference', $request->p2_nom);
            })->exists();

        if ($doublon) return back()->withErrors(['p2_error' => 'Ce numéro ou ce nom existe déjà dans la Partie 2.'])->withInput();

        Echantillon::create([
            'partie' => 'Partie 2',
            'nom_reference' => $request->p2_nom,
            'rm_numero' => $request->p2_numero,
            'gamme' => $request->p2_gamme
        ]);

        return back()->with('success_p2', 'Partie 2 enregistrée avec succès !');
    }

    // --- MÉTHODES D'EXPORT EXCEL ---

    public function exportPartie1() {
        return Excel::download(new EchantillonsExport('Partie 1'), 'Recueil_Partie1_EAR.xlsx');
    }

    public function exportPartie2() {
        return Excel::download(new EchantillonsExport('Partie 2'), 'Recueil_Partie2_EAR.xlsx');
    }
}