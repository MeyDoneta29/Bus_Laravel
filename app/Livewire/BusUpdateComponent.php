<?php

namespace App\Livewire;

use App\Models\Bus;
use App\Models\Ligne;
use App\Models\Status;
use Livewire\Component;

class BusUpdateComponent extends Component
{
    public $bus_id;
    public $immatriculation;
    public $marque;
    public $capacite;
    public $ligne_id;
    public $status_id;

    public function mount($id)
    {
        $bus = Bus::findOrFail($id);
        $this->bus_id = $bus->id;
        $this->immatriculation = $bus->immatriculation;
        $this->marque = $bus->marque;
        $this->capacite = $bus->capacite;
        $this->ligne_id = $bus->ligne_id;
        $this->status_id = $bus->status_id;
    }

    protected $rules = [
        'immatriculation' => 'required|string|max:255',
        'marque' => 'required|string|max:255',
        'capacite' => 'required|integer|min:1',
        'ligne_id' => 'required|exists:lignes,id',
        'status_id' => 'required|exists:status,id',
    ];

    public function updateBus()
    {
        $this->validate();

        $bus = Bus::find($this->bus_id);
        $bus->update([
            'immatriculation' => $this->immatriculation,
            'marque' => $this->marque,
            'capacite' => $this->capacite,
            'ligne_id' => $this->ligne_id,
            'status_id' => $this->status_id,
        ]);

        session()->flash('message', 'Bus mis à jour avec succès.');
        return redirect()->route('admin.bus');
    }

    public function render()
    {
        $lignes = Ligne::all();
        $statuses = Status::all();
        return view('livewire.bus-update-component', [
            'lignes' => $lignes,
            'statuses' => $statuses
        ]);
    }
}
