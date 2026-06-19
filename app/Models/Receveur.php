<?php

namespace App\Models;

use App\Models\Bus;
use App\Models\User;
use App\Models\Facture;
use Illuminate\Database\Eloquent\Model;

class Receveur extends Model
{
    protected $guarded = ['id'];
       public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function bus()
    {
        return $this->belongsToMany(Bus::class, 'affectations')->withTimestamps();
    }
        public function factures()
    {
        return $this->hasMany(Facture::class);
    }
}
