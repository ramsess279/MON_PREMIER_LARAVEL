<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClientModel extends Model
{
    use HasFactory, HasUuids;

    protected $table = "clients" ;

    protected $fillable = [
        "nom_complet",
        "telephone",
        "cni",
        "adresse"
    ];


}
