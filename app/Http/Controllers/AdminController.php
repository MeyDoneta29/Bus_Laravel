<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AdminController extends Controller
{
    public function dashboard()
    {
        $tickets_vendus = \App\Models\Facture::whereDate('created_at', today())->count();
        $nouveaux_clients = \App\Models\Souscription::whereDate('created_at', today())->count();
        $chiffre_affaire = \App\Models\Paiement::whereDate('created_at', today())->sum('montant_paye');
        $nombre_employes = \App\Models\Admin::count() + \App\Models\Chauffeur::count() + \App\Models\Controlleur::count() + \App\Models\Receveur::count();

        return view('dashboards.admin', compact('tickets_vendus', 'nouveaux_clients', 'chiffre_affaire', 'nombre_employes'));
    }

    public function index()
    {
        return view('pages.admin.page-dashboard');
    }

    public function showEmployeUpdateForm($id)
    {
        $employe = \App\Models\User::findOrFail($id);
        return view('pages.admin.page-employe-update', compact('employe'));
    }
}
