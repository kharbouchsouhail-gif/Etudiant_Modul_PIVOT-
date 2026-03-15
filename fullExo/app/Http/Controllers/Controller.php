<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEtudiantRequest;
use App\Models\Etudiant;
use App\Models\Modul;

use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

use Illuminate\Routing\Controller as BaseController;
use Illuminate\Database\QueryException;

class Controller extends BaseController
{
    use AuthorizesRequests;
    public function store(StoreEtudiantRequest $request)
    {
        try {
            $etudiant = Etudiant::create($request->validated());
            $modules = Modul::inRandomOrder()->take(3)->get();
            foreach ($modules as $module) {
                $etudiant->modul()->attach($module->id, [
                    'note' => rand(0, 20)
                ]);
            }
            return response()->json([
                "message" => "Etudiant créé avec succès",
                "data" => $etudiant
            ], 201);

        } catch (QueryException $e) {
            // Vérifie si c’est une violation d’unicité (email déjà pris)
            if ($e->getCode() == 23000) {
                return response()->json([
                    "message" => "Cet étudiant existe déjà."
                ], 409); // 409 = conflict
            }

            // Autres erreurs
            return response()->json([
                "message" => "Erreur lors de la création de l'étudiant."
            ], 500);
        }
    }
    public function index()
    {
        $etudiants = Etudiant::all();
        return response()->json([
            "message" => "all etudiant",
            "data" => $etudiants
        ]);
    }
    // GET /api/etudiants/{id}
    public function show($id)
    {
        $etudiant = Etudiant::find($id);
        return response()->json($etudiant, 200);
    }

    public function update(Request $request, $id)
    {
        $etudiant = Etudiant::findOrFail($id);

        $valid = $request->validate([
            'name' => 'string|max:255',
            'email' => 'email|unique:etudiants,email,' . $id,
            'age' => 'numeric|min:0',
        ]);

        $etudiant->update($valid);

        return response()->json([
            "message" => "Etudiant mis à jour avec succès",
            "data" => $etudiant
        ]);
    }


}
