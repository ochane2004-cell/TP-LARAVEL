<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FormulaireController extends Controller
{
    public function create()
    {
        return view('Formulaire');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email',
            'password' => 'required|confirmed|min:6',
            'bac' => 'required|in:marocain,international',
            'filiere' => 'required|in:SMI,SMA,SEG,PC',
        ]);
        return redirect()->back()->with('success', 'Étudiant ajouté avec succès !');
    }
}
