<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Etudiant extends Model
{
    protected $table = 'etudiant'; // nom de la table (si différent du pluriel 'etudiants')

    protected $fillable = ['name', 'surname', 'email', 'statut'];
    protected $primaryKey = 'id';
    public $timestamps= false;
    
}
