<?php

namespace App\Livewire;

use App\Models\Admin;
use App\Models\Chauffeur;
use App\Models\Controlleur;
use App\Models\Receveur;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class EmployeAddComponent extends Component
{
    public $name;
    public $email;
    public $fonction;
    public $telephone;
    public $embauche;

    protected $rules = [
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'fonction' => 'required|string|in:admin,chauffeur,receveur,controlleur',
        'telephone' => 'required|string|max:20',
        'embauche' => 'required|date',
    ];

    public function add()
    {
        $this->validate();

        // 1. Créer l'utilisateur
        $defaultPassword = 'password';
        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($defaultPassword),
            'role' => $this->fonction,
            'telephone' => $this->telephone,
        ]);

        // 2. Créer l'entrée spécifique au rôle
        $employeeData = [
            'user_id' => $user->id,
            'date_embauche' => $this->embauche,
        ];

        switch ($this->fonction) {
            case 'admin':
                Admin::create($employeeData);
                break;
            case 'chauffeur':
                Chauffeur::create($employeeData);
                break;
            case 'receveur':
                Receveur::create($employeeData);
                break;
            case 'controlleur':
                Controlleur::create($employeeData);
                break;
        }

        session()->flash('success', "L'employé a été ajouté. Mot de passe par défaut : " . $defaultPassword);

        return redirect()->route('admin.employe-list');
    }

    public function render()
    {
        return view('livewire.employe-add-component');
    }
}
