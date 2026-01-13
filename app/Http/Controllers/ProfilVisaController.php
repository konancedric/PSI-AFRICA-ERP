<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\ProfilVisa;
use App\Models\StatutsEtat;
use App\Models\InformationsPersonnelles;
use App\Models\CoordonneesPersonnelles;
use App\Models\PiecesIdentites;
use App\Models\SituationProfessionnelle;
use App\Models\QuestionnairesDocuments;
use App\Models\InformationsParents;
use App\Models\InformationsMineurs;
use App\Models\AddMessageProfilVisa;
use App\Models\Entreprises;
use Auth;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Pagination\LengthAwarePaginator;
use DataTables;

class ProfilVisaController extends Controller
{
    /**
     * ✅ MIDDLEWARE CORRIGÉ - Sécurité avec permissions assouplies
     */
    public function __construct()
    {
        $this->middleware(['auth']);
        
        // Middleware pour l'accès au module
        $this->middleware(function ($request, $next) {
            $user = auth()->user();
            
            if (!$user) {
                return redirect()->route('login')->with('error', 'Connexion requise');
            }
            
            return $next($request);
        });
        
        // ✅ CORRECTION PRINCIPALE : Middleware pour suppression - BASÉ SUR PERMISSION UNIQUEMENT
        $this->middleware(function ($request, $next) {
            $action = $request->route()->getActionMethod();
            
            if (in_array($action, ['delete', 'massDelete'])) {
                $user = auth()->user();
                
                // ✅ LOGIQUE CORRIGÉE : Vérifier UNIQUEMENT la permission
                if (!$this->canDeleteProfilVisa($user)) {
                    Log::warning("TENTATIVE SUPPRESSION NON AUTORISÉE", [
                        'user' => $user->name,
                        'user_id' => $user->id,
                        'roles' => $user->getRoleNames(),
                        'has_permission' => $user->can('delete_profil_visa'),
                        'action' => $action
                    ]);
                    
                    if ($request->expectsJson()) {
                        return response()->json([
                            'success' => false,
                            'error' => 'ACCÈS REFUSÉ: Vous n\'avez pas la permission de supprimer des profils visa.'
                        ], 403);
                    }
                    
                    return redirect()->back()->with('error', 'ACCÈS REFUSÉ: Vous n\'avez pas la permission de supprimer des profils visa.');
                }
            }
            
            return $next($request);
        })->only(['delete', 'massDelete']);
    }

    /**
     * ✅ INDEX - Affichage sécurisé
     */
    public function index(Request $request): mixed
    {
        try {
            $linkEditor = "https://ed.psiafrica.ci";
            $link_ext = "https://psiafrica.ci";
            $user1d = Auth::user()->id;
            $user = Auth::user();
            $dataEntreprise = Entreprises::where('user1d', $user1d)->first();
            $ent1d = 1;
            
            $dataStatutsEtat = StatutsEtat::where('etat', 1)->orderBy('libelle', 'asc')->get();
            $dataConseillerClients = DB::table('users')
                ->join('model_has_roles', 'users.id', '=', 'model_has_roles.model_id')
                ->where('users.etat', '=', 1)
                ->where('model_has_roles.role_id', '=', 7)
                ->select('users.*', 'model_has_roles.role_id')
                ->get();

            $baseQuery = ProfilVisa::where('ent1d', 1);
            
            if (!$this->isAgent($user)) {
                $baseQuery->where('user1d', $user->id);
                Log::info("Restriction appliquée: utilisateur public {$user->name} voit seulement ses profils");
            }

            // Gestion des filtres de recherche
            if(isset($request->btnSend) AND $request->btnSend != "") {
                if($request->btnSend == "search_by_date") {
                    $date_debut = $request->date_debut ?? Carbon::now()->toDateString();
                    $date_fin = $request->date_fin ?? Carbon::now()->toDateString();
                    $dataProfilVisa = (clone $baseQuery)->whereBetween('profil_visa.created_at', [$date_debut, $date_fin])->orderBy('id', 'desc')->paginate(100);
                }
                elseif($request->btnSend == "search_by_name") {
                    $id_user1d = $request->id_user1d ?? 0;
                    $dataProfilVisa = (clone $baseQuery)->where('profil_visa.user1d', $id_user1d)->orderBy('id', 'desc')->paginate(100);
                }
                elseif($request->btnSend == "search_by_id_profil_visa") {
                    $id_profil_visa = $request->id_profil_visa ?? 0;
                    $dataProfilVisa = (clone $baseQuery)->where('profil_visa.id', $id_profil_visa)->orderBy('id', 'desc')->paginate(100);
                }
                elseif($request->btnSend == "search_by_type_profil") {
                    $type_profil_visa = $request->type_profil_visa ?? 0;
                    $dataProfilVisa = (clone $baseQuery)->where('profil_visa.type_profil_visa', $type_profil_visa)->orderBy('id', 'desc')->paginate(100);
                }
                else {
                    $dataProfilVisa = (clone $baseQuery)->orderBy('id', 'desc')->paginate(100);
                }
            }
            else {
                $dataProfilVisa = (clone $baseQuery)->orderBy('id', 'desc')->paginate(100);
            }
            
            $dataAllProfilVisa = (clone $baseQuery)->orderBy('id', 'desc')->get();
            
            Log::info("Index Profil Visa chargé pour {$user->name} - {$dataProfilVisa->count()} profils affichés");
            
            return view('admin.profil-visa.profil-visa', compact('linkEditor', 'user1d', 'dataProfilVisa', 'dataEntreprise', 'ent1d', 'dataConseillerClients', 'dataStatutsEtat', 'link_ext', 'dataAllProfilVisa'));

        } catch (\Exception $e) {
            Log::error('Erreur index ProfilVisa: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Erreur lors du chargement des profils visa: ' . $e->getMessage());
        }
    }

