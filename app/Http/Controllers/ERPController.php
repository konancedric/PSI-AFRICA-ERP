<?php

namespace App\Http\Controllers;

use App\Models\CRMClient;
use App\Models\CRMClientValidation;
use App\Models\CRMActivity;
use App\Models\DossierVisa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ERPController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Afficher la page principale de l'ERP
     */
    public function index()
    {
        $user = Auth::user();
        
        Log::info('ERP index: Accès ERP', [
            'user' => $user->name,
            'user_id' => $user->id
        ]);

        return view('erp.index');
    }

    /**
     * Récupérer uniquement les clients validés depuis le CRM
     */
    public function getClients()
    {
        try {
            Log::info('🔍 Début getClients ERP - Clients validés uniquement');
            
            // Récupérer UNIQUEMENT les clients avec validation CRM complète
            $clients = CRMClient::join('crm_client_validations', 'crm_clients.id', '=', 'crm_client_validations.client_id')
                ->select(
                    'crm_clients.id',
                    'crm_clients.nom',
                    'crm_clients.prenoms',
                    'crm_clients.contact as telephone',
                    'crm_clients.email',
                    'crm_clients.statut as statut_crm',
                    'crm_client_validations.pays_destination',
                    'crm_client_validations.pays_depart',
                    'crm_client_validations.type_visa',
                    'crm_client_validations.duree_sejour',
                    'crm_client_validations.date_voyage',
                    'crm_client_validations.type_hebergement',
                    'crm_client_validations.statut_matrimonial',
                    'crm_client_validations.enfant',
                    'crm_client_validations.situation_professionnelle',
                    'crm_client_validations.rdv_ambassade',
                    'crm_client_validations.rdv_bureau_psi',
                    'crm_client_validations.type_voyage',
                    'crm_client_validations.created_at as date_validation'
                )
                ->whereNotNull('crm_client_validations.pays_destination')
                ->whereNotNull('crm_client_validations.type_visa')
                ->orderBy('crm_client_validations.created_at', 'desc')
                ->get()
                ->map(function($client) {
                    // ✅ CORRECTION : S'assurer que TOUS les champs sont retournés, même si NULL
                    return [
                        'id' => $client->id,
                        'nom' => $client->nom ?? 'Inconnu',
                        'prenom' => $client->prenoms ?? '',
                        'telephone' => $client->telephone ?? 'Non renseigné',
                        'email' => $client->email ?? 'Non renseigné',
                        'statut_crm' => $client->statut_crm ?? 'Converti',
                        'pays_destination' => $client->pays_destination,
                        'pays_depart' => $client->pays_depart ?? 'Côte d\'Ivoire',
                        'type_visa' => $client->type_visa,
                        'duree_sejour' => $client->duree_sejour ?? '14 jours',
                        'date_voyage' => $client->date_voyage,
                        'type_hebergement' => $client->type_hebergement ?? 'Hôtel',
                        // ✅ CORRECTION CRITIQUE : Toujours retourner le statut matrimonial
                        'statut_matrimonial' => $client->statut_matrimonial ?? 'Non renseigné',
                        'enfant' => $client->enfant ?? 0,
                        // ✅ CORRECTION : S'assurer que la situation professionnelle est toujours présente
                        'situation_professionnelle' => $client->situation_professionnelle ?? 'Non renseigné',
                        'rdv_ambassade' => $client->rdv_ambassade,
                        'rdv_bureau_psi' => $client->rdv_bureau_psi,
                        'type_voyage' => $client->type_voyage ?? 'Seul',
                        'date_validation' => $client->date_validation
                    ];
                });

            Log::info('✅ Clients validés récupérés', [
                'count' => $clients->count(),
                'sample' => $clients->first()
            ]);

            return response()->json([
                'success' => true,
                'clients' => $clients,
                'count' => $clients->count()
            ]);

        } catch (\Exception $e) {
            Log::error('❌ Erreur getClients ERP', [
                'error' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => basename($e->getFile())
            ]);
            
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Valider un client et créer automatiquement son dossier
     */
    public function validerClient(Request $request)
    {
        try {
            $user = Auth::user();
            
            Log::info('🔍 Début validation client ERP', [
                'client_id' => $request->client_id,
                'user' => $user->name
            ]);
            
            $validator = Validator::make($request->all(), [
                'client_id' => 'required|integer|exists:crm_clients,id'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'error' => 'Client invalide',
                    'errors' => $validator->errors()
                ], 422);
            }

            $crmClient = CRMClient::findOrFail($request->client_id);
            $validation = CRMClientValidation::where('client_id', $request->client_id)->first();
            
            if (!$validation) {
                return response()->json([
                    'success' => false,
                    'error' => 'Ce client n\'a pas encore été validé dans le CRM.'
                ], 400);
            }

            if (!$validation->pays_destination || !$validation->type_visa) {
                return response()->json([
                    'success' => false,
                    'error' => 'Informations de validation incomplètes.'
                ], 400);
            }

            $dossierExistant = DossierVisa::where('contact', $crmClient->contact)
                ->where('pays_destination', $validation->pays_destination)
                ->first();

            if ($dossierExistant) {
                return response()->json([
                    'success' => false,
                    'error' => 'Un dossier existe déjà. Référence: ' . $dossierExistant->uid
                ], 400);
            }

            $uid = DossierVisa::generateUID();

            // ✅ CORRECTION : S'assurer que TOUS les champs sont sauvegardés
            $dossier = DossierVisa::create([
                'uid' => $uid,
                'nom' => $crmClient->nom,
                'prenoms' => $crmClient->prenoms ?? '',
                'contact' => $crmClient->contact,
                'email' => $crmClient->email ?? '',
                'pays_destination' => $validation->pays_destination,
                'pays_depart' => $validation->pays_depart ?? 'Côte d\'Ivoire',
                'type_visa' => $validation->type_visa,
                'date_voyage' => $validation->date_voyage,
                'duree_sejour' => $validation->duree_sejour ?? '14 jours',
                'type_hebergement' => $validation->type_hebergement ?? 'Hôtel',
                // ✅ CORRECTION CRITIQUE : Sauvegarder le statut matrimonial
                'statut_matrimonial' => $validation->statut_matrimonial ?? 'Non renseigné',
                'enfant' => $validation->enfant ?? 0,
                'situation_professionnelle' => $validation->situation_professionnelle ?? 'Non renseigné',
                'rdv_ambassade' => $validation->rdv_ambassade,
                'rdv_bureau_psi' => $validation->rdv_bureau_psi,
                'type_voyage' => $validation->type_voyage ?? 'Seul',
                'statut' => 'Nouveau',
                'agent' => $user->name,
                'user_id' => $user->id,
                'crm_client_id' => $crmClient->id
            ]);

            Log::info('✅ Dossier ERP créé', [
                'id' => $dossier->id,
                'uid' => $uid,
                'statut_matrimonial' => $dossier->statut_matrimonial
            ]);

            CRMActivity::create([
                'action' => 'Validation Client ERP',
                'details' => "Dossier {$uid} créé pour {$crmClient->nom} {$crmClient->prenoms}",
                'user_name' => $user->name,
                'user_id' => $user->id,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Dossier créé automatiquement avec succès',
                'validation' => [
                    'pays_destination' => $validation->pays_destination,
                    'type_visa' => $validation->type_visa,
                    'statut_matrimonial' => $validation->statut_matrimonial,
                    'situation_professionnelle' => $validation->situation_professionnelle
                ],
                'dossier' => [
                    'id' => $dossier->id,
                    'uid' => $uid
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('❌ ERREUR validerClient ERP', [
                'message' => $e->getMessage(),
                'line' => $e->getLine()
            ]);
            
            return response()->json([
                'success' => false,
                'error' => 'Erreur serveur: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Récupérer les dossiers
     */
    public function getDossiers()
    {
        try {
            $dossiers = DossierVisa::with(['user', 'crmClient'])
                ->select([
                    'id', 'uid', 'nom', 'prenoms', 'contact', 'email',
                    'pays_destination', 'pays_depart', 'type_visa',
                    'date_voyage', 'duree_sejour', 'type_hebergement',
                    'statut_matrimonial', 'enfant', 'situation_professionnelle',
                    'rdv_ambassade', 'rdv_bureau_psi', 'type_voyage',
                    'statut', 'agent', 'user_id', 'crm_client_id',
                    'created_at', 'updated_at'
                ])
                ->orderBy('created_at', 'desc')
                ->get();

            Log::info('✅ Dossiers récupérés', [
                'count' => $dossiers->count(),
                'sample_statut' => $dossiers->first()?->statut_matrimonial
            ]);

            return response()->json([
                'success' => true,
                'dossiers' => $dossiers
            ]);

        } catch (\Exception $e) {
            Log::error('Erreur getDossiers ERP: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Récupérer les détails d'un dossier spécifique
     */
    public function getDossier($uid)
    {
        try {
            Log::info('🔍 Récupération dossier', ['uid' => $uid]);
            
            $dossier = DossierVisa::with(['user', 'crmClient'])
                ->where('uid', $uid)
                ->first();
            
            if (!$dossier) {
                return response()->json([
                    'success' => false,
                    'error' => 'Dossier introuvable'
                ], 404);
            }
            
            // ✅ LOG pour debug
            Log::info('✅ Dossier trouvé', [
                'uid' => $dossier->uid,
                'statut_matrimonial' => $dossier->statut_matrimonial,
                'situation_professionnelle' => $dossier->situation_professionnelle
            ]);
            
            return response()->json([
                'success' => true,
                'dossier' => $dossier
            ]);
            
        } catch (\Exception $e) {
            Log::error('❌ Erreur getDossier: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Récupérer les statistiques
     */
    public function getStatistiques()
    {
        try {
            $totalClients = CRMClientValidation::count();
            $totalDossiers = DossierVisa::count();
            $dossiersApprouves = DossierVisa::where('statut', 'Approuvé')->count();
            $dossiersEnCours = DossierVisa::whereIn('statut', ['Nouveau', 'En cours'])->count();

            return response()->json([
                'success' => true,
                'stats' => [
                    'total_clients' => $totalClients,
                    'total_dossiers' => $totalDossiers,
                    'dossiers_approuves' => $dossiersApprouves,
                    'dossiers_en_cours' => $dossiersEnCours
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Erreur getStatistiques ERP: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }
    public function updateStatut(Request $request)
    {
        try {
            $user = Auth::user();
            
            Log::info('🔄 Mise à jour statut dossier', [
                'uid' => $request->uid,
                'nouveau_statut' => $request->statut,
                'user' => $user->name
            ]);
            
            $validator = Validator::make($request->all(), [
                'uid' => 'required|string|exists:dossiers_visa,uid',
                'statut' => 'required|string'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'error' => 'Données invalides',
                    'errors' => $validator->errors()
                ], 422);
            }

            $dossier = DossierVisa::where('uid', $request->uid)->firstOrFail();
            
            $ancienStatut = $dossier->statut;
            $dossier->statut = $request->statut;
            
            // Mettre à jour les dates selon le statut
            switch($request->statut) {
                case 'Documents validés':
                    $dossier->validation_docs_at = now();
                    break;
                case 'Dossier soumis':
                    $dossier->soumission_at = now();
                    break;
                case 'Décision reçue':
                case 'Approuvé':
                case 'Refusé':
                    $dossier->decision_at = now();
                    break;
            }
            
            $dossier->save();

            Log::info('✅ Statut mis à jour', [
                'uid' => $dossier->uid,
                'ancien_statut' => $ancienStatut,
                'nouveau_statut' => $dossier->statut
            ]);

            // Créer une activité
            CRMActivity::create([
                'action' => 'Changement Statut Dossier',
                'details' => "Dossier {$dossier->uid} : {$ancienStatut} → {$dossier->statut}",
                'user_name' => $user->name,
                'user_id' => $user->id,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Statut mis à jour avec succès',
                'dossier' => [
                    'uid' => $dossier->uid,
                    'ancien_statut' => $ancienStatut,
                    'nouveau_statut' => $dossier->statut,
                    'validation_docs_at' => $dossier->validation_docs_at,
                    'soumission_at' => $dossier->soumission_at,
                    'decision_at' => $dossier->decision_at
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('❌ ERREUR updateStatut', [
                'message' => $e->getMessage(),
                'line' => $e->getLine()
            ]);
            
            return response()->json([
                'success' => false,
                'error' => 'Erreur serveur: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Planifier/Modifier un RDV
     */
    public function updateRDV(Request $request)
    {
        try {
            $user = Auth::user();
            
            Log::info('📅 Mise à jour RDV', [
                'uid' => $request->uid,
                'type_rdv' => $request->type_rdv,
                'date_rdv' => $request->date_rdv
            ]);
            
            $validator = Validator::make($request->all(), [
                'uid' => 'required|string|exists:dossiers_visa,uid',
                'type_rdv' => 'required|string|in:ambassade,psi',
                'date_rdv' => 'required|date'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'error' => 'Données invalides',
                    'errors' => $validator->errors()
                ], 422);
            }

            $dossier = DossierVisa::where('uid', $request->uid)->firstOrFail();
            
            $ancienneDate = null;
            
            if ($request->type_rdv === 'ambassade') {
                $ancienneDate = $dossier->rdv_ambassade;
                $dossier->rdv_ambassade = $request->date_rdv;
                
                // Mettre à jour le statut si nécessaire
                if ($dossier->statut === 'Nouveau' || $dossier->statut === 'Documents validés') {
                    $dossier->statut = 'RDV Ambassade planifié';
                }
            } else {
                $ancienneDate = $dossier->rdv_bureau_psi;
                $dossier->rdv_bureau_psi = $request->date_rdv;
                
                // Mettre à jour le statut si nécessaire
                if ($dossier->statut === 'Nouveau' || $dossier->statut === 'Documents validés') {
                    $dossier->statut = 'RDV PSI planifié';
                }
            }
            
            $dossier->save();

            Log::info('✅ RDV mis à jour', [
                'uid' => $dossier->uid,
                'type_rdv' => $request->type_rdv,
                'date_rdv' => $request->date_rdv
            ]);

            // Créer une activité
            $typeRdvLabel = $request->type_rdv === 'ambassade' ? 'Ambassade' : 'PSI Africa';
            $action = $ancienneDate ? 'Modification' : 'Planification';
            
            CRMActivity::create([
                'action' => "{$action} RDV {$typeRdvLabel}",
                'details' => "Dossier {$dossier->uid} : RDV {$typeRdvLabel} prévu le " . date('d/m/Y', strtotime($request->date_rdv)),
                'user_name' => $user->name,
                'user_id' => $user->id,
            ]);

            return response()->json([
                'success' => true,
                'message' => "RDV {$typeRdvLabel} " . ($ancienneDate ? 'modifié' : 'planifié') . " avec succès",
                'dossier' => [
                    'uid' => $dossier->uid,
                    'rdv_ambassade' => $dossier->rdv_ambassade,
                    'rdv_bureau_psi' => $dossier->rdv_bureau_psi,
                    'statut' => $dossier->statut
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('❌ ERREUR updateRDV', [
                'message' => $e->getMessage(),
                'line' => $e->getLine()
            ]);
            
            return response()->json([
                'success' => false,
                'error' => 'Erreur serveur: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Confirmer un RDV
     */
    public function confirmerRDV(Request $request)
    {
        try {
            $user = Auth::user();
            
            Log::info('✅ Confirmation RDV', [
                'uid' => $request->uid,
                'type_rdv' => $request->type_rdv
            ]);
            
            $validator = Validator::make($request->all(), [
                'uid' => 'required|string|exists:dossiers_visa,uid',
                'type_rdv' => 'required|string|in:ambassade,psi'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'error' => 'Données invalides',
                    'errors' => $validator->errors()
                ], 422);
            }

            $dossier = DossierVisa::where('uid', $request->uid)->firstOrFail();
            
            $typeRdvLabel = $request->type_rdv === 'ambassade' ? 'Ambassade' : 'PSI Africa';
            
            // Mettre à jour le statut selon le type de RDV confirmé
            if ($request->type_rdv === 'psi') {
                $dossier->statut = 'RDV PSI confirmé';
            } else {
                $dossier->statut = 'RDV Ambassade confirmé';
            }
            
            $dossier->save();

            Log::info('✅ RDV confirmé', [
                'uid' => $dossier->uid,
                'type_rdv' => $request->type_rdv,
                'statut' => $dossier->statut
            ]);

            // Créer une activité
            CRMActivity::create([
                'action' => "Confirmation RDV {$typeRdvLabel}",
                'details' => "Dossier {$dossier->uid} : RDV {$typeRdvLabel} confirmé",
                'user_name' => $user->name,
                'user_id' => $user->id,
            ]);

            return response()->json([
                'success' => true,
                'message' => "RDV {$typeRdvLabel} confirmé avec succès",
                'dossier' => [
                    'uid' => $dossier->uid,
                    'statut' => $dossier->statut
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('❌ ERREUR confirmerRDV', [
                'message' => $e->getMessage(),
                'line' => $e->getLine()
            ]);
            
            return response()->json([
                'success' => false,
                'error' => 'Erreur serveur: ' . $e->getMessage()
            ], 500);
        }
    }
}