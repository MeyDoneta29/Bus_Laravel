<?php

namespace App\Models;

use App\Models\Bus;
use App\Models\Facture;
use App\Models\Section;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Ligne extends Model
{
    use HasFactory;

    protected $table = 'lignes';

    protected $fillable = [
        'nom_ligne',
        'point_depart',
        'point_arrivee',
        'distance_km',
    ];

    public function buses()
    {
        return $this->hasMany(Bus::class);
    }

        public function sections()
    {
        return $this->belongsToMany(Section::class, 'factures')
                    ->withPivot(['receveur_id', 'montant', 'date_facture'])
                    ->withTimestamps();
    }

    public function factures()
    {
        return $this->hasMany(Facture::class);
    }
}
