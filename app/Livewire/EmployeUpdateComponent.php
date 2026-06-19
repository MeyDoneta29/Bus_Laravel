<?php

namespace App\Livewire;

use App\Models\Admin;
use App\Models\Chauffeur;
use App\Models\Controlleur;
use App\Models\Receveur;
use App\Models\User;
use Livewire\Component;

class EmployeUpdateComponent extends Component
{
    public $employe;
    public $employeId;
    public $name, $email, $telephone, $role, $embauche;

    public function mount(User $employe)
    {
        $this->employe = $employe;
        $this->employeId = $employe->id;
        $this->name = $employe->name;
        $this->email = $employe->email;
        $this->telephone = $employe->telephone;
        $this->role = $employe->role;

        $roleModel = null;
        switch ($employe->role) {
            case 'admin':
                $roleModel = Admin::where('user_id', $employe->id)->first();
                break;
            case 'chauffeur':
                $roleModel = Chauffeur::where('user_id', $employe->id)->first();
                break;
            case 'receveur':
                $roleModel = Receveur::where('user_id', $employe->id)->first();
                break;
            case 'controlleur':
                $roleModel = Controlleur::where('user_id', $employe->id)->first();
                break;
        }

        if ($roleModel && isset($roleModel->date_embauche)) {
            $this->embauche = $roleModel->date_embauche;
        }
    }

    public function update()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $this->employeId,
            'telephone' => 'nullable|string|max:20',
            'role' => 'required|string|in:admin,chauffeur,receveur,controlleur',
            'embauche' => 'nullable|date',
        ]);

        $employe = User::findOrFail($this->employeId);
        $oldRole = $employe->role;

        $employe->update([
            'name' => $this->name,
            'email' => $this->email,
            'telephone' => $this->telephone,
            'role' => $this->role,
        ]);

        if ($oldRole && $oldRole !== $this->role) {
            $oldModelName = 'App\\Models\\' . ucfirst($oldRole);
            if (class_exists($oldModelName)) {
                $oldModelName::where('user_id', $employe->id)->delete();
            }
        }

        $newRoleModelName = 'App\\Models\\' . ucfirst($this->role);
        if (class_exists($newRoleModelName)) {
            $newRoleModelName::updateOrCreate(
                ['user_id' => $employe->id],
                ['date_embauche' => $this->embauche]
            );
        }

        session()->flash('message', 'Employé mis à jour avec succès.');
        return redirect()->route('admin.employe-list');
    }


    public function render()
    {
        return view('livewire.employe-update-component');
    }
}

