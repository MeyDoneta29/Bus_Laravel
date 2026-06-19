<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class AuthenticatedRedirectController extends Controller
{
    /**
     * Redirect the user to the appropriate dashboard based on their role.
     */
    public function redirect(): RedirectResponse
    {
        if (Auth::check()) {
            $role = Auth::user()->role;

            switch ($role) {
                case 'admin':
                    return redirect()->route('admin.dashboard');
                case 'chauffeur':
                    return redirect()->route('chauffeur.dashboard');
                case 'controlleur':
                    return redirect()->route('controlleur.dashboard');
                case 'receveur':
                    return redirect()->route('receveur.dashboard');
                default:
                    Auth::logout();
                    return redirect('/login')->with('error', 'Role non défini ou invalide.');
            }
        }

        return redirect('/login');
    }
}
