<?php

namespace App\Livewire;

use App\Models\Bus;
use App\Models\Ligne;
use App\Models\Status;
use Livewire\Component;

class BusAddComponent extends Component
{
    public $immatriculation;
    public $marque;
    public $capacite;
    public $ligne_id;
    public $status_id;

    public $lignes;
    public $statuses;

    protected $rules = [
        'immatriculation' => 'required|string|max:255|unique:buses,immatriculation',
        'marque' => 'required|string|max:255',
        'capacite' => 'required|integer|min:1',
        'ligne_id' => 'required|exists:lignes,id',
        'status_id' => 'required|exists:status,id',
    ];

    public function mount()
    {
        $this->lignes = Ligne::all();
        $this->statuses = Status::all();
    }

    public function saveBus()
    {
        $this->validate();

        Bus::create([
            'immatriculation' => $this->immatriculation,
            'marque' => $this->marque,
            'capacite' => $this->capacite,
            'ligne_id' => $this->ligne_id,
            'status_id' => $this->status_id,
        ]);

        session()->flash('success', 'Le bus a été ajouté avec succès.');

        return redirect()->route('admin.bus');
    }

    public function render()
    {
        return view('livewire.bus-add-component');
    }
}
