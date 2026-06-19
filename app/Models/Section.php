<?php

namespace App\Models;

use App\Models\Ligne;
use App\Models\Facture;
use Illuminate\Database\Eloquent\Model;

class Section extends Model
{
        public function lignes()
    {
        return $this->belongsToMany(Ligne::class, 'factures')
                    ->withPivot(['receveur_id', 'montant', 'date_facture'])
                    ->withTimestamps();
    }

    public function factures()
    {
        return $this->hasMany(Facture::class);
    }
}
