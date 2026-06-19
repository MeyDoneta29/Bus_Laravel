<?php

namespace App\Livewire;

use App\Models\Client;
use Livewire\Component;
use Illuminate\Support\Facades\DB;

class ClientListComponent extends Component
{
    use \Livewire\WithPagination;

    public $isOpen = false;
    public $clientId, $nom, $prenom, $date_naissance, $validite_abonnement;

    public function render()
    {
        return view('livewire.client-list-component', [
            'clients' => Client::orderBy('nom', 'asc')->paginate(10),
        ]);
    }

    public function create()
    {
        $this->resetInputFields();
        $this->openModal();
    }

    public function openModal()
    {
        $this->isOpen = true;
    }

    public function closeModal()
    {
        $this->isOpen = false;
    }

    private function resetInputFields()
    {
        $this->clientId = null;
        $this->nom = '';
        $this->prenom = '';
        $this->date_naissance = '';
        $this->validite_abonnement = '';
    }

    public function store()
    {
        $this->validate([
            'nom' => 'required',
            'prenom' => 'required',
            'date_naissance' => 'required|date',
            'validite_abonnement' => 'required|date',
        ]);

        Client::updateOrCreate(['id' => $this->clientId], [
            'nom' => $this->nom,
            'prenom' => $this->prenom,
            'date_naissance' => $this->date_naissance,
            'validite_abonnement' => $this->validite_abonnement,
        ]);

        session()->flash('message', 
            $this->clientId ? 'Client mis à jour avec succès.' : 'Client créé avec succès.');

        $this->closeModal();
        $this->resetInputFields();
    }

    public function edit($id)
    {
        $client = Client::findOrFail($id);
        $this->clientId = $id;
        $this->nom = $client->nom;
        $this->prenom = $client->prenom;
        $this->date_naissance = $client->date_naissance;
        $this->validite_abonnement = $client->validite_abonnement;
    
        $this->openModal();
    }

    public function delete($id)
    {
        DB::transaction(function () use ($id) {
            $client = Client::with('souscriptions')->findOrFail($id);

            // Supprimer manuellement les abonnements associés.
            // La contrainte de la base de données devrait s'occuper des paiements liés.
            $client->souscriptions()->delete();

            // Maintenant, supprimer le client lui-même.
            $client->delete();
        });

        session()->flash('message', 'Client et toutes ses données associées ont été supprimés avec succès.');
    }
}
