<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\Traitement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TraitementController extends Controller
{
    public function index($bovinId)
    {
        try {
            $traitements = Traitement::where('bovin_id', $bovinId)
                ->orderBy('date_traitement', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $traitements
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
            'date_traitement' => 'required|date',
            'details' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            $traitement = Traitement::create($request->all());

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Traitement ajouté.',
                'data' => $traitement
            ], 201);

        } catch (Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage());
            return response()->json(['success' => false], 500);
        }
    }
}
