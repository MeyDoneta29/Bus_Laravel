<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Admin;
use App\Models\Receveur;
use App\Models\Chauffeur;
use App\Models\Controlleur;
use Laravel\Sanctum\HasApiTokens;
use Laravel\Jetstream\HasProfilePhoto;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasApiTokens;

    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory;
    use HasProfilePhoto;
    use Notifiable;
    use TwoFactorAuthenticatable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'telephone',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array<int, string>
     */
    protected $appends = [
        'profile_photo_url',
        'embauche_date',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

        // Relations avec les rôles spécifiques
    public function admin()
    {
        return $this->hasOne(Admin::class);
    }

    public function chauffeur()
    {
        return $this->hasOne(Chauffeur::class);
    }

    public function receveur()
    {
        return $this->hasOne(Receveur::class);
    }

    public function controleur()
    {
        return $this->hasOne(Controlleur::class);
    }

    /**
     * Get the employee's hiring date from the role-specific table.
     *
     * @return string|null
     */
    public function getEmbaucheDateAttribute()
    {
        $roleModel = null;
        switch ($this->role) {
            case 'chauffeur':
                $roleModel = $this->chauffeur;
                break;
            case 'receveur':
                $roleModel = $this->receveur;
                break;
            case 'controlleur':
                $roleModel = $this->controlleur;
                break;
        }

        return $roleModel ? $roleModel->date_embauche : null;
    }
}
