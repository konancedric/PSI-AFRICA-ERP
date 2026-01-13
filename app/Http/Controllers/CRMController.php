<?php

namespace App\Http\Controllers;

use App\Models\CRMClient;
use App\Models\CRMInvoice;
use App\Models\CRMPayment;
use App\Models\CRMActivity;
use App\Models\User;
use App\Models\CRMClientValidation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class CRMController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

public function index(Request $request)
{
    $user = Auth::user();
    
    Log::info('CRM index: Tentative d\'accès', [
        'user' => $user->name,
        'user_id' => $user->id,
        'role' => $user->getRoleNames()->first()
    ]);
    
    // Super Admin et Admin ont TOUJOURS accès
    if ($user->hasRole('Super Admin') || $user->hasRole('Admin')) {
        Log::info('CRM index: Accès accordé - Super Admin/Admin');
        return view('crm.index');
    }
    
    // Pour les autres utilisateurs, vérifier les permissions CRM
    $permissions = $user->getCrmPermissions();
    
    Log::info('CRM index: Permissions utilisateur', [
        'permissions' => $permissions,
        'nb_permissions' => count($permissions)
    ]);
    
    // Si pas de permissions définies, donner accès selon le rôle par défaut
    if (empty($permissions)) {
        if ($user->hasAnyRole(['Manager', 'Commercial', 'Agent Comptoir'])) {
            Log::info('CRM index: Accès accordé - Permissions par défaut selon rôle');
            return view('crm.index');
        }
    } else {
        // ✅ CORRECTION : Vérifier si l'utilisateur a AU MOINS UNE permission CRM valide
        $validPermissions = ['dashboard', 'clients', 'invoicing', 'recovery', 'performance', 'analytics', 'admin'];
        
        // Vérifier s'il y a une intersection entre les permissions de l'utilisateur et les permissions valides
        $hasAnyPermission = count(array_intersect($permissions, $validPermissions)) > 0;
        
        if ($hasAnyPermission) {
            Log::info('CRM index: Accès accordé - Utilisateur a au moins une permission CRM', [
                'permissions_actives' => array_intersect($permissions, $validPermissions)
            ]);
            return view('crm.index');
        }
    }
    
    // Accès refusé UNIQUEMENT si l'utilisateur n'a AUCUNE permission CRM
    Log::warning('CRM index: Accès refusé - Aucune permission CRM', [
        'user' => $user->name,
        'permissions' => $permissions
    ]);
    
    return view('errors.403', [
        'message' => 'Vous n\'avez aucune permission pour accéder au système CRM. Contactez votre administrateur.'
    ]);
}

    public function getStats()
{
    try {
        $user = Auth::user();
        
        // Statistiques clients
        $totalClients = CRMClient::count();
        $clientsConvertis = CRMClient::where('statut', 'Converti')->count();
        
        // Statistiques factures
        $totalInvoices = CRMInvoice::count();
        $paidInvoices = CRMInvoice::where('status', 'paid')->count();
        $overdueInvoices = CRMInvoice::where('status', '!=', 'paid')
            ->where('due_date', '<', now())
            ->count();
        
        // Revenus
        $totalInvoiced = CRMInvoice::sum('amount');
        $totalPaid = CRMInvoice::sum('paid_amount');
        
        // Activités récentes
        $activities = CRMActivity::orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
        
        return response()->json([
            'success' => true,
            'stats' => [
                'clients' => [
                    'total' => $totalClients,
                    'convertis' => $clientsConvertis,
                    'taux_conversion' => $totalClients > 0 ? 
                        round(($clientsConvertis / $totalClients) * 100, 1) : 0
                ],
                'invoices' => [
                    'total' => $totalInvoices,
                    'paid' => $paidInvoices,
                    'overdue' => $overdueInvoices
                ],
                'revenue' => [
                    'total_invoiced' => $totalInvoiced,
                    'total_paid' => $totalPaid
                ],
                'activities' => $activities
            ]
        ]);
        
    } catch (\Exception $e) {
        Log::error('Erreur getStats: ' . $e->getMessage());
        return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
    }
}

    public function getClients(Request $request)
    {
        try {
            $user = Auth::user();
            $query = CRMClient::query();
            
            if (!$user->hasAnyRole(['Super Admin', 'Admin', 'Agent Comptoir', 'Commercial'])) {
                $query->where('user_id', $user->id);
            }

            if ($request->has('search') && $request->search) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('nom', 'like', "%{$search}%")
                      ->orWhere('prenoms', 'like', "%{$search}%")
                      ->orWhere('contact', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('uid', 'like', "%{$search}%");
                });
            }

            if ($request->has('statut') && $request->statut) {
                $query->where('statut', $request->statut);
            }

            if ($request->has('prestation') && $request->prestation) {
                $query->where('prestation', $request->prestation);
            }

            $clients = $query->orderBy('created_at', 'desc')->paginate(50);

            return response()->json(['success' => true, 'clients' => $clients]);

        } catch (\Exception $e) {
            Log::error('Erreur getClients: ' . $e->getMessage());
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    public function storeClient(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'nom' => 'required|string|max:255',
                'contact' => 'required|string|max:255',
                'prestation' => 'required|string|max:255',
                'statut' => 'required|in:Lead,Prospect,Opportunité,Négociation,Converti,Perdu',
            ]);

            if ($validator->fails()) {
                return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
            }

            $user = Auth::user();

            $client = CRMClient::create([
                'nom' => $request->nom,
                'prenoms' => $request->prenoms,
                'contact' => $request->contact,
                'email' => $request->email,
                'media' => $request->media ?? 'Facebook',
                'prestation' => $request->prestation,
                'budget' => $request->budget ?? 0,
                'statut' => $request->statut,
                'agent' => $user->name,
                'commentaire' => $request->commentaire,
                'user_id' => $user->id,
            ]);

            CRMActivity::create([
                'action' => 'Nouveau Client',
                'details' => "Client {$client->nom} {$client->prenoms} ajouté",
                'user_name' => $user->name,
                'user_id' => $user->id,
            ]);

            return response()->json(['success' => true, 'message' => 'Client créé avec succès', 'client' => $client]);

        } catch (\Exception $e) {
            Log::error('Erreur storeClient: ' . $e->getMessage());
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    public function deleteClient($id)
    {
        try {
            $user = Auth::user();

            if (!$user->hasAnyRole(['Super Admin', 'Admin'])) {
                return response()->json(['success' => false, 'error' => 'Accès refusé'], 403);
            }

            $client = CRMClient::findOrFail($id);
            $clientName = $client->nom;
            $client->delete();

            CRMActivity::create([
                'action' => 'Suppression Client',
                'details' => "Client {$clientName} supprimé",
                'user_name' => $user->name,
                'user_id' => $user->id,
            ]);

            return response()->json(['success' => true, 'message' => 'Client supprimé']);

        } catch (\Exception $e) {
            Log::error('Erreur deleteClient: ' . $e->getMessage());
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    public function getInvoices()
    {
        try {
            $user = Auth::user();
            $query = CRMInvoice::with('client');
            
            if (!$user->hasAnyRole(['Super Admin', 'Admin', 'Agent Comptoir', 'Commercial'])) {
                $query->where('user_id', $user->id);
            }
            
            $invoices = $query->orderBy('created_at', 'desc')->paginate(50);

            return response()->json(['success' => true, 'invoices' => $invoices]);

        } catch (\Exception $e) {
            Log::error('Erreur getInvoices: ' . $e->getMessage());
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    public function storeInvoice(Request $request)
{
    try {
        // ✅ VALIDATION AVEC MESSAGES CLAIRS
        $validator = Validator::make($request->all(), [
            'client_id' => 'required|exists:crm_clients,id',
            'service' => 'required|string|max:2000',  // ✅ Augmenté pour texte long
            'amount' => 'required|numeric|min:1',  // ✅ Min 1 FCFA
            'due_date' => 'required|date|after_or_equal:today',  // ✅ Date future
        ], [
            'client_id.required' => 'Veuillez sélectionner un client',
            'client_id.exists' => 'Client introuvable',
            'service.required' => 'Veuillez décrire le service',
            'amount.required' => 'Veuillez indiquer le montant',
            'amount.min' => 'Le montant doit être supérieur à 0',
            'due_date.required' => 'Veuillez indiquer la date d\'échéance',
            'due_date.after_or_equal' => 'La date d\'échéance ne peut pas être dans le passé',
        ]);

        if ($validator->fails()) {
            Log::error('❌ Validation échouée', ['errors' => $validator->errors()]);
            return response()->json([
                'success' => false, 
                'error' => 'Erreur de validation',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = Auth::user();
        $client = CRMClient::findOrFail($request->client_id);

        Log::info('✅ Tentative création facture', [
            'client_id' => $client->id,
            'client_name' => $client->nom,
            'amount' => $request->amount,
            'user' => $user->name
        ]);

        // ✅ CRÉER LA FACTURE
        $invoice = new CRMInvoice();
        $invoice->client_id = $client->id;
        $invoice->client_name = trim($client->nom . ' ' . ($client->prenoms ?? ''));
        $invoice->service = $request->service;
        $invoice->amount = $request->amount;
        $invoice->paid_amount = 0;
        $invoice->status = 'pending';
        $invoice->issue_date = now();
        $invoice->due_date = $request->due_date;
        $invoice->agent = $user->name;
        $invoice->notes = $request->notes;
        $invoice->reminders_count = 0;
        $invoice->user_id = $user->id;
        
        // ✅ SAUVEGARDER AVEC GESTION D'ERREUR
        $saved = $invoice->save();

        if (!$saved) {
            throw new \Exception('Échec de la sauvegarde de la facture');
        }

        Log::info('✅ Facture sauvegardée', [
            'invoice_id' => $invoice->id,
            'number' => $invoice->number
        ]);

        // ✅ ENREGISTRER L'ACTIVITÉ
        CRMActivity::create([
            'action' => 'Nouvelle Facture',
            'details' => "Facture {$invoice->number} créée pour {$client->nom} - Montant: " . number_format($invoice->amount, 0, ',', ' ') . " FCFA",
            'user_name' => $user->name,
            'user_id' => $user->id,
        ]);

        // ✅ RECHARGER AVEC RELATIONS
        $invoice->load('client');

        return response()->json([
            'success' => true,
            'message' => 'Facture créée avec succès',
            'invoice' => $invoice
        ], 201);

    } catch (\Exception $e) {
        Log::error('❌ ERREUR CRÉATION FACTURE', [
            'message' => $e->getMessage(),
            'line' => $e->getLine(),
            'file' => basename($e->getFile()),
        ]);
        
        return response()->json([
            'success' => false, 
            'error' => 'Erreur serveur : ' . $e->getMessage()
        ], 500);
    }
}

    public function viewInvoice($id)
    {
        try {
            $user = Auth::user();
            $invoice = CRMInvoice::with('client', 'payments')->findOrFail($id);
            
            if (!$user->hasAnyRole(['Super Admin', 'Admin', 'Agent Comptoir', 'Commercial']) && $invoice->user_id != $user->id) {
                return response()->json(['success' => false, 'error' => 'Accès non autorisé'], 403);
            }

            return response()->json(['success' => true, 'invoice' => $invoice]);

        } catch (\Exception $e) {
            Log::error('Erreur viewInvoice: ' . $e->getMessage());
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    public function updateInvoice(Request $request, $id)
    {
        try {
            $user = Auth::user();
            $invoice = CRMInvoice::findOrFail($id);

            if (!$user->hasAnyRole(['Super Admin', 'Admin', 'Agent Comptoir', 'Commercial'])) {
                return response()->json(['success' => false, 'error' => 'Accès non autorisé'], 403);
            }

            $validator = Validator::make($request->all(), [
                'service' => 'required|string|max:255',
                'amount' => 'required|numeric|min:0',
                'due_date' => 'required|date',
            ]);

            if ($validator->fails()) {
                return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
            }

            $invoice->update($request->only(['service', 'amount', 'due_date', 'notes']));

            CRMActivity::create([
                'action' => 'Modification Facture',
                'details' => "Facture {$invoice->number} modifiée",
                'user_name' => $user->name,
                'user_id' => $user->id,
            ]);

            return response()->json(['success' => true, 'message' => 'Facture mise à jour', 'invoice' => $invoice]);

        } catch (\Exception $e) {
            Log::error('Erreur updateInvoice: ' . $e->getMessage());
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
    

    public function printInvoice($id)
    {
        try {
            $user = Auth::user();
            $invoice = CRMInvoice::with('client')->findOrFail($id);
            
            if (!$user->hasAnyRole(['Super Admin', 'Admin', 'Agent Comptoir', 'Commercial']) && $invoice->user_id != $user->id) {
                return response()->json(['success' => false, 'error' => 'Accès non autorisé'], 403);
            }

            CRMActivity::create([
                'action' => 'Impression Facture',
                'details' => "Facture {$invoice->number} imprimée",
                'user_name' => $user->name,
                'user_id' => $user->id,
            ]);

            return response()->json(['success' => true, 'invoice' => $invoice]);

        } catch (\Exception $e) {
            Log::error('Erreur printInvoice: ' . $e->getMessage());
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    public function recordPayment(Request $request, $id)
{
    try {
        $user = Auth::user();
        $invoice = CRMInvoice::with('client')->findOrFail($id);
        
        if (!$user->hasAnyRole(['Super Admin', 'Admin', 'Agent Comptoir', 'Commercial', 'Manager'])) {
            return response()->json(['success' => false, 'error' => 'Accès non autorisé'], 403);
        }

        $validator = Validator::make($request->all(), [
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'required|string|in:Espèces,Virement bancaire,Mobile Money,Carte bancaire,Chèque,Autres'
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $amount = $request->input('amount');
        $remaining = $invoice->amount - $invoice->paid_amount;
        
        if ($amount <= 0 || $amount > $remaining) {
            return response()->json([
                'success' => false, 
                'error' => 'Montant invalide. Le montant doit être entre 0 et ' . number_format($remaining, 0, ',', ' ') . ' FCFA'
            ], 400);
        }

        // Enregistrer le paiement avec méthode
        CRMPayment::create([
            'invoice_id' => $invoice->id,
            'amount' => $amount,
            'payment_date' => now(),
            'payment_method' => $request->input('payment_method', 'Espèces'),
            'user_id' => $user->id,
            'notes' => $request->input('notes', null)
        ]);

        // Mettre à jour la facture
        $invoice->paid_amount += $amount;
        
        if ($invoice->paid_amount >= $invoice->amount) {
            $invoice->status = 'paid';
            
            // Mettre à jour le statut du client
            $client = $invoice->client;
            if ($client && $client->statut !== 'Converti') {
                $client->statut = 'Converti';
                $client->save();
                
                CRMActivity::create([
                    'action' => 'Client Converti',
                    'details' => "Le client {$client->nom} a été converti suite au paiement de la facture {$invoice->number}",
                    'user_name' => $user->name,
                    'user_id' => $user->id,
                ]);
            }
        } else {
            $invoice->status = 'partial';
        }
        
        $invoice->save();

        CRMActivity::create([
            'action' => 'Paiement Reçu',
            'details' => "Paiement de " . number_format($amount, 0, ',', ' ') . " FCFA via {$request->input('payment_method')} par {$user->name} pour la facture {$invoice->number}",
            'user_name' => $user->name,
            'user_id' => $user->id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Paiement enregistré avec succès',
            'invoice' => [
                'id' => $invoice->id,
                'paid_amount' => $invoice->paid_amount,
                'remaining' => $invoice->amount - $invoice->paid_amount,
                'status' => $invoice->status
            ]
        ]);

    } catch (\Exception $e) {
        Log::error('Erreur recordPayment: ' . $e->getMessage());
        return response()->json([
            'success' => false, 
            'error' => 'Erreur lors de l\'enregistrement du paiement: ' . $e->getMessage()
        ], 500);
    }
}


    public function deleteInvoice($id)
    {
        try {
            $user = Auth::user();

            if (!$user->hasAnyRole(['Super Admin', 'Admin'])) {
                return response()->json(['success' => false, 'error' => 'Accès refusé'], 403);
            }

            $invoice = CRMInvoice::findOrFail($id);
            $invoiceNumber = $invoice->number;
            $invoice->delete();

            CRMActivity::create([
                'action' => 'Suppression Facture',
                'details' => "Facture {$invoiceNumber} supprimée",
                'user_name' => $user->name,
                'user_id' => $user->id,
            ]);

            return response()->json(['success' => true, 'message' => 'Facture supprimée']);

        } catch (\Exception $e) {
            Log::error('Erreur deleteInvoice: ' . $e->getMessage());
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    public function getRecoveryData()
{
    try {
        $user = Auth::user();
        
        if (!$user->hasAnyRole(['Super Admin', 'Admin', 'Agent Comptoir', 'Commercial'])) {
            return response()->json(['success' => false, 'error' => 'Accès non autorisé'], 403);
        }

        // Factures en retard
        $overdueInvoices = CRMInvoice::with('client')
            ->where('status', '!=', 'paid')
            ->where('due_date', '<', now())
            ->orderBy('due_date', 'asc')
            ->get();

        $totalOverdue = $overdueInvoices->sum(function($inv) {
            return $inv->amount - $inv->paid_amount;
        });

        // Montant récupéré ce mois (paiements reçus ce mois)
        $startOfMonth = now()->startOfMonth();
        $endOfMonth = now()->endOfMonth();
        
        $recoveredThisMonth = CRMPayment::whereBetween('payment_date', [$startOfMonth, $endOfMonth])
            ->sum('amount');

        // Factures avec informations client pour le tableau
        $invoicesWithClientInfo = $overdueInvoices->map(function($invoice) {
            return [
                'id' => $invoice->id,
                'number' => $invoice->number,
                'amount' => $invoice->amount,
                'paid_amount' => $invoice->paid_amount,
                'due_date' => $invoice->due_date,
                'status' => $invoice->status,
                'service' => $invoice->service,
                'client_name' => $invoice->client->nom . ' ' . ($invoice->client->prenoms ?? ''),
                'client_email' => $invoice->client->email,
                'client_contact' => $invoice->client->contact,
                'reminders_count' => $invoice->reminders_count ?? 0,
                'last_reminder_at' => $invoice->last_reminder_at,
            ];
        });

        return response()->json([
            'success' => true,
            'total_overdue' => $totalOverdue,
            'count' => $overdueInvoices->count(),
            'total_recovered' => $recoveredThisMonth,
            'overdue_invoices' => $invoicesWithClientInfo
        ]);

    } catch (\Exception $e) {
        Log::error('Erreur getRecoveryData: ' . $e->getMessage());
        return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
    }
}

    public function getPerformanceData()
    {
        try {
            $user = Auth::user();
            
            if (!$user->hasAnyRole(['Super Admin', 'Admin', 'Manager', 'Commercial'])) {
                return response()->json(['success' => false, 'error' => 'Accès refusé'], 403);
            }

            $agentPerformance = User::leftJoin('crm_clients', 'users.id', '=', 'crm_clients.user_id')
                ->leftJoin('crm_invoices', 'users.id', '=', 'crm_invoices.user_id')
                ->select(
                    'users.name',
                    DB::raw('COUNT(DISTINCT crm_clients.id) as total_clients'),
                    DB::raw('COUNT(DISTINCT crm_invoices.id) as total_invoices'),
                    DB::raw('COALESCE(SUM(crm_invoices.paid_amount), 0) as revenue')
                )
                ->where('users.id', '!=', 1)
                ->groupBy('users.id', 'users.name')
                ->get();

            return response()->json(['success' => true, 'agent_performance' => $agentPerformance]);

        } catch (\Exception $e) {
            Log::error('Erreur getPerformanceData: ' . $e->getMessage());
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    public function getAnalyticsData()
{
    try {
        $user = Auth::user();
        
        if (!$user->hasAnyRole(['Super Admin', 'Admin'])) {
            return response()->json(['success' => false, 'error' => 'Accès refusé'], 403);
        }

        // Statistiques clients
        $totalCustomers = CRMClient::count();
        $activeCustomers = CRMClient::whereIn('statut', ['Opportunité', 'Négociation', 'Converti'])
            ->count();
        
        // Clients perdus pour le taux d'attrition
        $lostCustomers = CRMClient::where('statut', 'Perdu')->count();
        $churnRate = $totalCustomers > 0 ? round(($lostCustomers / $totalCustomers) * 100, 1) : 0;
        
        // Valeur vie client (Customer Lifetime Value)
        $totalRevenue = CRMInvoice::sum('paid_amount');
        $customerLifetimeValue = $totalCustomers > 0 ? round($totalRevenue / $totalCustomers, 0) : 0;

        // Évolution mensuelle (Nouveaux clients et Conversions)
        $monthlyTrends = collect();
        for ($month = 1; $month <= 12; $month++) {
            $newClients = CRMClient::whereMonth('created_at', $month)
                ->whereYear('created_at', date('Y'))
                ->count();
            
            $conversions = CRMClient::whereMonth('created_at', $month)
                ->whereYear('created_at', date('Y'))
                ->where('statut', 'Converti')
                ->count();
            
            $monthlyTrends->push([
                'month' => $month,
                'nouveaux_clients' => $newClients,
                'conversions' => $conversions
            ]);
        }

        // Segmentation par prestation
        $segmentation = CRMClient::select('prestation', DB::raw('COUNT(*) as count'))
            ->groupBy('prestation')
            ->get()
            ->map(function($item) {
                return [
                    'prestation' => $item->prestation,
                    'count' => $item->count
                ];
            });

        return response()->json([
            'success' => true,
            'total_customers' => $totalCustomers,
            'active_customers' => $activeCustomers,
            'customer_lifetime_value' => $customerLifetimeValue,
            'churn_rate' => $churnRate,
            'monthly_trends' => $monthlyTrends,
            'segmentation' => $segmentation
        ]);

    } catch (\Exception $e) {
        Log::error('Erreur getAnalyticsData: ' . $e->getMessage());
        return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
    }
}

    public function getAdminData()
{
    try {
        $user = Auth::user();
        
        if (!$user->hasAnyRole(['Super Admin', 'Admin'])) {
            return response()->json(['success' => false, 'error' => 'Accès refusé'], 403);
        }

        $users = User::with('roles')
            ->withCount(['crmClients', 'crmInvoices'])
            ->whereHas('roles', function($query) {
                $query->whereIn('name', [
                    'Super Admin', 
                    'Admin', 
                    'Manager', 
                    'Commercial', 
                    'Agent Comptoir'
                ]);
            })
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function($u) {
                return [
                    'id' => $u->id,
                    'name' => $u->name,
                    'email' => $u->email,
                    'etat' => $u->etat,
                    'roles' => $u->getRoleNames()->toArray(),
                    'permissions' => $u->permissions ?? $this->getDefaultPermissionsByRole($u->getRoleNames()->first()),
                    'crm_clients_count' => $u->crm_clients_count,
                    'crm_invoices_count' => $u->crm_invoices_count,
                ];
            });

        $systemStats = [
            'total_users' => User::whereHas('roles', function($query) {
                $query->whereIn('name', [
                    'Super Admin', 
                    'Admin', 
                    'Manager', 
                    'Commercial', 
                    'Agent Comptoir'
                ]);
            })->count(),
            'total_clients' => CRMClient::count(),
            'total_invoices' => CRMInvoice::count(),
            'total_revenue' => CRMInvoice::sum('paid_amount'),
        ];

        return response()->json([
            'success' => true, 
            'users' => $users, 
            'system_stats' => $systemStats
        ]);

    } catch (\Exception $e) {
        Log::error('Erreur getAdminData: ' . $e->getMessage());
        return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
    }
}
public function performance(Request $request)
{
    try {
        $user = Auth::user();
        
        if (!$user->hasAnyRole(['Super Admin', 'Admin', 'Manager', 'Commercial'])) {
            return response()->json(['success' => false, 'error' => 'Accès refusé'], 403);
        }
        
        // === CALCUL DIRECT DES STATISTIQUES ===
        
        // 1. CA Total (utiliser la somme des montants payés des factures)
        $totalRevenue = DB::table('crm_invoices')->sum('paid_amount');
        
        // 2. Clients et conversion
        $totalClients = DB::table('crm_clients')->count();
        $convertedClients = DB::table('crm_clients')->where('statut', 'Converti')->count();
        $conversionRate = $totalClients > 0 ? round(($convertedClients / $totalClients) * 100, 1) : 0;
        
        // 3. Taille moyenne affaire
        $totalInvoices = DB::table('crm_invoices')->count();
        $avgDealSize = $totalInvoices > 0 ? round($totalRevenue / $totalInvoices, 0) : 0;
        
        // 4. Cycle de vente
        $avgSalesCycle = 15;
        
        // === PERFORMANCE PAR AGENT (UNIQUEMENT CEUX AVEC DONNÉES) ===
        $agentPerformance = DB::table('users')
            ->leftJoin('crm_clients', 'users.id', '=', 'crm_clients.user_id')
            ->leftJoin('crm_invoices', 'users.id', '=', 'crm_invoices.user_id')
            ->select(
                'users.name',
                DB::raw('COUNT(DISTINCT crm_clients.id) as total_clients'),
                DB::raw('COUNT(DISTINCT CASE WHEN crm_clients.statut = "Converti" THEN crm_clients.id END) as converted_clients'),
                DB::raw('COUNT(DISTINCT crm_invoices.id) as total_invoices'),
                DB::raw('COALESCE(SUM(crm_invoices.paid_amount), 0) as revenue')
            )
            ->where('users.etat', 1)
            ->groupBy('users.id', 'users.name')
            ->having('total_clients', '>', 0) // FILTRER : uniquement les agents avec des clients
            ->orderByDesc('revenue')
            ->get()
            ->map(function($agent) {
                $convRate = $agent->total_clients > 0 
                    ? round(($agent->converted_clients / $agent->total_clients) * 100, 1) 
                    : 0;
                
                return [
                    'name' => $agent->name,
                    'total_clients' => (int)$agent->total_clients,
                    'converted_clients' => (int)$agent->converted_clients,
                    'total_invoices' => (int)$agent->total_invoices,
                    'revenue' => (float)$agent->revenue,
                    'conversion_rate' => (float)$convRate
                ];
            });
        
        // === ÉVOLUTION MENSUELLE ===
        $monthlyRevenue = [];
        for ($month = 1; $month <= 12; $month++) {
            $revenue = DB::table('crm_invoices')
                ->whereMonth('created_at', $month)
                ->whereYear('created_at', date('Y'))
                ->sum('paid_amount');
            
            $monthlyRevenue[] = [
                'month' => $month,
                'revenue' => (float)$revenue
            ];
        }
        
        return response()->json([
            'success' => true,
            'agent_performance' => $agentPerformance,
            'monthly_revenue' => $monthlyRevenue,
            'stats' => [
                'total_revenue' => (float)$totalRevenue,
                'conversion_rate' => (float)$conversionRate,
                'avg_deal_size' => (float)$avgDealSize,
                'avg_sales_cycle' => (int)$avgSalesCycle,
                'revenue_growth' => 25,
                'conversion_growth' => 5,
                'deal_growth' => 12,
                'cycle_improvement' => 3
            ]
        ]);
        
    } catch (\Exception $e) {
        Log::error('❌ Erreur performance: ' . $e->getMessage());
        
        return response()->json([
            'success' => false, 
            'error' => 'Erreur lors du chargement',
            'details' => config('app.debug') ? $e->getMessage() : null
        ], 500);
    }
}

private function getDefaultPermissionsByRole($role)
{
    $permissions = ['dashboard', 'clients', 'invoicing']; // Permissions de base
    
    if (in_array($role, ['Super Admin', 'Admin'])) {
        $permissions = ['dashboard', 'clients', 'invoicing', 'recovery', 'performance', 'analytics', 'admin'];
    } elseif (in_array($role, ['Manager', 'Commercial'])) {
        $permissions = ['dashboard', 'clients', 'invoicing', 'recovery', 'performance'];
    } elseif ($role === 'Agent Comptoir') {
        $permissions = ['dashboard', 'clients', 'invoicing', 'recovery'];
    }
    
    return $permissions;
}

public function getUserDetails($id)
{
    try {
        $user = Auth::user();
        
        if (!$user->hasAnyRole(['Super Admin', 'Admin'])) {
            return response()->json(['success' => false, 'error' => 'Accès refusé'], 403);
        }

        $targetUser = User::with('roles')->findOrFail($id);
        
        // Permissions CRM actuelles de l'utilisateur
        $currentPermissions = $targetUser->getCrmPermissions();
        
        // Si aucune permission définie, utiliser les permissions par défaut
        if (empty($currentPermissions)) {
            $currentPermissions = $this->getDefaultPermissionsByRole($targetUser->getRoleNames()->first());
        }
        
        Log::info('getUserDetails: Détails utilisateur récupérés', [
            'user_id' => $targetUser->id,
            'name' => $targetUser->name,
            'permissions' => $currentPermissions
        ]);
        
        return response()->json([
            'success' => true,
            'user' => [
                'id' => $targetUser->id,
                'name' => $targetUser->name,
                'email' => $targetUser->email,
                'etat' => $targetUser->etat,
                'roles' => $targetUser->getRoleNames()->toArray(),
                'permissions' => $currentPermissions,
            ]
        ]);

    } catch (\Exception $e) {
        Log::error('getUserDetails: Erreur', [
            'error' => $e->getMessage(),
            'user_id' => $id
        ]);
        
        return response()->json([
            'success' => false, 
            'error' => $e->getMessage()
        ], 500);
    }
}
public function updateUserPermissions(Request $request, $id)
{
    try {
        $admin = Auth::user();
        
        if (!$admin->hasAnyRole(['Super Admin', 'Admin'])) {
            Log::warning('updateUserPermissions: Accès refusé', [
                'admin' => $admin->name,
                'admin_role' => $admin->getRoleNames()->first()
            ]);
            return response()->json(['success' => false, 'error' => 'Accès refusé'], 403);
        }

        $user = User::findOrFail($id);
        $permissions = $request->input('permissions', []);
        
        Log::info('updateUserPermissions: Début mise à jour', [
            'admin' => $admin->name,
            'user_cible' => $user->name,
            'user_id' => $user->id,
            'permissions_recues' => $permissions,
            'type_permissions' => gettype($permissions)
        ]);

        // S'assurer que permissions est un array
        if (!is_array($permissions)) {
            $permissions = [];
        }

        // Enregistrer dans crm_permissions
        $user->crm_permissions = $permissions;
        $saved = $user->save();
        
        Log::info('updateUserPermissions: Sauvegarde effectuée', [
            'saved' => $saved,
            'user_id' => $user->id,
            'permissions_enregistrees' => $user->crm_permissions,
            'db_value' => DB::table('users')->where('id', $user->id)->value('crm_permissions')
        ]);
        
        // Vérifier que les permissions ont bien été enregistrées
        $user->refresh();
        $verifiedPermissions = $user->getCrmPermissions();
        
        Log::info('updateUserPermissions: Vérification post-sauvegarde', [
            'user_id' => $user->id,
            'permissions_verifiees' => $verifiedPermissions
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Permissions CRM mises à jour avec succès',
            'permissions' => $verifiedPermissions,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'role' => $user->getRoleNames()->first()
            ]
        ]);

    } catch (\Exception $e) {
        Log::error('updateUserPermissions: Erreur', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
            'user_id' => $id ?? 'inconnu'
        ]);
        
        return response()->json([
            'success' => false, 
            'error' => 'Erreur lors de la mise à jour: ' . $e->getMessage()
        ], 500);
    }
}

public function toggleUserStatus(Request $request, $id)
{
    try {
        $user = Auth::user();
        
        if (!$user->hasAnyRole(['Super Admin', 'Admin'])) {
            return response()->json(['success' => false, 'error' => 'Accès refusé'], 403);
        }

        $targetUser = User::findOrFail($id);
        
        if ($targetUser->id == 1) {
            return response()->json(['success' => false, 'error' => 'Impossible de modifier le Super Admin'], 403);
        }

        $targetUser->etat = $request->status;
        $targetUser->save();

        $action = $request->status == 1 ? 'activé' : 'bloqué';

        CRMActivity::create([
            'action' => 'Modification Statut Utilisateur',
            'details' => "Utilisateur {$targetUser->name} {$action}",
            'user_name' => $user->name,
            'user_id' => $user->id,
        ]);

        return response()->json(['success' => true, 'message' => 'Statut mis à jour']);

    } catch (\Exception $e) {
        Log::error('Erreur toggleUserStatus: ' . $e->getMessage());
        return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
    }
}

public function resetUserPassword($id)
{
    try {
        $user = Auth::user();
        
        if (!$user->hasAnyRole(['Super Admin', 'Admin'])) {
            return response()->json(['success' => false, 'error' => 'Accès refusé'], 403);
        }

        $targetUser = User::findOrFail($id);
        
        if ($targetUser->id == 1) {
            return response()->json(['success' => false, 'error' => 'Impossible de modifier le Super Admin'], 403);
        }

        $targetUser->password = bcrypt('password123');
        $targetUser->save();

        CRMActivity::create([
            'action' => 'Reset Mot de Passe',
            'details' => "Mot de passe de {$targetUser->name} réinitialisé",
            'user_name' => $user->name,
            'user_id' => $user->id,
        ]);

        return response()->json(['success' => true, 'message' => 'Mot de passe réinitialisé']);

    } catch (\Exception $e) {
        Log::error('Erreur resetUserPassword: ' . $e->getMessage());
        return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
    }
}

public function deleteUser($id)
{
    try {
        $user = Auth::user();
        
        if (!$user->hasRole('Super Admin')) {
            return response()->json(['success' => false, 'error' => 'Accès refusé'], 403);
        }

        $targetUser = User::findOrFail($id);
        
        if ($targetUser->id == 1) {
            return response()->json(['success' => false, 'error' => 'Impossible de supprimer le Super Admin'], 403);
        }

        $userName = $targetUser->name;
        $targetUser->delete();

        CRMActivity::create([
            'action' => 'Suppression Utilisateur',
            'details' => "Utilisateur {$userName} supprimé",
            'user_name' => $user->name,
            'user_id' => $user->id,
        ]);

        return response()->json(['success' => true, 'message' => 'Utilisateur supprimé']);

    } catch (\Exception $e) {
        Log::error('Erreur deleteUser: ' . $e->getMessage());
        return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
    }
}
public function getUserPermissions()
{
    try {
        $user = Auth::user();
        
        Log::info('getUserPermissions: Récupération permissions', [
            'user' => $user->name,
            'user_id' => $user->id,
            'role' => $user->getRoleNames()->first()
        ]);
        
        // Super Admin a toutes les permissions
        if ($user->hasRole('Super Admin')) {
            $permissions = ['dashboard', 'clients', 'invoicing', 'recovery', 'performance', 'analytics', 'admin'];
            
            Log::info('getUserPermissions: Super Admin - Toutes permissions', [
                'permissions' => $permissions
            ]);
        } else {
            // Récupérer les permissions personnalisées
            $permissions = $user->getCrmPermissions();
            
            // Si aucune permission définie, utiliser les permissions par défaut
            if (empty($permissions)) {
                $permissions = $this->getDefaultPermissionsByRole($user->getRoleNames()->first());
                
                Log::info('getUserPermissions: Permissions par défaut utilisées', [
                    'role' => $user->getRoleNames()->first(),
                    'permissions' => $permissions
                ]);
            } else {
                Log::info('getUserPermissions: Permissions personnalisées trouvées', [
                    'permissions' => $permissions
                ]);
            }
        }
        
        return response()->json([
            'success' => true,
            'permissions' => $permissions,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'role' => $user->getRoleNames()->first()
            ]
        ]);
        
    } catch (\Exception $e) {
        Log::error('getUserPermissions: Erreur', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);
        
        return response()->json([
            'success' => false, 
            'error' => $e->getMessage()
        ], 500);
    }
}

public function updateClient(Request $request, $id)
{
    try {
        $user = Auth::user();
        $client = CRMClient::findOrFail($id);

        // Vérifier les permissions
        if (!$user->hasAnyRole(['Super Admin', 'Admin', 'Agent Comptoir', 'Commercial']) 
            && $client->user_id != $user->id) {
            return response()->json(['success' => false, 'error' => 'Accès non autorisé'], 403);
        }

        // Mise à jour des champs autorisés
        if ($request->has('statut')) {
            $client->statut = $request->statut;
        }
        
        if ($request->has('prestation')) {
            $client->prestation = $request->prestation;
        }
        
        if ($request->has('budget')) {
            $client->budget = $request->budget;
        }
        
        if ($request->has('commentaire')) {
            $client->commentaire = $request->commentaire;
        }

        $client->save();

        CRMActivity::create([
            'action' => 'Modification Client',
            'details' => "Client {$client->nom} modifié",
            'user_name' => $user->name,
            'user_id' => $user->id,
        ]);

        return response()->json([
            'success' => true, 
            'message' => 'Client mis à jour avec succès',
            'client' => $client
        ]);

    } catch (\Exception $e) {
        Log::error('Erreur updateClient: ' . $e->getMessage());
        return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
    }
}
public function getClientInvoices($clientId)
{
    try {
        $user = Auth::user();
        
        // Vérifier que le client existe
        $client = CRMClient::findOrFail($clientId);
        
        // Vérifier les permissions
        if (!$user->hasAnyRole(['Super Admin', 'Admin', 'Agent Comptoir', 'Commercial']) 
            && $client->user_id != $user->id) {
            return response()->json(['success' => false, 'error' => 'Accès non autorisé'], 403);
        }
        
        // Récupérer toutes les factures du client
        $invoices = CRMInvoice::where('client_id', $clientId)
            ->orderBy('created_at', 'desc')
            ->get();
        
        return response()->json([
            'success' => true,
            'invoices' => $invoices,
            'client' => $client
        ]);
        
    } catch (\Exception $e) {
        Log::error('Erreur getClientInvoices: ' . $e->getMessage());
        return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
    }
}

public function validateClient(Request $request, $id)
{
    try {
        $user = Auth::user();
        $client = CRMClient::with('invoices')->findOrFail($id);
        
        // Vérifier que le client a payé tous les frais du cabinet
        $fraisCabinet = ['Profil Visa', 'Inscription', 'Assistance'];
        $factures = $client->invoices;
        
        $servicesPayes = [];
        foreach ($factures as $facture) {
            if ($facture->status === 'paid') {
                foreach ($fraisCabinet as $service) {
                    if (stripos($facture->service, $service) !== false) {
                        $servicesPayes[] = $service;
                    }
                }
            }
        }
        
        $servicesPayes = array_unique($servicesPayes);
        
        if (count($servicesPayes) < 3) {
            return response()->json([
                'success' => false,
                'error' => 'Le client n\'a pas payé tous les frais du cabinet requis',
                'manquants' => array_diff($fraisCabinet, $servicesPayes)
            ], 400);
        }
        
        // Validation des données
        $validator = Validator::make($request->all(), [
            'pays_destination' => 'required|string|max:255',
            'pays_depart' => 'required|string|max:255',
            'type_visa' => 'required|string|max:255',
            'duree_sejour' => 'required|string|max:255',
            'date_voyage' => 'required|date',
            'type_hebergement' => 'required|in:Hôtel,Certificat d\'hébergement',
            'statut_matrimonial' => 'required|in:Marié(e),Célibataire,Veuf/Veuve',
            'enfant' => 'required|boolean',
            'situation_professionnelle' => 'required|string',
            'rdv_ambassade' => 'required|date',
            'rdv_bureau_psi' => 'required|date',
            'type_voyage' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // Vérifier si une validation existe déjà 
        $validation = CRMClientValidation::where('client_id', $client->id)->first();
        
        if ($validation) {
            $validation->update($request->all());
        } else {
            $validation = CRMClientValidation::create([
                'client_id' => $client->id,
                'pays_destination' => $request->pays_destination,
                'pays_depart' => $request->pays_depart,
                'type_visa' => $request->type_visa,
                'duree_sejour' => $request->duree_sejour,
                'date_voyage' => $request->date_voyage,
                'type_hebergement' => $request->type_hebergement,
                'statut_matrimonial' => $request->statut_matrimonial,
                'enfant' => $request->enfant,
                'situation_professionnelle' => $request->situation_professionnelle,
                'rdv_ambassade' => $request->rdv_ambassade,
                'rdv_bureau_psi' => $request->rdv_bureau_psi,
                'type_voyage' => $request->type_voyage,
                'user_id' => $user->id,
            ]);
        }
        
        // Mettre à jour le statut du client
        $client->statut = 'Converti';
        $client->save();

        // ✅ NOUVEAU : Transférer vers ERP
        $this->transfererVersERP($client, $validation);

        CRMActivity::create([
            'action' => 'Validation Client',
            'details' => "Client {$client->nom} validé avec dossier complet par {$user->name} - Transféré vers ERP",
            'user_name' => $user->name,
            'user_id' => $user->id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Client validé avec succès et transféré vers l\'ERP',
            'validation' => $validation,
            'erp_sync' => true
        ]);

    } catch (\Exception $e) {
        Log::error('Erreur validateClient: ' . $e->getMessage());
        return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
    }
}

// ✅ NOUVELLE FONCTION : Transférer vers ERP
private function transfererVersERP($client, $validation)
{
    try {
        // Calculer le revenu mensuel depuis le total des factures payées
        $revenusMensuels = $client->invoices()->where('status', 'paid')->sum('paid_amount');
        
        // Créer le profil ERP
        $profilERP = [
            'id' => $client->id,
            'prenom' => $client->prenoms ?? 'N/A',
            'nom' => $client->nom,
            'email' => $client->email ?? $client->contact . '@temp.local',
            'telephone' => $client->contact,
            'paysResidence' => $validation->pays_depart ?? 'CI',
            'villeResidence' => 'Bingerville', // À adapter selon vos données
            'revenus' => $revenusMensuels > 0 ? $revenusMensuels : 500000,
            'situationPro' => $validation->situation_professionnelle ?? 'salarie',
            'soldeBancaire' => $client->budget ?? 1000000,
            'dateCreation' => $client->created_at->format('Y-m-d'),
            'statut_crm' => $client->statut,
            'destination' => $validation->pays_destination,
            'type_visa' => $validation->type_visa,
            'date_voyage' => $validation->date_voyage,
            'validated_at' => now()->toISOString()
        ];

        // Stocker dans la session ou cache pour l'ERP
        session()->put("erp_client_{$client->id}", $profilERP);
        
        // Option : Stocker aussi en base de données dans une table dédiée
        DB::table('erp_clients')->updateOrInsert(
            ['crm_client_id' => $client->id],
            [
                'data' => json_encode($profilERP),
                'updated_at' => now()
            ]
        );

        Log::info("Client {$client->id} transféré vers ERP", $profilERP);
        
        return true;
    } catch (\Exception $e) {
        Log::error("Erreur transfert ERP: " . $e->getMessage());
        return false;
    }
}

public function getClientValidation($id)
{
    try {
        $validation = CRMClientValidation::where('client_id', $id)->first();
        
        return response()->json([
            'success' => true,
            'validation' => $validation
        ]);
        
    } catch (\Exception $e) {
        Log::error('Erreur getClientValidation: ' . $e->getMessage());
        return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
    }
}

// ✅ API pour l'ERP - Liste des clients validés
public function getERPClients()
{
    try {
        $clients = DB::table('erp_clients')
            ->orderBy('updated_at', 'desc')
            ->get()
            ->map(function($item) {
                return json_decode($item->data);
            });

        return response()->json([
            'success' => true,
            'clients' => $clients
        ]);
    } catch (\Exception $e) {
        Log::error('Erreur getERPClients: ' . $e->getMessage());
        return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
    }
}

// ✅ API pour l'ERP - Détails d'un client
public function getERPClient($id)
{
    try {
        $erpClient = DB::table('erp_clients')
            ->where('crm_client_id', $id)
            ->first();

        if (!$erpClient) {
            return response()->json([
                'success' => false,
                'error' => 'Client non trouvé dans l\'ERP'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'client' => json_decode($erpClient->data)
        ]);
    } catch (\Exception $e) {
        Log::error('Erreur getERPClient: ' . $e->getMessage());
        return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
    }
}
}