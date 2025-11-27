<?php
// app/Http/Middleware/AdminMiddleware.php - MISE À JOUR
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Vérifier si l'utilisateur est administrateur
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && Auth::user()->isAdmin()) {
            return $next($request);
        }

        return redirect()->route('dashboard')
            ->with('error', 'Accès non autorisé. Réservé aux administrateurs.');
    }
}
