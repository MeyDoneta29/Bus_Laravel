<?php

namespace App\Livewire;

use App\Models\Bus;
use Livewire\Component;

class BusListComponent extends Component
{
    public function render()
    {
        $buses = Bus::with(['ligne', 'status'])->get(); 
        return view('livewire.bus-list-component', compact('buses'));
    }

    public function delete($id)
    {
        $bus = Bus::findOrFail($id);
        $bus->delete();
        session()->flash('message', 'Bus supprimé avec succès.');
    }
}
