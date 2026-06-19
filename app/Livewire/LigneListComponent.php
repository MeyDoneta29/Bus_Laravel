<?php

namespace App\Livewire;

use App\Models\Ligne;
use Livewire\Component;
use Livewire\WithPagination;

class LigneListComponent extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public function render()
    {
        $lignes = Ligne::withCount('buses')->paginate(5);

        return view('livewire.ligne-list-component', [
            'lignes' => $lignes,
        ]);
    }
}