    /**
     * ✅ AJOUTER MESSAGE PROFIL VISA
     */
    public function getAddMessageProfilVisa(Request $request)
    {
        try {
            Log::info('Tentative ajout message profil visa', [
                'user_id' => Auth::user()->id,
                'profil_id' => $request->id ?? 'non fourni',
                'objet' => $request->objet ?? 'non fourni'
            ]);

            $validator = Validator::make($request->all(), [
                'objet' => 'required|string|max:255',
                'user1d' => 'required|integer',
                'id' => 'required|integer|exists:profil_visa,id',
            ], [
                'objet.required' => 'L\'objet du message est obligatoire',
                'user1d.required' => 'L\'utilisateur est requis',
                'id.required' => 'L\'ID du profil visa est requis',
                'id.exists' => 'Ce profil visa n\'existe pas'
            ]);

            if ($validator->fails()) {
                Log::warning('Validation échouée ajout message', [
                    'errors' => $validator->errors()->toArray(),
                    'user_id' => Auth::user()->id
                ]);
                return redirect()->back()->withInput()->with('error', $validator->messages()->first());
            }

            $user = Auth::user();
            $profilVisa = ProfilVisa::find($request->id);
            
            if (!$profilVisa) {
                return redirect()->back()->with('error', 'Profil visa non trouvé');
            }

            if (!$this->isAgent($user) && $profilVisa->user1d != $user->id) {
                Log::warning("Tentative modification non autorisée", [
                    'user_id' => $user->id,
                    'profil_owner' => $profilVisa->user1d,
                    'profil_id' => $request->id
                ]);
                return redirect()->back()->with('error', 'Vous ne pouvez modifier que vos propres profils');
            }

            $directoryPathUser = public_path('upload/profil-visa/'.$request->id.'/'); 
            if (!File::isDirectory($directoryPathUser)) {
                File::makeDirectory($directoryPathUser, 0755, true, true);
                Log::info("Dossier créé: {$directoryPathUser}");
            }

            $photo = "NO";
            if ($request->hasFile('photo')) {
                try {
                    $this->validate($request, [
                        'photo' => 'required|mimes:jpeg,png,jpg,pdf,doc,docx,JPEG,PNG,JPG,PDF,DOC,DOCX|max:10000',
                    ], [
                        'photo.mimes' => 'Le fichier doit être de type: jpeg, png, jpg, pdf, doc, docx',
                        'photo.max' => 'Le fichier ne doit pas dépasser 10MB'
                    ]);

                    $image = $request->file('photo');
                    $extension = $image->getClientOriginalExtension();
                    $photo = time() . '_' . $request->id . '_fichier.' . $extension;
                    
                    $image->move($directoryPathUser, $photo);
                    Log::info("Fichier uploadé: {$photo}");
                    
                } catch (\Exception $e) {
                    Log::error('Erreur upload fichier: ' . $e->getMessage());
                    return redirect()->back()->withInput()->with('error', 'Erreur lors de l\'upload du fichier: ' . $e->getMessage());
                }
            }

            $messageContent = $request->message;
            if (empty($messageContent) || trim($messageContent) === '') {
                $messageContent = "Message concernant: " . $request->objet;
                if ($photo !== "NO") {
                    $messageContent .= " - Voir fichier joint";
                }
            }

            $AddMessageProfilVisa = new AddMessageProfilVisa;
            $AddMessageProfilVisa->message = $messageContent;
            $AddMessageProfilVisa->objet = $request->objet;
            $AddMessageProfilVisa->id_profil_visa = $request->id;
            $AddMessageProfilVisa->user1d = $request->user1d;
            $AddMessageProfilVisa->photo = $photo;
            $AddMessageProfilVisa->created_at = now();
            $AddMessageProfilVisa->updated_at = now();
            
            $success = $AddMessageProfilVisa->save();

            if ($success) {
                Log::info('Message ajouté avec succès', [
                    'message_id' => $AddMessageProfilVisa->id,
                    'profil_id' => $request->id,
                    'user_id' => $request->user1d,
                    'has_file' => ($photo !== "NO")
                ]);

                return redirect('profil-visa')->with('success', 'Message ajouté avec succès!');
            } else {
                Log::error('Échec sauvegarde message profil visa');
                return redirect('profil-visa')->with('error', 'Échec de création du message! Réessayez.');
            }

        } catch (\Exception $e) {
            Log::error('Erreur getAddMessageProfilVisa: ' . $e->getMessage(), [
                'user_id' => Auth::user()->id ?? 'non connecté',
                'profil_id' => $request->id ?? 'non fourni',
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect('profil-visa')->with('error', 'Une erreur s\'est produite: ' . $e->getMessage());
        }
    }

    /**
     * ✅ AJOUTER/MODIFIER STATUT
     */
    public function addStatutsEtat(Request $request)
    {
        try {
            $currentDateTime = Carbon::now()->format('Y-m-d H:i:s');
            
            $validator = Validator::make($request->all(), [
                'user1d' => 'required|integer',
                'id' => 'required|integer|exists:profil_visa,id',
                'id_statuts_etat' => 'required|integer|exists:statuts_etat,id',
            ], [
                'id_statuts_etat.required' => 'Le statut est obligatoire',
                'id_statuts_etat.exists' => 'Ce statut n\'existe pas'
            ]);
            
            if ($validator->fails()) {
                return redirect()->back()->withInput()->with('error', $validator->messages()->first());
            }

            $user = Auth::user();
            $profilVisa = ProfilVisa::find($request->id);
            
            if (!$profilVisa) {
                return redirect()->back()->with('error', 'Profil visa non trouvé');
            }

            if (!$this->isAgent($user)) {
                Log::warning("Tentative modification statut non autorisée par utilisateur public", [
                    'user_id' => $user->id,
                    'profil_id' => $request->id
                ]);
                return redirect()->back()->with('error', 'Seuls les agents peuvent modifier les statuts');
            }
            
            $payload = [
                'update_user' => $request->user1d,
                'id_statuts_etat' => $request->id_statuts_etat,
                'updated_at' => $currentDateTime,
            ];

            if ($request->filled('message')) {
                $payload['message'] = $request->message;
            }

            $update = $profilVisa->update($payload);

            if ($update) {
                Log::info('Statut mis à jour', [
                    'profil_id' => $request->id,
                    'nouveau_statut' => $request->id_statuts_etat,
                    'user_id' => $request->user1d
                ]);

                return redirect()->back()->with('success', 'Statut du profil visa mis à jour avec succès!');
            }

            return redirect()->back()->with('error', 'Échec de mise à jour du statut! Réessayez.');
            
        } catch (\Exception $e) {
            Log::error('Erreur addStatutsEtat: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Une erreur s\'est produite: ' . $e->getMessage());
        }
    }

    /**
     * ✅ SUPPRIMER PROFIL VISA - CORRIGÉ
     */
    public function delete(Request $request): mixed
    {
        try {
            $user = Auth::user();
            
            // ✅ CORRECTION : Vérifier la permission de suppression
            if (!$this->canDeleteProfilVisa($user)) {
                Log::warning("TENTATIVE SUPPRESSION NON AUTORISÉE", [
                    'user' => $user->name,
                    'user_id' => $user->id,
                    'profil_id' => $request->id,
                    'has_permission' => $user->can('delete_profil_visa')
                ]);
                
                return redirect('profil-visa')->with('error', 'Vous n\'avez pas la permission de supprimer des profils visa.');
            }

            $profilVisa = ProfilVisa::find($request->id);
            
            if (!$profilVisa) {
                return redirect('profil-visa')->with('error', 'Profil visa non trouvé');
            }

            // Supprimer l'utilisateur associé si nécessaire
            $checkProfilVisa = ProfilVisa::where('id', $request->id)->first();
            if ($checkProfilVisa && $User = User::find($checkProfilVisa->user1d)) {
                $User->delete();
            }

            $profilVisa->delete();
            
            Log::info('Profil visa supprimé', [
                'profil_id' => $request->id,
                'deleted_by' => $user->id,
                'deleted_by_name' => $user->name
            ]);

            return redirect('profil-visa')->with('success', 'Profil visa supprimé avec succès!');
            
        } catch (\Exception $e) {
            Log::error('Erreur delete: ' . $e->getMessage());
            return redirect('profil-visa')->with('error', 'Erreur lors de la suppression: ' . $e->getMessage());
        }
    }

    /**
     * ✅ SUPPRESSION MULTIPLE - CORRIGÉE
     */
    public function massDelete(Request $request)
    {
        try {
            $user = Auth::user();
            
            // ✅ CORRECTION : Vérifier la permission
            if (!$this->canDeleteProfilVisa($user)) {
                Log::warning("TENTATIVE SUPPRESSION MULTIPLE NON AUTORISÉE", [
                    'user' => $user->name,
                    'user_id' => $user->id,
                    'roles' => $user->getRoleNames(),
                    'has_permission' => $user->can('delete_profil_visa')
                ]);
                
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'error' => 'Vous n\'avez pas la permission de supprimer des profils visa.'
                    ], 403);
                }
                
                return redirect()->back()->with('error', 'Vous n\'avez pas la permission de supprimer des profils visa.');
            }

            // Validation
            $validator = Validator::make($request->all(), [
                'selected_ids' => 'required|string',
                'mass_deletion_reason' => 'required|string|min:5'
            ], [
                'selected_ids.required' => 'Aucun profil sélectionné',
                'mass_deletion_reason.required' => 'La raison de suppression est obligatoire',
                'mass_deletion_reason.min' => 'La raison doit contenir au moins 5 caractères'
            ]);

            if ($validator->fails()) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'error' => $validator->errors()->first()
                    ], 422);
                }
                return redirect()->back()->withErrors($validator)->withInput();
            }

            // Extraire les IDs
            $ids = explode(',', $request->selected_ids);
            $ids = array_filter(array_map('intval', $ids));

            if (empty($ids)) {
                return response()->json([
                    'success' => false,
                    'error' => 'Aucun profil valide sélectionné'
                ], 422);
            }

            // Récupérer les profils
            $profils = ProfilVisa::whereIn('id', $ids)->get();

            if ($profils->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'error' => 'Aucun profil trouvé'
                ], 404);
            }

            $deletedCount = 0;
            $deletedProfils = [];
            $errors = [];

            DB::beginTransaction();

            try {
                foreach ($profils as $profil) {
                    try {
                        $numero = $profil->numero_profil_visa;
                        
                        // Supprimer l'utilisateur associé si nécessaire
                        if ($profil->user1d) {
                            $associatedUser = User::find($profil->user1d);
                            if ($associatedUser) {
                                $associatedUser->delete();
                            }
                        }

                        // Supprimer le profil
                        $profil->delete();
                        
                        $deletedCount++;
                        $deletedProfils[] = $numero;

                        Log::info('Profil supprimé (suppression multiple)', [
                            'profil_id' => $profil->id,
                            'numero' => $numero,
                            'deleted_by' => $user->id,
                            'reason' => $request->mass_deletion_reason
                        ]);

                    } catch (\Exception $e) {
                        $errors[] = "Erreur suppression profil {$profil->numero_profil_visa}: " . $e->getMessage();
                        Log::error('Erreur suppression individuelle', [
                            'profil_id' => $profil->id,
                            'error' => $e->getMessage()
                        ]);
                    }
                }

                DB::commit();

                Log::info('SUPPRESSION MULTIPLE RÉUSSIE', [
                    'deleted_count' => $deletedCount,
                    'deleted_profils' => $deletedProfils,
                    'user' => $user->name,
                    'user_id' => $user->id,
                    'reason' => $request->mass_deletion_reason
                ]);

                $message = "Suppression réussie de {$deletedCount} profil(s) visa.";
                if (!empty($errors)) {
                    $message .= " Avec " . count($errors) . " erreur(s).";
                }

                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => true,
                        'message' => $message,
                        'deleted_count' => $deletedCount,
                        'deleted_profils' => $deletedProfils,
                        'errors' => $errors
                    ]);
                }

                return redirect('profil-visa')->with('success', $message);

            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }

        } catch (\Exception $e) {
            Log::error('ERREUR SUPPRESSION MULTIPLE', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'user_id' => Auth::id()
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'error' => 'Erreur lors de la suppression multiple: ' . $e->getMessage()
                ], 500);
            }

            return redirect('profil-visa')->with('error', 'Erreur lors de la suppression multiple: ' . $e->getMessage());
        }
    }

    // ==================== MÉTHODES UTILITAIRES CORRIGÉES ====================

    /**
     * ✅ Vérifier si l'utilisateur est un agent
     */
    private function isAgent($user): bool
    {
        try {
            $hasAgentRole = false;
            if (method_exists($user, 'hasAnyRole')) {
                $hasAgentRole = $user->hasAnyRole(['Admin', 'Super Admin', 'Agent Comptoir', 'Commercial']);
            }
                          
            $hasAgentType = in_array($user->type_user ?? 'public', ['admin', 'agent_comptoir', 'commercial']);
            
            return $hasAgentRole || $hasAgentType;
        } catch (\Exception $e) {
            return in_array($user->type_user ?? 'public', ['admin', 'agent_comptoir', 'commercial']);
        }
    }

    /**
     * ✅ CORRECTION PRINCIPALE : Vérifier si l'utilisateur peut supprimer des profils visa
     * Cette méthode vérifie UNIQUEMENT la permission, pas le rôle
     */
    private function canDeleteProfilVisa($user): bool
    {
        try {
            // ✅ LOGIQUE SIMPLIFIÉE : Vérifier UNIQUEMENT si l'utilisateur a la permission
            $hasPermission = $user->can('delete_profil_visa');
            
            if ($hasPermission) {
                Log::info('Permission de suppression accordée', [
                    'user' => $user->name,
                    'user_id' => $user->id,
                    'roles' => method_exists($user, 'getRoleNames') ? $user->getRoleNames()->toArray() : []
                ]);
            } else {
                Log::info('Permission de suppression refusée', [
                    'user' => $user->name,
                    'user_id' => $user->id,
                    'roles' => method_exists($user, 'getRoleNames') ? $user->getRoleNames()->toArray() : [],
                    'permissions' => method_exists($user, 'getAllPermissions') ? $user->getAllPermissions()->pluck('name')->toArray() : []
                ]);
            }
            
            return $hasPermission;
            
        } catch (\Exception $e) {
            Log::error('Erreur vérification permission de suppression', [
                'error' => $e->getMessage(),
                'user_id' => $user->id ?? 'unknown'
            ]);
            return false;
        }
    }

    /**
     * ✅ Vérifier si l'utilisateur peut éditer un profil
     */
    private function canEditProfil($user, $profilVisa): bool
    {
        try {
            if ($this->isAgent($user)) {
                return true;
            }
            
            return $profilVisa->user1d == $user->id;
            
        } catch (\Exception $e) {
            Log::error('Erreur canEditProfil: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * ✅ STATISTIQUES
     */
    public function getStatistics()
    {
        try {
            $user = Auth::user();
            
            if (!$user) {
                return response()->json(['error' => 'Non connecté'], 401);
            }

            $baseQuery = ProfilVisa::where('ent1d', 1);
            
            if (!$this->isAgent($user)) {
                $baseQuery->where('user1d', $user->id);
            }
            
            $stats = [
                'total_demandes' => (clone $baseQuery)->count(),
                'demandes_en_attente' => (clone $baseQuery)->whereNull('id_statuts_etat')->count(),
                'demandes_ce_mois' => (clone $baseQuery)
                    ->whereMonth('created_at', Carbon::now()->month)
                    ->whereYear('created_at', Carbon::now()->year)
                    ->count(),
                'demandes_aujourd_hui' => (clone $baseQuery)
                    ->whereDate('created_at', Carbon::now()->toDateString())
                    ->count(),
            ];

            if ($this->isAgent($user)) {
                $statutsStats = [];
                $statuts = StatutsEtat::where('etat', 1)->get();
                
                foreach ($statuts as $statut) {
                    $statutsStats[$statut->libelle] = (clone $baseQuery)
                        ->where('id_statuts_etat', $statut->id)
                        ->count();
                }
                
                $stats['statuts'] = $statutsStats;
            }
            
            return response()->json([
                'success' => true,
                'statistics' => $stats,
                'user_info' => [
                    'name' => $user->name,
                    'type' => $user->type_user ?? 'public',
                    'is_agent' => $this->isAgent($user)
                ],
                'timestamp' => now()->toISOString()
            ]);
            
        } catch (\Exception $e) {
            Log::error('Erreur API statistiques: ' . $e->getMessage());
            return response()->json(['error' => 'Erreur serveur'], 500);
        }
    }
}