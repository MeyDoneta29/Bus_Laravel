<?php

namespace App\Models;

use App\Models\Ligne;
use App\Models\Receveur;
use App\Models\Chauffeur;
use App\Models\Controlleur;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Bus extends Model
{
    use HasFactory;

    protected $fillable = [
        'immatriculation',
        'marque',
        'capacite',
        'ligne_id',
        'status_id',
    ];
        protected $table = 'buses';

        public function status()
    {
        return $this->belongsTo(Status::class);
    }

    public function ligne()
    {
        return $this->belongsTo(Ligne::class);
    }
    
        public function chauffeurs()
    {
        return $this->belongsToMany(Chauffeur::class, 'affectations')->withTimestamps();
    }

    public function receveurs()
    {
        return $this->belongsToMany(Receveur::class, 'affectations')->withTimestamps();
    }

    public function controleurs()
    {
        return $this->belongsToMany(Controlleur::class, 'affectations')->withTimestamps();
    }
}
