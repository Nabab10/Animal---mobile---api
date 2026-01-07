<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\Sanitaire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SanitaireController extends Controller
{
    public function index($bovinId)
    {
        try {
            $sanitaires = Sanitaire::where('bovin_id', $bovinId)
                ->orderBy('date', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $sanitaires
            ]);
        } catch (Exception $e) {
            Log::error($e->getMessage());
            return response()->json(['success' => false], 500);
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'bovin_id' => 'required|exists:bovins,id',
            'date' => 'required|date',
            'details' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            $sanitaire = Sanitaire::create($request->all());

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Maladie enregistrée.',
                'data' => $sanitaire
            ], 201);

        } catch (Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage());
            return response()->json(['success' => false], 500);
        }
    }
}
