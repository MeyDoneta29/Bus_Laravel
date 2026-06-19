<?php

namespace App\Models;

use App\Models\Client;
use Illuminate\Database\Eloquent\Model;

class Abonnement extends Model
{
    protected $guarded =['id'];

        public function clients()
    {
        return $this->belongsToMany(Client::class, 'souscriptions')
                    ->withTimestamps();
    }
}
