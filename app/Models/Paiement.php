<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paiement extends Model
{
    protected $guarded = ['id'];

    public function souscription()
    {
        return $this->belongsTo(Souscription::class);
    }
}
