<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SessionCheckController extends Controller
{
    public function check(Request $request)
    {
        // Si la session a un student_id, c'est OK
        if (session()->has('student_id')) {
            return response()->json(['status' => 'ok'], 200);
        }

        // Sinon, session invalide
        return response()->json(['status' => 'expired'], 401);
    }
}
