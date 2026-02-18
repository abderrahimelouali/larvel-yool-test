<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use App\Models\StationSession;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Log;

class RemoteLogoutController extends Controller
{
    public function logout(Request $request)
    {
        Log::info('--- Remote Logout Webhook Received (REAL) ---');

        // 1. Récupérer le token (GET ou JSON Body)
        $token = $request->input('token');

        if (!$token) {
            return response()->json(['error' => 'Token manquant'], 401);
        }

        // Masquage du token dans les logs
        $maskedToken = substr($token, 0, 10) . '...' . substr($token, -10);
        Log::info('[LOGOUT] Token received', ['token_preview' => $maskedToken]);

        try {
            // 2. Vérifier la signature (Même secret que SSO)
            $secret = env('JWT_SECRET');
            $decoded = JWT::decode($token, new Key($secret, 'HS256'));

            Log::info('Remote Logout: Token décodé', ['sid' => $decoded->sid ?? 'N/A']);

            // 2b. Vérifier que c'est bien une action de LOGOUT
            if (($decoded->action ?? '') !== 'logout') {
                Log::warning('Remote Logout: Action invalide', ['action' => $decoded->action ?? 'NULL']);
                return response()->json(['error' => 'Action invalide dans le token'], 400);
            }

            // 2c. Vérifier l'Issuer (iss)
            if (($decoded->iss ?? '') !== 'yool-station-server') {
                Log::warning('Remote Logout: Issuer invalide', ['iss' => $decoded->iss ?? 'NULL']);
                return response()->json(['error' => 'Issuer invalide'], 400);
            }

            // 3. Extraire le SID (Station Session ID)
            $stationSessionId = $decoded->sid ?? null;

            if (!$stationSessionId) {
                return response()->json(['error' => 'SID manquant dans le token'], 400);
            }

            // 4. Trouver la session Laravel correspondante
            $mapping = StationSession::where('sid', $stationSessionId)->first();

            if ($mapping) {
                Log::info('Remote Logout: Mapping trouvé, destruction de la session...', ['laravel_session_id' => $mapping->laravel_session_id]);

                // 5. Invalider la session Laravel (DB Driver)
                DB::table('sessions')->where('id', $mapping->laravel_session_id)->delete();

                // 6. Nettoyer le mapping
                $mapping->delete();

                Log::info('Remote Logout: Session détruite avec succès');

                return response()->json([
                    'message' => 'Session déconnectée avec succès',
                    'sid' => $stationSessionId,
                    'laravel_session_id' => $mapping->laravel_session_id
                ]);
            } else {
                Log::warning('Remote Logout: Aucune session active trouvée pour ce SID', ['sid' => $stationSessionId]);
                return response()->json(['message' => 'Aucune session active trouvée pour ce SID'], 404);
            }

        } catch (\Exception $e) {
            Log::error('Remote Logout: Exception', ['message' => $e->getMessage()]);
            return response()->json(['error' => 'Jeton invalide : ' . $e->getMessage()], 401);
        }
    }
}
