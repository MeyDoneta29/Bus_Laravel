<?php

namespace App\Models;

use App\Models\Ligne;
use App\Models\Section;
use App\Models\Receveur;
use Illuminate\Database\Eloquent\Model; 

class Facture extends Model

{
    protected $guarded = ['id'];
        public function ligne()
    {
        return $this->belongsTo(Ligne::class);
    }

    public function section()
    {
        return $this->belongsTo(Section::class);
    }

    public function receveur()
    {
        return $this->belongsTo(Receveur::class);
    }
}
