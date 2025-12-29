<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Models\Ferme;

class FermeController extends Controller
{
    /**
     * Enregistrer une nouvelle ferme
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'commune' => 'required|string|max:255',
            'ville' => 'required|string|max:255',
            'departement' => 'required|string|max:255',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ], [
            'nom.required' => 'Le nom de la ferme est requis.',
            'nom.string' => 'Le nom doit être une chaîne de caractères.',
            'nom.max' => 'Le nom ne doit pas dépasser 255 caractères.',
            'commune.required' => 'La commune est requise.',
            'commune.string' => 'La commune doit être une chaîne de caractères.',
            'commune.max' => 'La commune ne doit pas dépasser 255 caractères.',
            'ville.required' => 'La ville est requise.',
            'ville.string' => 'La ville doit être une chaîne de caractères.',
            'ville.max' => 'La ville ne doit pas dépasser 255 caractères.',
            'departement.required' => 'Le département est requis.',
            'departement.string' => 'Le département doit être une chaîne de caractères.',
            'departement.max' => 'Le département ne doit pas dépasser 255 caractères.',
            'latitude.required' => 'La latitude est requise.',
            'latitude.numeric' => 'La latitude doit être un nombre.',
            'latitude.between' => 'La latitude doit être entre -90 et 90.',
            'longitude.required' => 'La longitude est requise.',
            'longitude.numeric' => 'La longitude doit être un nombre.',
            'longitude.between' => 'La longitude doit être entre -180 et 180.',
        ]);

        try {
            DB::beginTransaction();
            $user = $request->user();
            $validatedData = $request->only(['nom', 'commune', 'ville', 'departement', 'latitude', 'longitude']);
            
          
            $validatedData['latitude'] = (float) $validatedData['latitude'];
            $validatedData['longitude'] = (float) $validatedData['longitude'];
            $ferme = Ferme::create(array_merge($validatedData, [
                'user_id' => $user->id,
                'numero_identification' => Str::uuid()->toString(),
            ]));
            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Ferme créée avec succès.',
                'data' => [
                    'id' => $ferme->id,
                    'nom' => $ferme->nom,
                    'commune' => $ferme->commune,
                    'ville' => $ferme->ville,
                    'departement' => $ferme->departement,
                    'latitude' => $ferme->latitude,
                    'longitude' => $ferme->longitude,
                    'numero_identification' => $ferme->numero_identification,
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
            $canViewAll = !$user->hasRole('fermier');
            if ($canViewAll) {
                $fermes = Ferme::with('user:id,nom,prenom,email,telephone')
                    ->withCount('bovins')
                    ->orderBy('created_at', 'desc')
                    ->get();
            } else {
                $fermes = Ferme::where('user_id', $user->id)
                    ->withCount('bovins')
                    ->orderBy('created_at', 'desc')
                    ->get();
            }

            return response()->json([
                'success' => true,
                'data' => $fermes->map(function ($ferme) use ($user, $canViewAll) {
                    $data = [
                        'id' => $ferme->id,
                        'nom' => $ferme->nom,
                        'commune' => $ferme->commune,
                        'ville' => $ferme->ville,
                        'departement' => $ferme->departement,
                        'latitude' => $ferme->latitude,
                        'longitude' => $ferme->longitude,
                        'nombre_bovins' => $ferme->bovins_count ?? 0,
                        'created_at' => $ferme->created_at,
                        'updated_at' => $ferme->updated_at,
                    ];
                  
                    if ($canViewAll && $ferme->relationLoaded('user')) {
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
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nom' => 'nullable|string|max:255',
            'commune' => 'nullable|string|max:255',
            'ville' => 'nullable|string|max:255',
            'departement' => 'nullable|string|max:255',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
        ], [
            'nom.string' => 'Le nom doit être une chaîne de caractères.',
            'nom.max' => 'Le nom ne doit pas dépasser 255 caractères.',
            'commune.string' => 'La commune doit être une chaîne de caractères.',
            'commune.max' => 'La commune ne doit pas dépasser 255 caractères.',
            'ville.string' => 'La ville doit être une chaîne de caractères.',
            'ville.max' => 'La ville ne doit pas dépasser 255 caractères.',
            'departement.string' => 'Le département doit être une chaîne de caractères.',
            'departement.max' => 'Le département ne doit pas dépasser 255 caractères.',
            'latitude.numeric' => 'La latitude doit être un nombre.',
            'latitude.between' => 'La latitude doit être entre -90 et 90.',
            'longitude.numeric' => 'La longitude doit être un nombre.',
            'longitude.between' => 'La longitude doit être entre -180 et 180.',
        ]);

        // Validation personnalisée : latitude et longitude doivent être fournies ensemble
        if (($request->has('latitude') && !$request->has('longitude')) ||
            (!$request->has('latitude') && $request->has('longitude'))) {
            return response()->json([
                'success' => false,
                'message' => 'La latitude et la longitude doivent être fournies ensemble.',
            ], 422);
        }

        try {
            DB::beginTransaction();
           
            $ferme = Ferme::find($id);
            if (!$ferme) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Ferme non trouvée.',
                ], 404);
            }

            // Préparer les données à mettre à jour
            $updateData = $request->only([
                'nom',
                'commune',
                'ville',
                'departement',
            ]);

        
            if ($request->has('latitude') && $request->has('longitude')) {
                $updateData['latitude'] = (float) $request->latitude;
                $updateData['longitude'] = (float) $request->longitude;
            }
         

            $ferme->fill($updateData);
            $ferme->save();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Ferme mise à jour avec succès.',
                'data' => [
                    'id' => $ferme->id,
                    'nom' => $ferme->nom,
                    'commune' => $ferme->commune,
                    'ville' => $ferme->ville,
                    'departement' => $ferme->departement,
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
