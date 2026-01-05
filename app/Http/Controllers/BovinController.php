<?php

namespace App\Http\Controllers;

use Exception;
use Carbon\Carbon;
use App\Models\Bovin;
use App\Models\Ferme;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class BovinController extends Controller
{
    /**
     * Lister les bovins d'une ferme
     * - Technicien : voit tous les bovins
     * - Fermier : voit uniquement les bovins de ses fermes
     */
    public function index(Request $request, $fermeId)
    {
        try {
            $user = $request->user();
            $canViewAll = !$user->hasRole('fermier');

            $query = Bovin::where('ferme_id', $fermeId);

         
            if (!$canViewAll) {
                $query->whereHas('ferme', function ($q) use ($user) {
                    $q->where('user_id', $user->id);
                });
            }

            $perPage = $request->input('per_page', 10);
            $page = $request->input('page', 1);

            $bovins = $query->with(['mouvements', 'parent'])
                ->orderBy('created_at', 'desc')
                ->paginate($perPage, ['*'], 'page', $page);

            return response()->json([
                'success' => true,
                'data' => $bovins->items(),
                'current_page' => $bovins->currentPage(),
                'last_page' => $bovins->lastPage(),
                'per_page' => $bovins->perPage(),
                'total' => $bovins->total(),
                'from' => $bovins->firstItem(),
                'to' => $bovins->lastItem(),
            ], 200);
        } catch (Exception $e) {
            Log::error('Erreur lors de la récupération des bovins : ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des bovins.',
            ], 500);
        }
    }

    /**
     * Enregistrer un nouveau bovin
     */
    public function store(Request $request)
    {
        Log::info('store', $request->all());
        $request->validate([
            'numero_identification' => 'required|string|max:255|unique:bovins,numero_identification',
            'nom' => 'nullable|string|max:255',
            'race' => 'required|string|max:255',
            'sexe' => 'required|in:male,femelle,Mâle,Femelle',
            'date_naissance' => 'required|date|before_or_equal:today',
            'ferme_id' => 'required|exists:fermes,id',
            'parent_id' => 'nullable|exists:bovins,id',
        ], [
            'numero_identification.required' => 'Le numéro d\'identification est requis.',
            'numero_identification.unique' => 'Ce bovin existe déjà.',
            'race.required' => 'La race est requise.',
            'sexe.required' => 'Le sexe est requis.',
            'sexe.in' => 'Le sexe doit être "Mâle" ou "Femelle".',
            'date_naissance.required' => 'La date de naissance est requise.',
            'date_naissance.date' => 'La date de naissance doit être une date valide.',
            'date_naissance.before_or_equal' => 'La date de naissance ne peut pas être dans le futur.',
            'ferme_id.required' => 'L\'identifiant de la ferme est requis.',
            'ferme_id.exists' => 'La ferme spécifiée n\'existe pas.',
            'parent_id.exists' => 'Le parent spécifié n\'existe pas.',
        ]);

        try {
            DB::beginTransaction();
            $user = $request->user();

          
            $ferme = Ferme::find($request->ferme_id);
            if (!$ferme) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Ferme non trouvée.',
                ], 404);
            }

            if ($user->hasRole('technicien')) {
            } else {
                if ($ferme->user_id !== $user->id) {
                    DB::rollBack();
                    return response()->json([
                        'success' => false,
                        'message' => 'Vous n\'avez pas la permission de créer un bovin dans cette ferme.',
                    ], 403);
                }
            }


            $sexe = strtolower($request->sexe);
            $sexeFormatted = ($sexe === 'male' || $sexe === 'mâle') ? 'Mâle' : 'Femelle';
            $dateNaissance = Carbon::parse($request->date_naissance);

         
            $age = (int) $dateNaissance->diffInDays(Carbon::now());
         
            $bovin = Bovin::create([
                'ferme_id' => $request->ferme_id,
                'parent_id' => $request->parent_id,
                'nom' => $request->nom,
                'numero_identification' => $request->numero_identification,
                'race' => $request->race,
                'sexe' => $sexeFormatted,
                'date_naissance' => $dateNaissance,
                'age' => $age,
            ]);

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Bovin créé avec succès.',
                'data' => [
                    'bovin' => $bovin,
                ],
            ], 201);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Erreur lors de la création du bovin : ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'input' => $request->all(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création du bovin. Veuillez réessayer.',
            ], 500);
        }
    }
}
