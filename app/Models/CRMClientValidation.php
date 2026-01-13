<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CRMClientValidation extends Model
{
    protected $table = 'crm_client_validations';

    protected $fillable = [
        'client_id',
        'pays_destination',
        'pays_depart',
        'type_visa',
        'duree_sejour',
        'date_voyage',
        'type_hebergement',
        'statut_matrimonial',
        'enfant',
        'situation_professionnelle',
        'rdv_ambassade',
        'rdv_bureau_psi',
        'type_voyage',
        'user_id'
    ];

    protected $casts = [
        'enfant' => 'boolean',
        'date_voyage' => 'date',
        'rdv_ambassade' => 'datetime',
        'rdv_bureau_psi' => 'datetime',
    ];

    public function client()
    {
        return $this->belongsTo(CRMClient::class, 'client_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}