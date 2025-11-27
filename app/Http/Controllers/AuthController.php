<?php
// app/Http/Controllers/AuthController.php
namespace App\Http\Controllers;

use App\Models\User;
use App\Models\ParentModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    /**
     * Affichage du formulaire de connexion
     */
    public function showLogin()
    {
        return view('auth.login');
    }


    /**
     * Traitement de la connexion
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();
            if ($user->isParent()) {
                return redirect()->route('dashboard');
            }

            // Si c'est un admin (pas encore implémenté)
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors([
            'email' => 'Les identifiants fournis sont incorrects.',
        ])->onlyInput('email');
    }

    /**
     * Affichage du formulaire d'inscription parent
     */
    public function showParentRegister()
    {
        return view('auth.register-parent');
    }

    /**
     * Traitement de l'inscription parent
     */
    public function registerParent(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:255',
            'relationship' => 'required|string|max:50'
        ]);

        DB::transaction(function () use ($validated) {
            // Création de l'utilisateur
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
            ]);

            // Création du profil parent
            ParentModel::create([
                'user_id' => $user->id,
                'phone' => $validated['phone'],
                'address' => $validated['address'],
                'relationship' => $validated['relationship'],
                'city' => 'Lomé'
            ]);
        });

        // Connexion automatique après inscription
        Auth::attempt([
            'email' => $validated['email'],
            'password' => $validated['password']
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Votre compte a été créé avec succès!');
    }

    /**
     * Déconnexion
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
