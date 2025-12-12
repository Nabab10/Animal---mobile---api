<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Ferme;

class FermeController extends Controller
{
    /**
     * Enregistrer une nouvelle ferme
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'nullable|string|max:255',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
        ], [
            'nom.string' => 'Le nom doit être une chaîne de caractères.',
            'nom.max' => 'Le nom ne doit pas dépasser 255 caractères.',
            'latitude.numeric' => 'La latitude doit être un nombre.',
            'latitude.between' => 'La latitude doit être entre -90 et 90.',
            'longitude.numeric' => 'La longitude doit être un nombre.',
            'longitude.between' => 'La longitude doit être entre -180 et 180.',
        ]);

        try {
            DB::beginTransaction();

            $user = $request->user();

            // Créer la ferme liée à l'utilisateur connecté
            $ferme = Ferme::create([
                'user_id' => $user->id,
                'nom' => $request->nom,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Ferme créée avec succès.',
                'data' => [
                    'id' => $ferme->id,
                    'nom' => $ferme->nom,
                    'latitude' => $ferme->latitude,
                    'longitude' => $ferme->longitude,
                    'user_id' => $ferme->user_id,
                    'created_at' => $ferme->created_at,
                    'updated_at' => $ferme->updated_at,
                ],
            ], 201);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Erreur lors de la création de la ferme : ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'input' => $request->all()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création de la ferme. Veuillez réessayer.',
            ], 500);
        }
    }

    /**
     * Lister les fermes
     * - Technicien : voit toutes les fermes
     * - Fermier : voit uniquement ses propres fermes
     */
    public function index(Request $request)
    {
        try {
            $user = $request->user();

            // Vérifier le rôle de l'utilisateur
            if ($user->hasRole('technicien')) {
                $fermes = Ferme::with('user:id,nom,prenom,email,telephone')
                    ->orderBy('created_at', 'desc')
                    ->get();
            } else {
                $fermes = Ferme::where('user_id', $user->id)
                    ->orderBy('created_at', 'desc')
                    ->get();
            }

            return response()->json([
                'success' => true,
                'data' => $fermes->map(function ($ferme) use ($user) {
                    $data = [
                        'id' => $ferme->id,
                        'nom' => $ferme->nom,
                        'latitude' => $ferme->latitude,
                        'longitude' => $ferme->longitude,
                        'created_at' => $ferme->created_at,
                        'updated_at' => $ferme->updated_at,
                    ];

                    // Si technicien, inclure les informations du propriétaire
                    if ($user->hasRole('technicien') && $ferme->relationLoaded('user')) {
                        $data['proprietaire'] = [
                            'id' => $ferme->user->id,
                            'nom' => $ferme->user->nom,
                            'prenom' => $ferme->user->prenom,
                            'email' => $ferme->user->email,
                            'telephone' => $ferme->user->telephone,
                        ];
                    }

                    return $data;
                }),
                'count' => $fermes->count(),
            ], 200);
        } catch (Exception $e) {
            Log::error('Erreur lors de la récupération des fermes : ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des fermes.',
            ], 500);
        }
    }

    /**
     * Mettre à jour une ferme
     * - Technicien : peut modifier toutes les fermes
     * - Fermier : peut modifier uniquement ses propres fermes
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nom' => 'nullable|string|max:255',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
        ], [
            'nom.string' => 'Le nom doit être une chaîne de caractères.',
            'nom.max' => 'Le nom ne doit pas dépasser 255 caractères.',
            'latitude.numeric' => 'La latitude doit être un nombre.',
            'latitude.between' => 'La latitude doit être entre -90 et 90.',
            'longitude.numeric' => 'La longitude doit être un nombre.',
            'longitude.between' => 'La longitude doit être entre -180 et 180.',
        ]);

        try {
            DB::beginTransaction();
            $user = $request->user();
           
            $ferme = Ferme::find($id);
            if (!$ferme) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Ferme non trouvée.',
                ], 404);
            }

            // Vérifier les permissions selon le rôle
            if ($user->hasRole('technicien')) {
                // Technicien : peut modifier toutes les fermes
            } elseif ($user->hasRole('fermier')) {
                // Fermier : peut modifier uniquement ses propres fermes
                if ($ferme->user_id !== $user->id) {
                    DB::rollBack();
                    return response()->json([
                        'success' => false,
                        'message' => 'Vous n\'avez pas la permission de modifier cette ferme.',
                    ], 403);
                }
            } else {
                // Utilisateur sans rôle défini
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Rôle non défini. Accès refusé.',
                ], 403);
            }

            // Mettre à jour uniquement les champs fournis
            if ($request->has('nom')) {
                $ferme->nom = $request->nom;
            }
            if ($request->has('latitude')) {
                $ferme->latitude = $request->latitude;
            }
            if ($request->has('longitude')) {
                $ferme->longitude = $request->longitude;
            }

            $ferme->save();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Ferme mise à jour avec succès.',
                'data' => [
                    'id' => $ferme->id,
                    'nom' => $ferme->nom,
                    'latitude' => $ferme->latitude,
                    'longitude' => $ferme->longitude,
                    'user_id' => $ferme->user_id,
                    'created_at' => $ferme->created_at,
                    'updated_at' => $ferme->updated_at,
                ],
            ], 200);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Erreur lors de la mise à jour de la ferme : ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'input' => $request->all(),
                'ferme_id' => $id
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour de la ferme. Veuillez réessayer.',
            ], 500);
        }
    }
}
