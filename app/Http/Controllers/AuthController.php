<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Cache;
use App\Models\User;
use App\Mail\VerificationCodeMail;

class AuthController extends Controller
{

    public function login(Request $request)
    {
        Log::info('in');
        Log::info($request->all());
        $request->validate([
            'identifier' => 'required|string',
            'password' => 'required|string',
            'login_type' => 'required|in:email,phone',
        ], [
            'identifier.required' => "L'email ou le numéro de téléphone est obligatoire.",
            'password.required' => "Le mot de passe est obligatoire.",
            'login_type.required' => "Le type de connexion est obligatoire.",
            'login_type.in' => "Le type de connexion doit être 'email' ou 'phone'.",
        ]);

        try {
            DB::beginTransaction();

            $identifier = $request->identifier;
            $password = $request->password;
            $loginType = $request->login_type;

            if ($loginType === 'email') {
                $user = User::where('email', $identifier)->first();
                if (!$user || !Hash::check($password, $user->password)) {
                    DB::rollBack();
                    return response()->json([
                        'success' => false,
                        'message' => 'Identifiants incorrects',
                    ], 401);
                }
                if (!$user->email) {
                    DB::rollBack();
                    return response()->json([
                        'success' => false,
                        'message' => 'Aucun email associé à ce compte.',
                    ], 400);
                }

                // Générer le code de vérification
                $verificationCode = str_pad(rand(0, 99999), 5, '0', STR_PAD_LEFT);
                $verificationToken = bin2hex(random_bytes(32));
                $codeHash = hash('sha256', $verificationCode . $user->id . config('app.key'));
                $cacheKey = 'verification_' . hash('sha256', $verificationToken);

                // Stocker les données de vérification
                Cache::put($cacheKey, [
                    'code_hash' => $codeHash,
                    'user_id' => $user->id,
                    'created_at' => now()->timestamp,
                    'attempts' => 0,
                    'login_type' => 'email',
                ], now()->addMinutes(5));


                try {
                    $userName = trim(($user->prenom ?? '') . ' ' . ($user->nom ?? ''));
                    Mail::to($user->email)->send(new VerificationCodeMail($verificationCode, $userName));

                    DB::commit();
                    return response()->json([
                        'success' => true,
                        'requires_verification' => true,
                        'verification_token' => $verificationToken,
                        'message' => 'Un code de vérification a été envoyé à votre adresse email.',
                        'email' => $this->maskEmail($user->email),
                    ], 200);
                } catch (Exception $mailException) {
                    DB::rollBack();
                    Log::error('Erreur lors de l\'envoi de l\'email : ' . $mailException->getMessage());
                    return response()->json([
                        'success' => false,
                        'message' => 'Erreur lors de l\'envoi du code de vérification. Veuillez réessayer.',
                    ], 500);
                }
            } else {
                // Connexion par téléphone - connexion directe (pas de code)
                $phoneDigits = preg_replace('/[^0-9]/', '', $identifier);
                if (strlen($phoneDigits) !== 10) {
                    return response()->json([
                        'success' => false,
                        'message' => "Le numéro de téléphone n'est pas valide.",
                        'errors' => [
                            'identifier' => ["Le numéro de téléphone n'est pas valide"]
                        ]
                    ], 422);
                }

                if (!preg_match('/^01/', $phoneDigits)) {
                    return response()->json([
                        'success' => false,
                        'message' => "Le numéro de téléphone n'est pas valide",
                        'errors' => [
                            'identifier' => ["Le numéro de téléphone n'est pas valide"]
                        ]
                    ], 422);
                }

                $user = User::where('telephone', $phoneDigits)->first();

                if (!$user || !Hash::check($password, $user->password)) {
                    DB::rollBack();
                    return response()->json([
                        'success' => false,
                        'message' => 'Identifiants incorrects',
                    ], 401);
                }

                // Créer le token Passport
                $token = $user->createToken('Bovin API Token')->accessToken;

                DB::commit();

                // Charger les rôles de l'utilisateur
                $user->load('roles');

                return response()->json([
                    'success' => true,
                    'requires_verification' => false,
                    'message' => 'Connexion réussie',
                    'token' => $token,
                    'token_type' => 'Bearer',
                    'user' => [
                        'id' => $user->id,
                        'nom' => $user->nom,
                        'prenom' => $user->prenom,
                        'email' => $user->email,
                        'telephone' => $user->telephone,
                        'roles' => $user->roles->pluck('name')->toArray(),
                    ],
                ], 200);
            }
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Erreur lors de la connexion : ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'input' => $request->all()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue, veuillez réessayer plus tard.',
            ], 500);
        }
    }

    /**
     * Vérifier le code de vérification (pour connexion email)
     */
    public function verifyCode(Request $request)
    {
        $request->validate([
            'verification_token' => 'required|string',
            'code' => 'required|string|size:5',
        ], [
            'verification_token.required' => 'Le token de vérification est obligatoire.',
            'code.required' => 'Le code de vérification est obligatoire.',
            'code.size' => 'Le code doit contenir exactement 5 chiffres.',
        ]);

        try {
            $verificationToken = $request->verification_token;
            $cacheKey = 'verification_' . hash('sha256', $verificationToken);
            $verificationData = Cache::get($cacheKey);

            if (!$verificationData) {
                return response()->json([
                    'success' => false,
                    'message' => 'Code expiré . Veuillez demander un nouveau code.',
                ], 400);
            }

            $userId = $verificationData['user_id'];
            $storedCodeHash = $verificationData['code_hash'];
            $attempts = $verificationData['attempts'] ?? 0;

            // Rate limiting : Maximum 5 tentatives
            if ($attempts >= 5) {
                Cache::forget($cacheKey);
                Cache::put('verification_attempts_' . $userId, true, now()->addMinutes(15));
                return response()->json([
                    'success' => false,
                    'message' => 'Trop de tentatives échouées. Veuillez vous reconnecter et demander un nouveau code.',
                ], 429);
            }

            // Vérifier si l'utilisateur est temporairement bloqué
            $isBlocked = Cache::get('verification_attempts_' . $userId);
            if ($isBlocked) {
                return response()->json([
                    'success' => false,
                    'message' => ' Trop de tentatives. Veuillez réessayer dans quelques minutes.',
                ], 429);
            }

            $code = $request->code;
            $codeHash = hash('sha256', $code . $userId . config('app.key'));

            if (!hash_equals($storedCodeHash, $codeHash)) {
                $verificationData['attempts'] = $attempts + 1;
                Cache::put($cacheKey, $verificationData, now()->addMinutes(5));

                $remainingAttempts = 5 - $attempts - 1;
                $message = $remainingAttempts > 0
                    ? "Code incorrect. Il vous reste {$remainingAttempts} tentative(s)."
                    : "Code incorrect. Vous avez atteint le nombre maximum de tentatives.";

                return response()->json([
                    'success' => false,
                    'message' => $message,
                ], 400);
            }

            // Code correct - Récupérer l'utilisateur
            $user = User::find($userId);

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Utilisateur non trouvé.',
                ], 404);
            }

            // Créer le token Passport
            $token = $user->createToken('Bovin API Token')->accessToken;

            // Charger les rôles de l'utilisateur
            $user->load('roles');

            // Nettoyer les données de vérification
            Cache::forget($cacheKey);
            Cache::forget('verification_attempts_' . $userId);

            return response()->json([
                'success' => true,
                'message' => 'Connexion réussie',
                'token' => $token,
                'token_type' => 'Bearer',
                'user' => [
                    'id' => $user->id,
                    'nom' => $user->nom,
                    'prenom' => $user->prenom,
                    'email' => $user->email,
                    'telephone' => $user->telephone,
                    'roles' => $user->roles->pluck('name')->toArray(),
                ],
            ], 200);
        } catch (Exception $e) {
            Log::error('Erreur lors de la vérification du code : ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors de la vérification.',
            ], 500);
        }
    }

    /**
     * Renvoyer le code de vérification
     */
    public function resendCode(Request $request)
    {
        $request->validate([
            'verification_token' => 'required|string',
        ], [
            'verification_token.required' => 'Le token de vérification est obligatoire.',
        ]);

        try {
            // Rate limiting pour le renvoi
            $resendAttemptsKey = 'resend_code_attempts_' . request()->ip();
            $resendAttempts = Cache::get($resendAttemptsKey, 0);

            if ($resendAttempts >= 3) {
                return response()->json([
                    'success' => false,
                    'message' => 'Limite atteint . Veuillez réessayer dans quelques minutes.',
                ], 429);
            }

            $verificationToken = $request->verification_token;
            $cacheKey = 'verification_' . hash('sha256', $verificationToken);
            $verificationData = Cache::get($cacheKey);

            if (!$verificationData || !isset($verificationData['user_id'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Session de vérification invalide. Veuillez vous reconnecter.',
                ], 401);
            }

            $userId = $verificationData['user_id'];
            $loginType = $verificationData['login_type'] ?? 'email';
            $user = User::find($userId);

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Utilisateur non trouvé.',
                ], 404);
            }

            // Vérifier que l'utilisateur a un email pour recevoir le code
            if ($loginType === 'email' && !$user->email) {
                return response()->json([
                    'success' => false,
                    'message' => 'Email manquant pour ce compte.',
                ], 404);
            }

            // Générer un nouveau code
            $verificationCode = str_pad(rand(0, 99999), 5, '0', STR_PAD_LEFT);
            $codeHash = hash('sha256', $verificationCode . $userId . config('app.key'));

            // Mettre à jour les données de vérification
            $verificationData['code_hash'] = $codeHash;
            $verificationData['attempts'] = 0;
            $verificationData['created_at'] = now()->timestamp;

            Cache::put($cacheKey, $verificationData, now()->addMinutes(5));
            Cache::put($resendAttemptsKey, $resendAttempts + 1, now()->addMinutes(5));

            try {
                $userName = trim(($user->prenom ?? '') . ' ' . ($user->nom ?? ''));

                if ($loginType === 'email') {
                    Mail::to($user->email)->send(new VerificationCodeMail($verificationCode, $userName));

                    return response()->json([
                        'success' => true,
                        'message' => 'Un nouveau code de vérification a été envoyé à votre adresse email.',
                    ], 200);
                } else {
                    return response()->json([
                        'success' => false,
                        'message' => 'Le renvoi de code par SMS n\'est pas disponible pour le moment.',
                    ], 400);
                }
            } catch (Exception $sendException) {
                Log::error('Erreur lors de l\'envoi du code : ' . $sendException->getMessage(), [
                    'type' => $loginType
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Erreur lors de l\'envoi du code. Veuillez réessayer.',
                ], 500);
            }
        } catch (Exception $e) {
            Log::error('Erreur lors du renvoi du code : ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'envoi du code. Veuillez réessayer.',
            ], 500);
        }
    }

    /**
     * Déconnexion
     */
    public function logout(Request $request)
    {
        try {
            $user = $request->user();
            if ($user) {
                $user->tokens->each(function ($token) {
                    $token->revoke();
                });
            }

            return response()->json([
                'success' => true,
                'message' => 'Déconnexion réussie.'
            ], 200);
        } catch (Exception $e) {
            Log::error('Erreur lors de la déconnexion : ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erreur serveur, impossible de se déconnecter.'
            ], 500);
        }
    }

    /**
     * Obtenir les informations de l'utilisateur connecté
     */
    public function me(Request $request)
    {
        try {
            $user = $request->user();
            
            // Charger les rôles de l'utilisateur
            $user->load('roles');

            return response()->json([
                'success' => true,
                'user' => [
                    'id' => $user->id,
                    'nom' => $user->nom,
                    'prenom' => $user->prenom,
                    'email' => $user->email,
                    'telephone' => $user->telephone,
                    'roles' => $user->roles->pluck('name')->toArray(),
                ],
            ], 200);
        } catch (Exception $e) {
            Log::error('Erreur lors de la récupération de l\'utilisateur : ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des informations.',
            ], 500);
        }
    }

    /**
     * Masquer l'email pour l'affichage
     */
    private function maskEmail($email)
    {
        $parts = explode('@', $email);
        if (count($parts) !== 2) {
            return $email;
        }
        $username = $parts[0];
        $domain = $parts[1];

        $maskedUsername = substr($username, 0, 2) . str_repeat('*', max(0, strlen($username) - 2));

        return $maskedUsername . '@' . $domain;
    }
}
