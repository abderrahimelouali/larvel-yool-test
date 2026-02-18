<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use App\Models\UsedJti;
use Carbon\Carbon;

use App\Models\StationSession;
use Illuminate\Support\Facades\Session;

class SSOController extends Controller
{
    public function verify(Request $request)
    {
        $token = $request->query('token');

        if (!$token) {
            return response()->view('sso.error', ['message' => 'Token manquant.'], 403)
                ->header('Referrer-Policy', 'no-referrer');
        }

        // Masquage du token dans les logs pour sécurité
        $maskedToken = substr($token, 0, 10) . '...' . substr($token, -10);
        \Log::info('[SSO] Login attempt', ['token_preview' => $maskedToken]);

        try {
            $secret = env('JWT_SECRET', 'super_secret_jwt_key_yool_platform_2024_secret_key');
            $decoded = JWT::decode($token, new Key($secret, 'HS256'));

            // Validation de l'Issuer (iss)
            if ($decoded->iss !== 'yool-station-server') {
                return response()->view('sso.error', ['message' => 'Issuer invalide.'], 403)
                    ->header('Referrer-Policy', 'no-referrer');
            }

            // Validation de l'Audience (aud)
            if ($decoded->aud !== 'yool-platform') {
                return response()->view('sso.error', ['message' => 'Audience invalide.'], 403)
                    ->header('Referrer-Policy', 'no-referrer');
            }

            // Protection Anti-Rejeu (JTI)
            if (UsedJti::where('jti', $decoded->jti)->exists()) {
                return response()->view('sso.error', ['message' => 'Jeton déjà utilisé (Anti-Rejeu).'], 403)
                    ->header('Referrer-Policy', 'no-referrer');
            }

            // Enregistrer le JTI comme utilisé
            UsedJti::create([
                'jti' => $decoded->jti,
                'expires_at' => Carbon::createFromTimestamp($decoded->exp)
            ]);

            // Extraction des données du token décodé
            $studentId = $decoded->sub;
            $stationSessionId = $decoded->sid ?? null;

            // Recherche de l'utilisateur dans la base de données
            $user = \App\Models\User::find($studentId);

            if (!$user) {
                return redirect()->route('login')
                    ->withErrors(['email' => "Utilisateur (ID: $studentId) introuvable. Veuillez vérifier que l'ID système correspond à l'ID de la plateforme YOOL."])
                    ->header('Referrer-Policy', 'no-referrer');
            }

            // Connexion officielle via Laravel Auth
            \Illuminate\Support\Facades\Auth::login($user);

            // Stockage en session (compatibilité avec le code existant)
            $request->session()->put('student_id', $studentId);

            // Regenerate session ID to prevent fixation
            $request->session()->regenerate();

            // MAPPING : Station Session <-> Laravel Session
            if ($stationSessionId) {
                // Remove old mappings for this station session if any (cleanup)
                StationSession::where('sid', $stationSessionId)->delete();

                StationSession::create([
                    'sid' => $stationSessionId,
                    'laravel_session_id' => Session::getId(),
                    'user_id' => $studentId
                ]);
            }

            return redirect()->route('courses')
                ->header('Referrer-Policy', 'no-referrer');

        } catch (\Firebase\JWT\ExpiredException $e) {
            return response()->view('sso.error', ['message' => 'Jeton expiré.'], 403)
                ->header('Referrer-Policy', 'no-referrer');
        } catch (\Exception $e) {
            return response()->view('sso.error', ['message' => 'Validation du jeton échouée : ' . $e->getMessage()], 403)
                ->header('Referrer-Policy', 'no-referrer');
        }
    }
}
