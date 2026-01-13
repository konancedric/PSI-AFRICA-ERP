<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class CheckCRMPermission
{
    public function handle(Request $request, Closure $next, $permission = null): Response
    {
        $user = Auth::user();
        
        if (!$user) {
            Log::warning('CheckCRMPermission: Utilisateur non authentifié');
            return redirect()->route('login');
        }

        // Super Admin a TOUS les accès
        if ($user->hasRole('Super Admin')) {
            Log::info('CheckCRMPermission: Super Admin - Accès accordé', [
                'user' => $user->name,
                'permission' => $permission
            ]);
            return $next($request);
        }

        // Si pas de permission spécifique requise, laisser passer
        if (!$permission) {
            Log::info('CheckCRMPermission: Aucune permission requise - Accès accordé', [
                'user' => $user->name
            ]);
            return $next($request);
        }

        // Récupérer les permissions CRM de l'utilisateur
        $userPermissions = $user->getCrmPermissions();
        
        Log::info('CheckCRMPermission: Vérification permission', [
            'user' => $user->name,
            'permission_requise' => $permission,
            'permissions_utilisateur' => $userPermissions,
            'role' => $user->getRoleNames()->first()
        ]);
        
        // Si l'utilisateur n'a pas de permissions CRM définies, utiliser les permissions par défaut selon le rôle
        if (empty($userPermissions)) {
            Log::info('CheckCRMPermission: Aucune permission définie, utilisation des permissions par défaut');
            
            if ($user->hasRole('Admin')) {
                $userPermissions = ['dashboard', 'clients', 'invoicing', 'recovery', 'performance', 'analytics', 'admin'];
            } elseif ($user->hasRole('Manager')) {
                $userPermissions = ['dashboard', 'clients', 'invoicing', 'recovery', 'performance'];
            } elseif ($user->hasRole('Commercial')) {
                $userPermissions = ['dashboard', 'clients', 'invoicing', 'recovery'];
            } elseif ($user->hasRole('Agent Comptoir')) {
                $userPermissions = ['dashboard', 'clients', 'invoicing', 'recovery'];
            } else {
                $userPermissions = ['dashboard'];
            }
            
            Log::info('CheckCRMPermission: Permissions par défaut appliquées', [
                'permissions' => $userPermissions
            ]);
        }
        
        // Vérifier la permission
        if (!in_array($permission, $userPermissions)) {
            Log::warning('CheckCRMPermission: Accès refusé', [
                'user' => $user->name,
                'permission_requise' => $permission,
                'permissions_utilisateur' => $userPermissions
            ]);
            
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false, 
                    'error' => 'Accès refusé - Vous n\'avez pas la permission ' . $permission
                ], 403);
            }
            
            return response()->view('errors.403', [
                'message' => 'Vous n\'avez pas la permission d\'accéder à ce module CRM.'
            ], 403);
        }

        Log::info('CheckCRMPermission: Accès accordé', [
            'user' => $user->name,
            'permission' => $permission
        ]);

        return $next($request);
    }
}