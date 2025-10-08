<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    protected $fillable = ['name', 'prenom', 'tel', 'type_demande', 'message', 'statut'];
}
