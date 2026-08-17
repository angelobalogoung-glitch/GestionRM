<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Echantillon extends Model
{
    protected $fillable = ['nom_reference', 'rm_numero', 'gamme', 'partie'];
}