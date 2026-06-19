<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class EmployeListComponent extends Component
{
    use WithPagination;
    public $editing = false;
    public function render()
    {
        $employeeRoles = ['admin', 'chauffeur', 'receveur', 'controlleur'];
        $employes = User::whereIn('role', $employeeRoles)
                         ->orderBy('name', 'asc')
                         ->paginate(5);

        return view('livewire.employe-list-component', [
            'employes' => $employes,
        ]);
    }

    //Supprimer un employe
    public function deleteEmploye($id)
    {
        $employe = User::findOrFail($id);
        $employe->delete();
        session()->flash('message', 'Employé supprimé avec succès.');
    }
}
