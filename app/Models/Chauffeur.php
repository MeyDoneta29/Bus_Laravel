<?php

namespace App\Models;

use App\Models\Bus;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class Chauffeur extends Model
{
     protected $guarded =['id'];
     
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function bus()
    {
        return $this->belongsToMany(Bus::class, 'affectations')->withTimestamps();
    }
}
