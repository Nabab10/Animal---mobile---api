<?php

namespace App\Http\Controllers;

use Throwable;
use App\Models\Mouvement;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class MouvementController extends Controller
{
    /**
     * Retourne tous les mouvements d'un bovin.
     */
    public function index($bovinId)
    {
        try {
            $mouvements = Mouvement::where('bovin_id', $bovinId)
                ->orderBy('date', 'desc')
                ->get();
            return response()->json(['data' => $mouvements]);
        } catch (Exception $e) {
            Log::error('Erreur récupération mouvements', ['exception' => $e]);
            return response()->json([
                'message' => 'Une erreur est survenue. Veuillez réessayer plus tard.',
            ], 500);
        }
    }
    /**
     * Enregistre un nouveau mouvement.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'bovin_id' => 'required|exists:bovins,id',
                'nom' => 'required|string|max:255',
                'date' => 'required|date',
                'description' => 'nullable|string',
            ],[
                'bovin_id.required' => "L'identifiant du bovin est requis.",
                'bovin_id.exists' => "Le bovin sélectionné n'existe pas.",
                'nom.required' => "Le nom du mouvement est requis.",
                'nom.string' => "Le nom doit être une chaîne de caractères.",
                'nom.max' => "Le nom ne doit pas dépasser 255 caractères.",
                'date.required' => "La date est requise.",
                'date.date' => "La date doit être une date valide.",
                'description.string' => "La description doit être une chaîne de caractères.",
            ]);
            $mouvement = Mouvement::create($validated);

            return response()->json([
                'message' => 'Mouvement créé',
                'data' => $mouvement,
            ], 201);
        } catch (ValidationException $e) {
            Log::warning('Validation Mouvement invalide', ['errors' => $e->errors()]);
            return response()->json([
                'message' => 'Données invalides',
                'errors' => $e->errors(),
            ], 422);
        } catch (Throwable $e) {
            Log::error('Erreur création mouvement', ['exception' => $e]);
            return response()->json([
                'message' => 'Une erreur est survenue. Veuillez réessayer plus tard.',
            ], 500);
        }
    }
}
