<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\SSOController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/sso/verify', [SSOController::class, 'verify'])->name('sso.verify');
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        $request->session()->put('student_id', Auth::id());
        return redirect()->intended('mes-cours');
    }

    return back()->withErrors([
        'email' => "Utilisateur non trouvé ou identifiants incorrects.",
    ])->withInput();
})->name('login.post');

Route::get('/mes-cours', function () {
    if (!Auth::check()) {
        return redirect()->route('login')->with('message', 'Veuillez vous connecter.');
    }
    return view('courses', ['user' => Auth::user()]);
})->name('courses');

use App\Models\StationSession;
use Illuminate\Support\Facades\Session;

Route::get('/logout', function () {
    // Nettoyage de la table de mapping pour cette session
    StationSession::where('laravel_session_id', Session::getId())->delete();

    Auth::logout();
    session()->invalidate();
    session()->regenerateToken();

    return redirect()->route('login')->with('message', 'Déconnexion réussie.');
})->name('logout');
