<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DossierVisa extends Model
{
    use HasFactory;

    protected $table = 'dossiers_visa';

    protected $guarded = [];

    protected $casts = [
        'date_voyage' => 'date',
        'rdv_ambassade' => 'date',
        'rdv_bureau_psi' => 'date',
        'validation_docs_at' => 'datetime',
        'soumission_at' => 'datetime',
        'decision_at' => 'datetime',
        'enfant' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function crmClient()
    {
        return $this->belongsTo(\App\Models\CRMClient::class, 'crm_client_id');
    }

    public static function generateUID()
    {
        return 'DERP' . date('YmdHis');
    }
}