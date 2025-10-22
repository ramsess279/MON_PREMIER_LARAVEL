<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompteModel extends Model
{
    use HasFactory, HasUuids;

    protected $table = "comptes";

    protected $fillable = [
        "client_id",
        "numero_compte",
        "type",
        "statut",
        "solde"
    ];

    /**
     * Relation avec le modèle Client
     */
    public function client()
    {
        return $this->belongsTo(ClientModel::class, 'client_id');
    }
}
