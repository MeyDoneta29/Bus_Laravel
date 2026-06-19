<?php

namespace App\Actions\Fortify;

use App\Models\Admin;
use App\Models\Chauffeur;
use App\Models\Controlleur;
use App\Models\Receveur;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use Laravel\Jetstream\Jetstream;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        Validator::make($input, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'role' => ['required', 'string', 'in:admin,chauffeur,controlleur,receveur'],
            'password' => $this->passwordRules(),
            'terms' => Jetstream::hasTermsAndPrivacyPolicyFeature() ? ['accepted', 'required'] : '',
        ])->validate();

        return DB::transaction(function () use ($input) {
            $user = User::create([
                'name' => $input['name'],
                'email' => $input['email'],
                'password' => Hash::make($input['password']),
                'role' => $input['role'],
            ]);

            switch ($input['role']) {
                case 'admin':
                    Admin::create(['user_id' => $user->id]);
                    break;
                case 'chauffeur':
                    Chauffeur::create(['user_id' => $user->id]);
                    break;
                case 'controlleur':
                    Controlleur::create(['user_id' => $user->id]);
                    break;
                case 'receveur':
                    Receveur::create(['user_id' => $user->id]);
                    break;
            }

            return $user;
        });
    }
}
