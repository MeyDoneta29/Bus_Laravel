<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Ligne;

class LigneAddComponent extends Component
{
    public $nom_ligne;
    public $point_depart;
    public $point_arrivee;
    public $distance_km;

    protected $rules = [
        'nom_ligne' => 'required|string|max:255|unique:lignes,nom_ligne',
        'point_depart' => 'required|string|max:255',
        'point_arrivee' => 'required|string|max:255',
        'distance_km' => 'required|numeric|min:0',
    ];

    public function saveLigne()
    {
        $this->validate();

        Ligne::create([
            'nom_ligne' => $this->nom_ligne,
            'point_depart' => $this->point_depart,
            'point_arrivee' => $this->point_arrivee,
            'distance_km' => $this->distance_km,
        ]);

        session()->flash('success', 'La ligne a été ajoutée avec succès.');

        return redirect()->route('admin.lignes-list');
    }

    public function render()
    {
        return view('livewire.ligne-add-component');
    }
}
