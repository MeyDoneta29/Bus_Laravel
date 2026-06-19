<?php

namespace App\Models;

use App\Models\Abonnement;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{


    protected $guarded =['id'];

    public function souscriptions()
    {
        return $this->hasMany(Souscription::class);
    }
}
