<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Boeuf;
use App\Models\Ferme;

class BovinController extends Controller
{
    /**
     * Lister les bovins d'une ferme
     */
    public function index(Request $request, $fermeId)
    {
        try {
            $user = $request->user();

            // Vérifier que la ferme existe
            $ferme = Ferme::find($fermeId);
            if (!$ferme) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ferme non trouvée.',
                ], 404);
            }

            // Vérifier les permissions : fermier ne peut voir que ses propres fermes
            $canViewAll = !$user->hasRole('fermier');
            if (!$canViewAll && $ferme->user_id !== $user->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vous n\'avez pas la permission de voir les bovins de cette ferme.',
                ], 403);
            }

            // Récupérer les bovins de la ferme
            $bovins = Boeuf::where('ferme_id', $fermeId)
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $bovins->map(function ($bovin) {
                    return [
                        'id' => $bovin->id,
                        'nom' => $bovin->nom,
                        'numero_identification' => $bovin->numero_identification,
                        'age' => $bovin->age,
                        'race' => $bovin->race,
                        'statut' => $bovin->statut,
                        'date_naissance' => $bovin->date_naissance?->format('Y-m-d'),
                        'sexe' => $bovin->sexe,
                        'poids' => $bovin->poids,
                        'maladie' => $bovin->maladie,
                        'date_derniere_vaccination' => $bovin->date_derniere_vaccination?->format('Y-m-d'),
                        'date_prochaine_vaccination' => $bovin->date_prochaine_vaccination?->format('Y-m-d'),
                        'medicaments' => $bovin->medicaments,
                        'date_derniere_insemination' => $bovin->date_derniere_insemination?->format('Y-m-d'),
                        'date_accouchement_prevu' => $bovin->date_accouchement_prevu?->format('Y-m-d'),
                        'nombre_veaux' => $bovin->nombre_veaux,
                        'regime_alimentaire' => $bovin->regime_alimentaire,
                        'supplements' => $bovin->supplements,
                        'production_laitiere' => $bovin->production_laitiere,
                        'duree_lactation' => $bovin->duree_lactation,
                        'date_acquisition' => $bovin->date_acquisition?->format('Y-m-d'),
                        'origine' => $bovin->origine,
                        'notes' => $bovin->notes,
                        'created_at' => $bovin->created_at,
                        'updated_at' => $bovin->updated_at,
                    ];
                }),
                'count' => $bovins->count(),
            ], 200);
        } catch (Exception $e) {
            Log::error('Erreur lors de la récupération des bovins : ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des bovins.',
            ], 500);
        }
    }
}

