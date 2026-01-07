<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\Vaccination;
use App\Models\Bovin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class VaccinationController extends Controller
{
    /**
     * Récupérer les vaccinations d’un bovin
     */
    public function index($bovinId)
    {
        try {
            $bovin = Bovin::findOrFail($bovinId);

            $vaccinations = Vaccination::where('bovin_id', $bovinId)
                ->orderBy('date_vaccination', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $vaccinations
            ], 200);

        } catch (Exception $e) {
            Log::error('Erreur récupération vaccinations : ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des vaccinations.'
            ], 500);
        }
    }

    /**
     * Ajouter une vaccination
     */
    public function store(Request $request)
    {
        $request->validate([
            'bovin_id' => 'required|exists:bovins,id',
            'date_vaccination' => 'required|date',
            'details' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            $vaccination = Vaccination::create([
                'bovin_id' => $request->bovin_id,
                'date_vaccination' => $request->date_vaccination,
                'details' => $request->details,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Vaccination ajoutée avec succès.',
                'data' => $vaccination
            ], 201);

        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Erreur ajout vaccination : ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l’ajout de la vaccination.'
            ], 500);
        }
    }
}
