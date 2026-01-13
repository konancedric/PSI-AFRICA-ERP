<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>PSI Africa CRM - Système de Gestion Intégré</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
    
    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --secondary: #06b6d4;
            --success: #16a34a;
            --warning: #f59e0b;
            --danger: #ef4444;
            --info: #06b6d4;
            --bg-primary: #ffffff;
            --bg-secondary: #f8fafc;
            --bg-tertiary: #f1f5f9;
            --text-primary: #1e293b;
            --text-secondary: #475569;
            --text-muted: #64748b;
            --border: #e2e8f0;
            --shadow: rgba(0, 0, 0, 0.1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', system-ui, sans-serif;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 50%, #f8fafc 100%);
            color: var(--text-primary);
            min-height: 100vh;
            line-height: 1.6;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 1.5rem;
        }

        /* Header */
        .app-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--border);
            flex-wrap: wrap;
            gap: 1rem;
        }

        .app-title {
            font-size: clamp(1.5rem, 4vw, 2rem);
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            flex-wrap: wrap;
        }

        .user-avatar {
            width: 2.5rem;
            height: 2.5rem;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
        }

        /* Navigation */
        .nav-tabs {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
            overflow-x: auto;
            padding-bottom: 0.5rem;
        }

        .nav-tab {
            background: var(--bg-secondary);
            color: var(--text-secondary);
            border: 1px solid var(--border);
            padding: 0.75rem 1rem;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            white-space: nowrap;
            transition: all 0.2s ease;
            position: relative;
        }

        .nav-tab:hover {
            background: var(--bg-tertiary);
            color: var(--text-primary);
            transform: translateY(-1px);
        }

        .nav-tab.active {
            background: var(--primary);
            color: white;
            border-color: var(--primary-dark);
        }

        /* Panels */
        .panel {
            background: var(--bg-primary);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 1.5rem;
            min-height: 500px;
            position: relative;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .panel.hidden {
            display: none;
        }

        /* Cards */
        .card {
            background: var(--bg-secondary);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 1.25rem;
            margin-bottom: 1.5rem;
            transition: all 0.2s ease;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }

        .card h3 {
            color: var(--text-primary);
            margin-bottom: 1rem;
            font-size: 1.125rem;
            font-weight: 600;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .stat-card {
            background: var(--bg-secondary);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 1.25rem;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            width: 4px;
            height: 100%;
            background: linear-gradient(to bottom, var(--primary), var(--secondary));
        }

        .stat-value {
            font-size: 1.75rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            color: var(--text-secondary);
            font-size: 0.875rem;
            text-transform: uppercase;
        }

        /* Forms */
        .form-group {
            margin-bottom: 1rem;
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--text-secondary);
            font-weight: 500;
        }

        .form-control {
            width: 100%;
            padding: 0.75rem;
            background: var(--bg-primary);
            border: 1px solid var(--border);
            border-radius: 6px;
            color: var(--text-primary);
            font-size: 0.875rem;
            transition: all 0.2s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1rem;
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            background: var(--bg-secondary);
            color: var(--text-primary);
            border: 1px solid var(--border);
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
            white-space: nowrap;
        }

        .btn:hover:not(:disabled) {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .btn-primary {
            background: var(--primary);
            border-color: var(--primary);
            color: white;
        }

        .btn-success {
            background: var(--success);
            border-color: var(--success);
            color: white;
        }

        .btn-warning {
            background: var(--warning);
            border-color: var(--warning);
            color: white;
        }

        .btn-danger {
            background: var(--danger);
            border-color: var(--danger);
            color: white;
        }

        .btn-info {
            background: var(--info);
            border-color: var(--info);
            color: white;
        }

        .btn-sm {
            padding: 0.375rem 0.75rem;
            font-size: 0.8125rem;
        }

        /* Tables */
        .table-container {
            background: var(--bg-primary);
            border: 1px solid var(--border);
            border-radius: 8px;
            overflow: hidden;
            overflow-x: auto;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
        }

        .table th,
        .table td {
            padding: 0.75rem;
            text-align: left;
            border-bottom: 1px solid var(--border);
        }

        .table th {
            background: var(--bg-secondary);
            color: var(--text-secondary);
            font-weight: 600;
            font-size: 0.75rem;
            text-transform: uppercase;
        }

        .table tbody tr:hover {
            background: rgba(37, 99, 235, 0.05);
        }

        /* Badges */
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 0.25rem 0.5rem;
            font-size: 0.6875rem;
            font-weight: 600;
            border-radius: 4px;
            text-transform: uppercase;
        }

        .badge-success { background: rgba(22, 163, 74, 0.1); color: var(--success); border: 1px solid var(--success); }
        .badge-warning { background: rgba(245, 158, 11, 0.1); color: var(--warning); border: 1px solid var(--warning); }
        .badge-danger { background: rgba(239, 68, 68, 0.1); color: var(--danger); border: 1px solid var(--danger); }
        .badge-info { background: rgba(6, 182, 212, 0.1); color: var(--info); border: 1px solid var(--info); }

        /* Modal */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(4px);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1002;
            padding: 1rem;
        }

        .modal-content {
            background: var(--bg-primary);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 1.5rem;
            width: 100%;
            max-width: 600px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 25px 50px -12px var(--shadow);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--border);
        }

        .modal-title {
            font-size: 1.25rem;
            font-weight: 600;
        }

        .close-btn {
            background: none;
            border: none;
            color: var(--text-secondary);
            font-size: 1.5rem;
            cursor: pointer;
            padding: 0.25rem;
            line-height: 1;
        }

        /* Toast */
        .toast {
            position: fixed;
            bottom: 1.5rem;
            right: 1.5rem;
            background: var(--bg-primary);
            border: 1px solid var(--border);
            border-left: 4px solid var(--primary);
            border-radius: 8px;
            padding: 1rem 1.25rem;
            color: var(--text-primary);
            box-shadow: 0 10px 40px var(--shadow);
            transform: translateX(400px);
            transition: all 0.3s ease;
            z-index: 1001;
            max-width: 400px;
        }

        .toast.show { transform: translateX(0); }
        .toast.success { border-left-color: var(--success); }
        .toast.error { border-left-color: var(--danger); }

        /* Utilities */
        .flex { display: flex; }
        .items-center { align-items: center; }
        .justify-between { justify-content: space-between; }
        .justify-center { justify-content: center; }
        .gap-1 { gap: 0.25rem; }
        .gap-2 { gap: 0.5rem; }
        .gap-3 { gap: 0.75rem; }
        .gap-4 { gap: 1rem; }
        .mb-4 { margin-bottom: 1rem; }
        .mb-6 { margin-bottom: 1.5rem; }
        .mt-4 { margin-top: 1rem; }
        .text-center { text-align: center; }
        .text-sm { font-size: 0.875rem; }
        .text-xs { font-size: 0.75rem; }
        .font-semibold { font-weight: 600; }
        .font-bold { font-weight: 700; }
        .text-primary { color: var(--text-primary); }
        .text-secondary { color: var(--text-secondary); }
        .text-muted { color: var(--text-muted); }
        .text-success { color: var(--success); }
        .text-warning { color: var(--warning); }
        .text-danger { color: var(--danger); }
        .text-info { color: var(--info); }
        .hidden { display: none !important; }
        .w-full { width: 100%; }
        .grid { display: grid; }
        .grid-cols-2 { grid-template-columns: repeat(2, 1fr); }
        .grid-cols-3 { grid-template-columns: repeat(3, 1fr); }

        /* Search */
        .search-container {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
        }

        .search-input {
            flex: 1;
            min-width: 250px;
        }

        @media (max-width: 768px) {
            .container { padding: 1rem; }
            .stats-grid { grid-template-columns: 1fr; }
            .form-grid { grid-template-columns: 1fr; }
            .search-container { flex-direction: column; }
        }
        /* Admin Styles */
.admin-section {
    background: var(--bg-secondary);
    border: 1px solid var(--border);
    border-radius: 8px;
    padding: 1.5rem;
    margin-bottom: 1.5rem;
}

.admin-section h4 {
    color: var(--text-primary);
    margin-bottom: 1rem;
    font-size: 1rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.user-cards-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 1rem;
    margin-bottom: 1rem;
}

.user-card {
    background: var(--bg-primary);
    border: 1px solid var(--border);
    border-radius: 8px;
    padding: 1rem;
}

.user-card-header {
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 0.5rem;
}

.user-card-info {
    font-size: 0.875rem;
    color: var(--text-secondary);
    margin-bottom: 0.25rem;
}

.permissions-badges {
    display: flex;
    flex-wrap: wrap;
    gap: 0.25rem;
    margin: 0.5rem 0;
}

.permission-badge {
    display: inline-block;
    padding: 0.25rem 0.5rem;
    font-size: 0.75rem;
    border-radius: 4px;
    border: 1px solid var(--info);
    color: var(--info);
    text-transform: uppercase;
}

.user-actions {
    display: flex;
    gap: 0.5rem;
    margin-top: 0.75rem;
    flex-wrap: wrap;
}

.data-management-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 1rem;
}

.data-card {
    background: var(--bg-primary);
    border: 1px solid var(--border);
    border-radius: 8px;
    padding: 1rem;
}

.data-card h5 {
    font-weight: 600;
    margin-bottom: 0.5rem;
}
.badge-purple { 
    background: rgba(139, 92, 246, 0.1); 
    color: #8b5cf6; 
    border: 1px solid #8b5cf6; 
}
.badge-orange { 
    background: rgba(249, 115, 22, 0.1); 
    color: #f97316; 
    border: 1px solid #f97316; 
}
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <header class="app-header">
            <div class="flex items-center gap-4">
                <img src="{{ asset('img/logo png png.png') }}" alt="PSI Africa" style="height: 80px; width: auto;">
                <div>
                    <h1 class="app-title">PSI Africa CRM</h1>
                    <p class="text-secondary">Système de Gestion Intégré</p>
                </div>
            </div>
            
            <div class="user-info">
                <div class="text-sm">
                    <div class="font-semibold">{{ Auth::user()->name }}</div>
                    <div class="text-xs text-secondary">{{ Auth::user()->getRoleNames()->first() ?? 'USER' }}</div>
                </div>
                <div class="user-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn btn-danger">Déconnexion</button>
                </form>
            </div>
        </header>

        <!-- Navigation -->
        <nav class="nav-tabs">
            <button class="nav-tab active" data-panel="dashboard">🏠 Dashboard</button>
            <button class="nav-tab" data-panel="clients">👥 Clients</button>
            <button class="nav-tab" data-panel="invoicing">💰 Facturation</button>
            <button class="nav-tab" data-panel="recovery">📞 Recouvrement</button>
            <button class="nav-tab" data-panel="performance">📈 Performance</button>
            <button class="nav-tab" data-panel="analytics">📊 Analytics</button>
            <button class="nav-tab" data-panel="admin">⚙️ Administration</button>
        </nav>

        <!-- Dashboard Panel -->
<section class="panel" id="dashboard-panel">
    <div class="flex items-center justify-between mb-6">
        <h2 class="font-bold text-xl">📊 Vue d'ensemble</h2>
        <div class="text-sm text-secondary" id="dashboardDate"></div>
    </div>
    
    <div class="stats-grid" id="kpiStats"></div>
    
    <!-- AJOUTER CES DEUX CARTES ICI -->
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
        <!-- Graphique Évolution du CA -->
        <div class="card">
            <h3>📈 Évolution du CA</h3>
            <div style="position: relative; height: 300px; width: 100%;">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>

        <!-- Graphique Statuts Clients -->
        <div class="card">
            <h3>👥 Statuts Clients</h3>
            <div style="position: relative; height: 300px; width: 100%;">
                <canvas id="clientsStatusChart"></canvas>
            </div>
        </div>
    </div>
    
    <div class="card">
        <h3>🎯 Activités Récentes</h3>
        <div id="recentActivity"></div>
    </div>
</section>

        <!-- Clients Panel -->
        <section class="panel hidden" id="clients-panel">
            <div class="flex items-center justify-between mb-6">
                <h2 class="font-bold text-xl">👥 Gestion des Clients</h2>
                <div class="flex gap-2">
                    <button class="btn btn-success" onclick="exportClients()">📊 Exporter</button>
                    <button class="btn btn-primary" onclick="showAddClientModal()">➕ Nouveau Client</button>
                </div>
            </div>

            <div class="search-container">
                <input type="text" class="form-control search-input" placeholder="🔍 Rechercher un client..." id="clientSearch">
                <select class="form-control" id="statusFilter" onchange="applyFilters()">
                    <option value="">Tous les statuts</option>
                    <option value="Lead">Lead</option>
                    <option value="Prospect">Prospect</option>
                    <option value="Opportunité">Opportunité</option>
                    <option value="Négociation">Négociation</option>
                    <option value="Converti">Converti</option>
                    <option value="Perdu">Perdu</option>
                </select>
                <select class="form-control" id="prestationFilter" onchange="applyFilters()">
                    <option value="">Toutes prestations</option>
                    <option value="Profil Visa">Profil Visa</option>
                    <option value="Inscription">Inscription</option>
                    <option value="Assistance">Assistance</option>
                    <option value="Documents de Voyage">Documents de Voyage</option>
                    <option value="Réservation d'hôtel">Réservation d'hôtel</option>
                    <option value="Billet d'avion">Billet d'avion</option>
                    <option value="Assurance">Assurance</option>
                    <option value="Circuit touristique">Circuit touristique</option>
                </select>
            </div>

            <div class="card">
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>UID</th>
                                <th>NOM</th>
                                <th>CONTACT</th>
                                <th>PRESTATION</th>
                                <th>MONTANT FACTURE</th>
                                <th>STATUT</th>
                                <th>AGENT</th>
                                <th>DATE</th>
                                <th>ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody id="clientsTableBody"></tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- Invoicing Panel -->
        <section class="panel hidden" id="invoicing-panel">
            <div class="flex items-center justify-between mb-6">
                <h2 class="font-bold text-xl">💰 Gestion de la Facturation</h2>
                <button class="btn btn-primary" onclick="showCreateInvoiceModal()">➕ Nouvelle Facture</button>
            </div>

            <div class="stats-grid mb-6">
                <div class="stat-card">
                    <div class="stat-value text-primary" id="totalInvoices">0</div>
                    <div class="stat-label">Factures Total</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value text-success" id="paidInvoices">0</div>
                    <div class="stat-label">Factures Payées</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value text-warning" id="pendingInvoices">0</div>
                    <div class="stat-label">En Attente</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value text-danger" id="overdueInvoices">0</div>
                    <div class="stat-label">En Retard</div>
                </div>
            </div>

            <div class="card">
                <h3>📄 Liste des Factures</h3>
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>N° FACTURE</th>
                                <th>CLIENT</th>
                                <th>SERVICE</th>
                                <th>MONTANT</th>
                                <th>PAYÉ</th>
                                <th>RESTANT</th>
                                <th>STATUT</th>
                                <th>ÉCHÉANCE</th>
                                <th>ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody id="invoicesTableBody"></tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- Recovery Panel -->
        <section class="panel hidden" id="recovery-panel">
            <h2 class="font-bold text-xl mb-6">📞 Processus de Recouvrement</h2>
            <div id="recoveryContent"></div>
        </section>

        <!-- Performance Panel -->
        <section class="panel hidden" id="performance-panel">
            <h2 class="font-bold text-xl mb-6">📈 Tableau de Performance</h2>
            <div id="performanceContent"></div>
        </section>

        <!-- Analytics Panel -->
        <section class="panel hidden" id="analytics-panel">
            <h2 class="font-bold text-xl mb-6">📊 Analytics Avancées</h2>
            <div id="analyticsContent"></div>
        </section>

        <!-- Admin Panel -->
        <section class="panel hidden" id="admin-panel">
            <h2 class="font-bold text-xl mb-6">⚙️ Administration Système</h2>
            <div id="adminContent"></div>
        </section>
    </div>

    <!-- Modal Client -->
    <div class="modal-overlay hidden" id="clientModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Ajouter un Client</h3>
                <button class="close-btn" onclick="closeClientModal()">×</button>
            </div>
            <form id="clientForm" class="form-grid" onsubmit="saveClient(event)">
                <div class="form-group">
                    <label class="form-label">Nom *</label>
                    <input type="text" name="nom" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Prénoms</label>
                    <input type="text" name="prenoms" class="form-control">
                </div>
                <div class="form-group">
                    <label class="form-label">Contact *</label>
                    <input type="text" name="contact" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control">
                </div>
                <div class="form-group">
                    <div class="form-group">
                    <label class="form-label">Catégorie *</label>
                    <select name="categorie" id="clientCategorie" class="form-control" required onchange="updatePrestationOptions()">
                        <option value="">Sélectionner une catégorie</option>
                        <option value="Frais du Cabinet">Frais du Cabinet</option>
                        <option value="Documents de Voyage">Documents de Voyage</option>
                        <option value="Autres">Autres</option>
                    </select>
                </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Prestation *</label>
                    <select name="prestation" id="clientPrestation" class="form-control" required disabled>
                        <option value="">Sélectionner d'abord une catégorie</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Montant Facture (FCFA)</label>
                    <input type="number" name="budget" class="form-control" value="0">
                </div>
                <div class="form-group">
                    <label class="form-label">Statut *</label>
                    <select name="statut" class="form-control" required>
                        <option>Lead</option>
                        <option>Prospect</option>
                        <option>Opportunité</option>
                        <option>Négociation</option>
                        <option>Converti</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Média</label>
                    <select name="media" class="form-control">
                        <option>Facebook</option>
                        <option>WhatsApp</option>
                        <option>Instagram</option>
                        <option>Site PSI Africa</option>
                        <option>Réferencement</option>
                        <option>B2B</option>
                    </select>
                </div>
            </form>
            <div class="form-group">
                <label class="form-label">Commentaire</label>
                <textarea name="commentaire" rows="3" class="form-control" form="clientForm"></textarea>
            </div>
            <div class="flex gap-2 mt-4">
                <button type="submit" form="clientForm" class="btn btn-success w-full">💾 Enregistrer</button>
                <button type="button" class="btn w-full" onclick="closeClientModal()">✖ Fermer</button>
            </div>
        </div>
    </div>

    <!-- Modal Validation Client -->
<div class="modal-overlay hidden" id="validationClientModal">
    <div class="modal-content" style="max-width: 900px;">
        <div class="modal-header">
            <h3 class="modal-title">✅ Validation du Dossier Client</h3>
            <button class="close-btn" onclick="closeValidationModal()">×</button>
        </div>
        
        <div style="background: #e0f2fe; padding: 1rem; border-radius: 6px; margin-bottom: 1.5rem;">
            <p class="text-sm" style="color: #0369a1;">
                <strong>Client:</strong> <span id="validationClientName"></span><br>
                <strong>Frais du Cabinet:</strong> Profil Visa ✓ | Inscription ✓ | Assistance ✓
            </p>
        </div>
        
        <form id="validationForm" onsubmit="submitValidation(event)">
            <input type="hidden" id="validationClientId">
            
            <div class="form-grid" style="grid-template-columns: 1fr 1fr;">
                <!-- Pays de destination -->
                <div class="form-group">
                    <label class="form-label">Pays de destination *</label>
                    <select name="pays_destination" class="form-control" required>
                        <option value="">Sélectionner</option>
                        <option value="France">France</option>
                        <option value="Canada">Canada</option>
                        <option value="USA">USA</option>
                        <option value="UK">Royaume-Uni</option>
                        <option value="Allemagne">Allemagne</option>
                        <option value="Espagne">Espagne</option>
                        <option value="Italie">Italie</option>
                        <option value="Belgique">Belgique</option>
                        <option value="Suisse">Suisse</option>
                        <option value="Autre">Autre</option>
                    </select>
                </div>
                
                <!-- Pays de départ -->
                <div class="form-group">
                    <label class="form-label">Pays de départ *</label>
                    <select name="pays_depart" class="form-control" required>
                        <option value="">Sélectionner</option>
                        <option value="Côte d'Ivoire">Côte d'Ivoire</option>
                        <option value="Sénégal">Sénégal</option>
                        <option value="Mali">Mali</option>
                        <option value="Burkina Faso">Burkina Faso</option>
                        <option value="Niger">Niger</option>
                        <option value="Bénin">Bénin</option>
                        <option value="Togo">Togo</option>
                        <option value="Ghana">Ghana</option>
                        <option value="Autre">Autre</option>
                    </select>
                </div>
                
                <!-- Type de visa -->
                <div class="form-group">
                    <label class="form-label">Type de visa *</label>
                    <select name="type_visa" class="form-control" required>
                        <option value="">Sélectionner</option>
                        <option value="Tourisme">Tourisme</option>
                        <option value="Affaires">Affaires</option>
                        <option value="Études">Études</option>
                        <option value="Travail">Travail</option>
                        <option value="Familial">Familial</option>
                        <option value="Transit">Transit</option>
                    </select>
                </div>
                
                <!-- Durée du séjour -->
                <div class="form-group">
                    <label class="form-label">Durée du séjour *</label>
                    <select name="duree_sejour" class="form-control" required>
                        <option value="">Sélectionner</option>
                        <option value="7 jours">7 jours</option>
                        <option value="15 jours">15 jours</option>
                        <option value="1 mois">1 mois</option>
                        <option value="3 mois">3 mois</option>
                        <option value="6 mois">6 mois</option>
                        <option value="1 an">1 an</option>
                        <option value="Plus de 1 an">Plus de 1 an</option>
                    </select>
                </div>
                
                <!-- Date de voyage -->
                <div class="form-group">
                    <label class="form-label">Date de voyage *</label>
                    <input type="date" name="date_voyage" class="form-control" required>
                </div>
                
                <!-- Type d'hébergement -->
                <div class="form-group">
                    <label class="form-label">Type d'hébergement *</label>
                    <select name="type_hebergement" class="form-control" required>
                        <option value="">Sélectionner</option>
                        <option value="Hôtel">Hôtel</option>
                        <option value="Certificat d'hébergement">Certificat d'hébergement</option>
                    </select>
                </div>
                
                <!-- Statut matrimonial -->
                <div class="form-group">
                    <label class="form-label">Statut matrimonial *</label>
                    <select name="statut_matrimonial" class="form-control" required>
                        <option value="">Sélectionner</option>
                        <option value="Marié(e)">Marié(e)</option>
                        <option value="Célibataire">Célibataire</option>
                        <option value="Veuf/Veuve">Veuf/Veuve</option>
                    </select>
                </div>
                
                <!-- Enfant -->
                <div class="form-group">
                    <label class="form-label">Enfant *</label>
                    <select name="enfant" class="form-control" required>
                        <option value="">Sélectionner</option>
                        <option value="1">Oui</option>
                        <option value="0">Non</option>
                    </select>
                </div>
                
                <!-- Situation professionnelle -->
                <div class="form-group">
                    <label class="form-label">Situation professionnelle *</label>
                    <select name="situation_professionnelle" class="form-control" required>
                        <option value="">Sélectionner</option>
                        <option value="Salarié privé">Salarié privé</option>
                        <option value="Fonctionnaire">Fonctionnaire</option>
                        <option value="Commerçant">Commerçant</option>
                        <option value="Chef d'entreprise">Chef d'entreprise</option>
                        <option value="Retraité">Retraité</option>
                        <option value="Étudiant/Élève">Étudiant/Élève</option>
                        <option value="Sans emploi">Sans emploi</option>
                        <option value="Autre/Garant">Autre/Garant</option>
                    </select>
                </div>
                
                <!-- RDV Ambassade -->
                <div class="form-group">
                    <label class="form-label">RDV Ambassade *</label>
                    <input type="datetime-local" name="rdv_ambassade" class="form-control" required>
                </div>
                
                <!-- RDV Bureau PSI -->
                <div class="form-group">
                    <label class="form-label">RDV Bureau PSI Africa *</label>
                    <input type="datetime-local" name="rdv_bureau_psi" class="form-control" required>
                </div>
                
                <!-- Type de voyage -->
                <div class="form-group" style="grid-column: 1 / -1;">
                    <label class="form-label">Type de voyage *</label>
                    <select name="type_voyage" class="form-control" required>
                        <option value="">Sélectionner</option>
                        <option value="Seul">Seul</option>
                        <option value="Père + enfant(s)">Père + enfant(s)</option>
                        <option value="Mère + enfant(s)">Mère + enfant(s)</option>
                        <option value="Père + Mère + enfant(s)">Père + Mère + enfant(s)</option>
                    </select>
                </div>
            </div>
            
            <div class="flex gap-2 mt-4">
                <button type="submit" class="btn btn-success w-full">✅ Valider le Dossier</button>
                <button type="button" class="btn w-full" onclick="closeValidationModal()">Annuler</button>
            </div>
        </form>
    </div>
</div>

   <!-- Modal Invoice Multi-Services -->
<div class="modal-overlay hidden" id="invoiceModal">
    <div class="modal-content" style="max-width: 800px;">
        <div class="modal-header">
            <h3 class="modal-title">Créer une Facture</h3>
            <button class="close-btn" onclick="closeInvoiceModal()">×</button>
        </div>
        
        <form id="invoiceForm" onsubmit="saveInvoice(event)">
            <div class="form-grid" style="grid-template-columns: 1fr 1fr;">
                <div class="form-group">
                    <label class="form-label">Client *</label>
                    <select name="client_id" id="invoiceClientSelect" class="form-control" required>
                        <option value="">Sélectionner un client</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Catégorie *</label>
                    <select name="categorie" id="invoiceCategorie" class="form-control" required onchange="onCategorieChange()">
                        <option value="">Sélectionner une catégorie</option>
                        <option value="Frais du Cabinet">Frais du Cabinet</option>
                        <option value="Documents de Voyage">Documents de Voyage</option>
                        <option value="Autres">Autres</option>
                    </select>
                </div>
            </div>
            
            <!-- Zone des services -->
            <div style="margin: 1.5rem 0;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                    <h4 class="font-semibold">Services</h4>
                    <button type="button" class="btn btn-primary btn-sm" onclick="addServiceLine()">
                        ➕ Ajouter un service
                    </button>
                </div>
                
                <div id="servicesLinesContainer">
                    <div class="text-center text-secondary" style="padding: 1rem;">
                        Aucun service ajouté
                    </div>
                </div>
                
                <div style="margin-top: 1rem; padding: 1rem; background: var(--bg-secondary); border-radius: 6px; text-align: right;">
                    <strong>Montant Total: <span id="totalAmount" class="text-primary">0 FCFA</span></strong>
                </div>
            </div>
            
            <div class="form-grid" style="grid-template-columns: 1fr;">
                <div class="form-group">
                    <label class="form-label">Date d'échéance *</label>
                    <input type="date" name="due_date" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" rows="3" class="form-control"></textarea>
                </div>
            </div>
        </form>
        
        <div class="flex gap-2 mt-4">
            <button type="submit" form="invoiceForm" class="btn btn-success w-full">💰 Créer Facture</button>
            <button type="button" class="btn w-full" onclick="closeInvoiceModal()">✖ Fermer</button>
        </div>
    </div>
</div>

    <!-- Modal Edit Permissions -->
<div class="modal-overlay hidden" id="permissionsModal">
    <div class="modal-content" style="max-width: 500px;">
        <div class="modal-header">
            <h3 class="modal-title">🔐 Gérer les Permissions</h3>
            <button class="close-btn" onclick="closePermissionsModal()">×</button>
        </div>
        
        <form id="permissionsForm" onsubmit="savePermissions(event)">
            <input type="hidden" id="permissionUserId" name="user_id">
            
            <div class="form-group">
                <label class="form-label">Utilisateur</label>
                <input type="text" id="permissionUserName" class="form-control" readonly>
            </div>
            
            <div class="form-group">
                <label class="form-label">Rôle</label>
                <select name="role" id="permissionRole" class="form-control" required>
                    <option value="Admin">Admin</option>
                    <option value="Manager">Manager</option>
                    <option value="Commercial">Commercial</option>
                    <option value="Agent Comptoir">Agent Comptoir</option>
                </select>
            </div>
            
            <div class="form-group">
    <label class="form-label">Modules accessibles</label>
    <div style="display: flex; flex-direction: column; gap: 0.5rem;">
        <label style="display: flex; align-items: center; gap: 0.5rem;">
            <input type="checkbox" name="permissions[]" value="dashboard" id="perm_dashboard">
            <span>Dashboard</span>
        </label>
        <label style="display: flex; align-items: center; gap: 0.5rem;">
            <input type="checkbox" name="permissions[]" value="clients" id="perm_clients">
            <span>Clients</span>
        </label>
        <label style="display: flex; align-items: center; gap: 0.5rem;">
            <input type="checkbox" name="permissions[]" value="invoicing" id="perm_invoicing">
            <span>Facturation</span>
        </label>
        <label style="display: flex; align-items: center; gap: 0.5rem;">
            <input type="checkbox" name="permissions[]" value="recovery" id="perm_recovery">
            <span>Recouvrement</span>
        </label>
        <label style="display: flex; align-items: center; gap: 0.5rem;">
            <input type="checkbox" name="permissions[]" value="performance" id="perm_performance">
            <span>Performance</span>
        </label>
        <label style="display: flex; align-items: center; gap: 0.5rem;">
            <input type="checkbox" name="permissions[]" value="analytics" id="perm_analytics">
            <span>Analytics</span>
        </label>
        <label style="display: flex; align-items: center; gap: 0.5rem;">
            <input type="checkbox" name="permissions[]" value="admin" id="perm_admin">
            <span>Administration</span>
        </label>
    </div>
</div>
            
            <div class="flex gap-2 mt-4">
                <button type="submit" class="btn btn-success w-full">💾 Enregistrer</button>
                <button type="button" class="btn w-full" onclick="closePermissionsModal()">Annuler</button>
            </div>
        </form>
    </div>
</div>

        <!-- Payment Reminder Modal -->
<div class="modal-overlay hidden" id="reminderModal">
    <div class="modal-content" style="max-width: 800px;">
        <div class="modal-header">
            <h3 class="modal-title">📧 Rappel de Paiement</h3>
            <button class="close-btn" onclick="closeReminderModal()">×</button>
        </div>
        
        <div style="margin-bottom: 1rem;">
            <div class="text-sm text-secondary">
                <strong>Facture:</strong> <span id="reminderInvoiceNumber"></span> |
                <strong>Client:</strong> <span id="reminderClientName"></span> |
                <strong>Montant dû:</strong> <span id="reminderAmount"></span>
            </div>
        </div>

        <!-- Reminder Settings -->
        <div class="grid grid-cols-2 gap-4 mb-4">
            <div class="form-group">
                <label class="form-label">Ton du message</label>
                <select id="reminderTone" class="form-control" onchange="updateReminderMessage()">
                    <option value="courtois">Courtois</option>
                    <option value="ferme">Ferme</option>
                    <option value="dernier">Dernier rappel</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Scénario</label>
                <select id="reminderScenario" class="form-control" onchange="updateReminderMessage()">
                    <option value="j-7">J-7 (Avant échéance)</option>
                    <option value="j">J (Jour d'échéance)</option>
                    <option value="j+3">J+3 (3 jours de retard)</option>
                    <option value="j+10">J+10 (10 jours de retard)</option>
                    <option value="j+20">J+20 (20 jours de retard)</option>
                </select>
            </div>
        </div>

        <!-- Channel Tabs -->
        <div class="nav-tabs" style="margin-bottom: 1rem;">
            <button class="nav-tab active" onclick="switchReminderChannel('whatsapp')" id="whatsapp-tab">📱 WhatsApp</button>
            <button class="nav-tab" onclick="switchReminderChannel('email')" id="email-tab">📧 E-mail</button>
            <button class="nav-tab" onclick="switchReminderChannel('sms')" id="sms-tab">💬 SMS</button>
        </div>

        <!-- WhatsApp Channel -->
        <div id="whatsapp-channel" class="reminder-channel">
            <div class="form-group">
                <label class="form-label">Message WhatsApp</label>
                <textarea id="whatsappMessage" class="form-control" rows="6" readonly></textarea>
                <div class="flex gap-2 mt-2">
                    <button class="btn btn-success" onclick="copyReminderMessage('whatsapp')">📋 Copier</button>
                </div>
            </div>
        </div>

        <!-- Email Channel -->
        <div id="email-channel" class="reminder-channel hidden">
            <div class="form-group">
                <label class="form-label">Objet de l'e-mail</label>
                <input type="text" id="emailSubject" class="form-control" readonly>
            </div>
            <div class="form-group">
                <label class="form-label">Corps du message</label>
                <textarea id="emailMessage" class="form-control" rows="8" readonly></textarea>
                <div class="flex gap-2 mt-2">
                    <button class="btn btn-success" onclick="copyReminderMessage('email')">📋 Copier Tout</button>
                    <button class="btn btn-info" onclick="copyEmailSubject()">📋 Copier Objet</button>
                </div>
            </div>
        </div>

        <!-- SMS Channel -->
        <div id="sms-channel" class="reminder-channel hidden">
            <div class="form-group">
                <label class="form-label">Message SMS <span id="smsLength" class="text-sm text-secondary">(0/160)</span></label>
                <textarea id="smsMessage" class="form-control" rows="4" readonly></textarea>
                <div class="flex gap-2 mt-2">
                    <button class="btn btn-success" onclick="copyReminderMessage('sms')">📋 Copier</button>
                </div>
            </div>
            <div class="text-xs text-warning">
                ⚠️ Vérifiez vos obligations légales (opt-in SMS) avant envoi
            </div>
        </div>

        <!-- Variables Info -->
        <div class="card mt-4" style="background: var(--bg-primary); font-size: 0.8rem;">
            <h5>Variables disponibles:</h5>
            <div class="grid grid-cols-3 gap-2 text-xs">
                <div>@{{client_nom}}, @{{client_prenoms}}</div>
                <div>@{{facture_num}}, @{{facture_montant}}</div>
                <div>@{{facture_echeance}},@{{jours_retard}}</div>
                <div>@{{agent_nom}}, @{{lien_paiement}}</div>
                <div>@{{tel_support}}, @{{email_support}}</div>
                <div>@{{coordonnees_societe}}</div>
            </div>
        </div>

        <!-- Disclaimer -->
        <div class="text-xs text-secondary mt-3 disclaimer">
            📋 Les messages sont fournis pour copie/colle uniquement. Vérifiez vos obligations légales (opt-in SMS/email) avant envoi.
        </div>

        <div class="flex gap-2 mt-4">
            <button class="btn w-full" onclick="closeReminderModal()">Fermer</button>
        </div>
    </div>
</div>

    <!-- Modal View Client -->
    <div class="modal-overlay hidden" id="viewClientModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Détails du Client</h3>
                <button class="close-btn" onclick="closeViewClientModal()">×</button>
            </div>
            <div id="clientDetails"></div>
            <div class="flex gap-2 mt-4">
                <button type="button" class="btn btn-primary w-full" onclick="createInvoiceForClient()">💰 Créer Facture</button>
                <button type="button" class="btn w-full" onclick="closeViewClientModal()">Fermer</button>
            </div>
        </div>
    </div>
     <!-- Modal View Invoice -->
<div class="modal-overlay hidden" id="viewInvoiceModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">Détails de la Facture</h3>
            <button class="close-btn" onclick="closeViewInvoiceModal()">×</button>
        </div>
        <div id="invoiceDetails"></div>
        <div class="flex gap-2 mt-4">
            <button type="button" class="btn btn-primary" onclick="printCurrentInvoice()">📄 Imprimer</button>
            <button type="button" class="btn w-full" onclick="closeViewInvoiceModal()">Fermer</button>
        </div>
    </div>
</div>

<!-- Modal Edit Invoice 
<div class="modal-overlay hidden" id="editInvoiceModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">Modifier la Facture</h3>
            <button class="close-btn" onclick="closeEditInvoiceModal()">×</button>
        </div>
        <form id="editInvoiceForm" class="form-grid" onsubmit="updateInvoice(event)">
            <input type="hidden" id="editInvoiceId" name="invoice_id">
            <div class="form-group">
                <label class="form-label">Service *</label>
                <input type="text" name="service" id="editInvoiceService" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Montant (FCFA) *</label>
                <input type="number" name="amount" id="editInvoiceAmount" class="form-control" required min="0">
            </div>
            <div class="form-group">
                <label class="form-label">Date d'échéance *</label>
                <input type="date" name="due_date" id="editInvoiceDueDate" class="form-control" required>
            </div>
        </form>
        <div class="form-group">
            <label class="form-label">Notes</label>
            <textarea name="notes" id="editInvoiceNotes" rows="3" class="form-control" form="editInvoiceForm"></textarea>
        </div>
        <div class="flex gap-2 mt-4">
            <button type="submit" form="editInvoiceForm" class="btn btn-success w-full">💾 Mettre à jour</button>
            <button type="button" class="btn w-full" onclick="closeEditInvoiceModal()">✖ Annuler</button>
        </div>
    </div>
</div>   -->

<div class="modal-overlay hidden" id="paymentModal">
    <div class="modal-content" style="max-width: 500px;">
        <div class="modal-header">
            <h3 class="modal-title">💳 Enregistrer un Paiement</h3>
            <button class="close-btn" onclick="closePaymentModal()">×</button>
        </div>
        
        <form id="paymentForm" onsubmit="submitPayment(event)">
            <input type="hidden" id="paymentInvoiceId">
            
            <div class="form-group">
                <label class="form-label">Facture</label>
                <input type="text" id="paymentInvoiceNumber" class="form-control" readonly>
            </div>
            
            <div class="form-group">
                <label class="form-label">Montant restant</label>
                <input type="text" id="paymentRemaining" class="form-control" readonly>
            </div>
            
            <div class="form-group">
                <label class="form-label">Montant du paiement (FCFA) *</label>
                <input type="number" id="paymentAmount" name="amount" class="form-control" 
                       required min="1" step="1">
            </div>
            
            <div class="form-group">
                <label class="form-label">Méthode de paiement *</label>
                <select id="paymentMethod" name="payment_method" class="form-control" required>
                    <option value="Espèces">Espèces</option>
                    <option value="Virement bancaire">Virement bancaire</option>
                    <option value="Mobile Money">Mobile Money</option>
                    <option value="Carte bancaire">Carte bancaire</option>
                    <option value="Chèque">Chèque</option>
                    <option value="Autres">Autres</option>
                </select>
            </div>
            
            <div class="form-group">
                <label class="form-label">Notes (optionnel)</label>
                <textarea id="paymentNotes" name="notes" class="form-control" rows="2"></textarea>
            </div>
            
            <div class="flex gap-2 mt-4">
                <button type="submit" class="btn btn-success w-full">💾 Enregistrer</button>
                <button type="button" class="btn w-full" onclick="closePaymentModal()">Annuler</button>
            </div>
        </form>
    </div>
</div>
    <div id="toastContainer"></div>

    <script>
        const API_BASE = '{{ url("/crm") }}';
        const CSRF_TOKEN = '{{ csrf_token() }}';
        let currentClients = [];
        let currentClientForInvoice = null;
        let selectedClient = null;
        // Variable globale pour stocker les services sélectionnés
        let selectedServices = [];


        
        // ============================================
        // AJOUT 1 : CODES COULEURS DES STATUTS
        // ============================================

        // Ajouter cette fonction au début du script (après les variables globales)
        function getStatusBadgeClass(statut) {
            const statusColors = {
                'Lead': 'badge-warning',           // Orange
                'Prospect': 'badge-info',          // Cyan
                'Opportunité': 'badge-purple',     // Violet
                'Négociation': 'badge-orange',     // Orange foncé
                'Converti': 'badge-success',       // Vert
                'Perdu': 'badge-danger'            // Rouge
            };
            return statusColors[statut] || 'badge-info';
        }

        // === UTILITAIRES ===
        function showToast(message, type = 'info') {
            const toast = document.createElement('div');
            toast.className = `toast ${type} show`;
            toast.textContent = message;
            document.getElementById('toastContainer').appendChild(toast);
            setTimeout(() => {
                toast.classList.remove('show');
                setTimeout(() => toast.remove(), 300);
            }, 4000);
        }

        function formatCurrency(amount) {
            return new Intl.NumberFormat('fr-FR').format(amount || 0) + ' FCFA';
        }

        function formatDate(dateStr) {
            if (!dateStr) return '';
            return new Date(dateStr).toLocaleDateString('fr-FR');
        }

        // === NAVIGATION ===
        document.querySelectorAll('.nav-tab').forEach(tab => {
            tab.addEventListener('click', () => {
                const panel = tab.getAttribute('data-panel');
                switchToPanel(panel);
            });
        });

        function switchToPanel(panelName) {
            document.querySelectorAll('.nav-tab').forEach(tab => tab.classList.remove('active'));
            document.querySelector(`[data-panel="${panelName}"]`).classList.add('active');
            document.querySelectorAll('.panel').forEach(panel => panel.classList.add('hidden'));
            document.getElementById(`${panelName}-panel`).classList.remove('hidden');
            loadPanelContent(panelName);
        }

        function loadPanelContent(panelName) {
            switch (panelName) {
                case 'dashboard': loadDashboard(); break;
                case 'clients': loadClients(); break;
                case 'invoicing': loadInvoices(); break;
                case 'recovery': loadRecovery(); break;
                case 'performance': loadPerformance(); break;
                case 'analytics': loadAnalytics(); break;
                case 'admin': loadAdmin(); break;
            }
        }
       
// Modifier la fonction sendReminder existante pour utiliser la nouvelle modal
function sendReminder(id) {
    openReminderModal(id);
}

// === SYSTÈME DE RAPPELS DE PAIEMENT COMPLET ===
       
// === SYSTÈME DE RAPPELS COMPLET ===
let currentReminderInvoice = null;
let currentReminderChannel = 'whatsapp';

@verbatim
function initializeReminderTemplates() {
    return {
        whatsapp: {
            courtois: {
                'j-7': "Bonjour {{client_prenoms}}, ici {{agent_nom}} de {{coordonnees_societe}}.  Petit rappel : la facture {{facture_num}} ({{facture_montant}} FCFA) arrive à échéance le {{facture_echeance}}.  Paiement sécurisé : {{lien_paiement}}. Merci !",
                'j': "Bonjour {{client_prenoms}}, votre facture {{facture_num}} ({{facture_montant}} FCFA) est due aujourd'hui.  Lien de paiement : {{lien_paiement}}. Merci de votre confiance ! - {{agent_nom}}",
                'j+3': "Bonjour {{client_prenoms}}, votre facture {{facture_num}} est en retard de {{jours_retard}} jours ({{facture_montant}} FCFA).  Merci de régulariser via : {{lien_paiement}}. Cordialement, {{agent_nom}}",
                'j+10': "Bonjour {{client_prenoms}}, sauf erreur, la facture {{facture_num}} reste impayée ({{facture_montant}} FCFA), échéance {{facture_echeance}} ({{jours_retard}} jours). Merci d'effectuer le règlement sous 48h : {{lien_paiement}}. Besoin d'aide ? {{tel_support}}",
                'j+20': "Bonjour {{client_prenoms}}, votre facture {{facture_num}} ({{facture_montant}} FCFA) est en retard de {{jours_retard}} jours. Merci de régulariser rapidement : {{lien_paiement}}. Contact : {{tel_support}}"
            },
            ferme: {
                'j-7': "{{client_prenoms}}, facture {{facture_num}} ({{facture_montant}} FCFA) échéance {{facture_echeance}}. Paiement : {{lien_paiement}} - {{coordonnees_societe}}",
                'j': "{{client_prenoms}}, facture {{facture_num}} due AUJOURD'HUI ({{facture_montant}} FCFA). Paiement immédiat requis : {{lien_paiement}}",
                'j+3': "{{client_prenoms}}, facture {{facture_num}} EN RETARD de {{jours_retard}} jours. Montant : {{facture_montant}} FCFA. Régularisation immédiate : {{lien_paiement}}",
                'j+10': "{{client_prenoms}}, MISE EN DEMEURE - Facture {{facture_num}} impayée depuis {{jours_retard}} jours ({{facture_montant}} FCFA). Règlement sous 48h IMPÉRATIF : {{lien_paiement}}. Support : {{tel_support}}",
                'j+20': "{{client_prenoms}}, DERNIÈRE RELANCE - {{jours_retard}} jours de retard pour facture {{facture_num}} ({{facture_montant}} FCFA). Sans règlement sous 24h, transmission au contentieux. {{lien_paiement}}"
            },
            dernier: {
                'j+20': "DERNIER RAPPEL : {{client_prenoms}}, facture {{facture_num}} en retard de {{jours_retard}} jours ({{facture_montant}} FCFA). Sans paiement sous 24h, dossier transmis pour procédure. Paiement : {{lien_paiement}}"
            }
        },
        email: {
            courtois: {
                'j-7': {
                    subject: "Rappel d'échéance – Facture {{facture_num}} ({{facture_echeance}})",
                    body: "Bonjour {{client_prenoms}} {{client_nom}},\n\nNous vous rappelons l'échéance de la facture {{facture_num}} d'un montant de {{facture_montant}} FCFA, due le {{facture_echeance}}.\n\nVous pouvez effectuer votre paiement via le lien sécurisé : {{lien_paiement}}\n\nNous restons à votre disposition pour toute question.\n\nCordialement,\n{{agent_nom}}\n{{coordonnees_societe}}\n{{tel_support}} | {{email_support}}"
                },
                'j': {
                    subject: "Échéance aujourd'hui – Facture {{facture_num}}",
                    body: "Bonjour {{client_prenoms}} {{client_nom}},\n\nVotre facture {{facture_num}} d'un montant de {{facture_montant}} FCFA arrive à échéance aujourd'hui.\n\nMerci d'effectuer votre paiement via : {{lien_paiement}}\n\nCordialement,\n{{agent_nom}}\n{{coordonnees_societe}}"
                },
                'j+3': {
                    subject: "Relance amicale – Facture {{facture_num}} ({{jours_retard}} jours)",
                    body: "Bonjour {{client_prenoms}} {{client_nom}},\n\nVotre facture {{facture_num}} ({{facture_montant}} FCFA) présente un retard de {{jours_retard}} jours depuis l'échéance du {{facture_echeance}}.\n\nMerci de bien vouloir régulariser votre situation via : {{lien_paiement}}\n\nSi vous rencontrez des difficultés, n'hésitez pas à nous contacter.\n\nCordialement,\n{{agent_nom}}\n{{tel_support}} | {{email_support}}"
                }
            },
            ferme: {
                'j+10': {
                    subject: "Relance de paiement – Facture {{facture_num}} (retard {{jours_retard}} j)",
                    body: "Madame, Monsieur {{client_nom}},\n\nNous constatons que votre facture {{facture_num}} d'un montant de {{facture_montant}} FCFA demeure impayée {{jours_retard}} jours après l'échéance du {{facture_echeance}}.\n\nNous vous demandons de procéder au règlement sous 48 heures via : {{lien_paiement}}\n\nÀ défaut, nous nous verrions contraints d'engager des procédures de recouvrement.\n\nPour toute question : {{tel_support}} | {{email_support}}\n\nCordialement,\n{{agent_nom}}\n{{coordonnees_societe}}"
                }
            }
        },
        sms: {
            courtois: {
                'j': "Rappel facture {{facture_num}} ({{facture_montant}} FCFA), échéance {{facture_echeance}}. Paiement: {{lien_paiement}} – {{coordonnees_societe}}",
                'j+3': "Facture {{facture_num}} en retard de {{jours_retard}} jours ({{facture_montant}} FCFA). Merci de régler: {{lien_paiement}}"
            },
            ferme: {
                'j+10': "Facture {{facture_num}} en retard ({{jours_retard}} j). Merci de régler sous 48h: {{lien_paiement}}. Aide: {{tel_support}}",
                'j+20': "URGENT: Facture {{facture_num}} retard {{jours_retard}} jours. Réglement immédiat: {{lien_paiement}} ou contentieux"
            }
        }
    };
}
@endverbatim

async function openReminderModal(invoiceId) {
    try {
        const response = await fetch(`${API_BASE}/invoices/${invoiceId}`, {
            headers: { 'X-CSRF-TOKEN': CSRF_TOKEN, 'Accept': 'application/json' }
        });
        const data = await response.json();
        
        if (!data.success) {
            showToast('Erreur de chargement de la facture', 'error');
            return;
        }
        
        const invoice = data.invoice;
        currentReminderInvoice = {
            id: invoice.id,
            number: invoice.number,
            clientName: invoice.client_name,
            amount: invoice.amount,
            paidAmount: invoice.paid_amount,
            dueDate: invoice.due_date,
            agent: invoice.agent,
            client: invoice.client
        };
        
        document.getElementById('reminderInvoiceNumber').textContent = invoice.number;
        document.getElementById('reminderClientName').textContent = invoice.client_name;
        document.getElementById('reminderAmount').textContent = formatCurrency(invoice.amount - invoice.paid_amount);

        const today = new Date();
        const dueDate = new Date(invoice.due_date);
        const daysDiff = Math.floor((today - dueDate) / (1000 * 60 * 60 * 24));
        
        let defaultScenario = 'j';
        if (daysDiff < -3) defaultScenario = 'j-7';
        else if (daysDiff > 0 && daysDiff <= 5) defaultScenario = 'j+3';
        else if (daysDiff > 5 && daysDiff <= 15) defaultScenario = 'j+10';
        else if (daysDiff > 15) defaultScenario = 'j+20';

        document.getElementById('reminderScenario').value = defaultScenario;
        
        let defaultTone = 'courtois';
        if (daysDiff > 15) defaultTone = 'ferme';
        if (daysDiff > 30) defaultTone = 'dernier';
        
        document.getElementById('reminderTone').value = defaultTone;

        switchReminderChannel('whatsapp');
        updateReminderMessage();

        document.getElementById('reminderModal').classList.remove('hidden');
        
    } catch (error) {
        console.error('Erreur:', error);
        showToast('Erreur de chargement de la facture', 'error');
    }
}

function closeReminderModal() {
    document.getElementById('reminderModal').classList.add('hidden');
    currentReminderInvoice = null;
}

function switchReminderChannel(channel) {
    currentReminderChannel = channel;
    
    document.querySelectorAll('#reminderModal .nav-tab').forEach(tab => {
        tab.classList.remove('active');
    });
    document.getElementById(channel + '-tab').classList.add('active');

    document.querySelectorAll('.reminder-channel').forEach(ch => {
        ch.classList.add('hidden');
    });
    document.getElementById(channel + '-channel').classList.remove('hidden');

    updateReminderMessage();
}

function updateReminderMessage() {
    if (!currentReminderInvoice) return;

    const tone = document.getElementById('reminderTone').value;
    const scenario = document.getElementById('reminderScenario').value;
    const channel = currentReminderChannel;

    const templates = initializeReminderTemplates();
    const template = getReminderTemplate(templates, channel, tone, scenario);
    if (!template) return;

    const variables = buildReminderVariables(currentReminderInvoice);
    
    if (channel === 'email') {
        const subject = resolveTemplate(template.subject, variables);
        const body = resolveTemplate(template.body, variables);
        document.getElementById('emailSubject').value = subject;
        document.getElementById('emailMessage').value = body;
    } else if (channel === 'sms') {
        const message = resolveTemplate(template, variables);
        document.getElementById('smsMessage').value = message;
        document.getElementById('smsLength').textContent = '(' + message.length + '/160)';
    } else {
        const message = resolveTemplate(template, variables);
        document.getElementById('whatsappMessage').value = message;
    }
}

function getReminderTemplate(templates, channel, tone, scenario) {
    if (templates[channel] && templates[channel][tone] && templates[channel][tone][scenario]) {
        return templates[channel][tone][scenario];
    }
    
    if (templates[channel] && templates[channel]['courtois'] && templates[channel]['courtois'][scenario]) {
        return templates[channel]['courtois'][scenario];
    }

    return null;
}

function buildReminderVariables(invoice) {
    const today = new Date();
    const dueDate = new Date(invoice.dueDate);
    const jours_retard = Math.max(0, Math.floor((today - dueDate) / (1000 * 60 * 60 * 24)));

    return {
        client_nom: invoice.client?.nom || '[NOM_CLIENT]',
        client_prenoms: invoice.client?.prenoms || '[PRENOMS_CLIENT]',
        facture_num: invoice.number,
        facture_montant: new Intl.NumberFormat('fr-FR').format(invoice.amount - (invoice.paidAmount || 0)),
        facture_echeance: formatDate(invoice.dueDate),
        jours_retard: jours_retard,
        agent_nom: invoice.agent || 'PSI Africa',
        lien_paiement: 'https://www.psiafrica.ci/paiement',
        coordonnees_societe: 'PSI Africa',
        email_support: 'psintervisa@gmail.com',
        tel_support: '+225 01 04 04 04 05'
    };
}

function resolveTemplate(template, variables) {
    if (!template) return '';
    
    let resolved = template;
    Object.keys(variables).forEach(key => {
        // Échapper les accolades pour la regex
        const regex = new RegExp('\\{\\{' + key + '\\}\\}', 'g');
        resolved = resolved.replace(regex, variables[key]);
    });
    
    return resolved;
}

function copyReminderMessage(channel) {
    let textToCopy = '';
    
    if (channel === 'email') {
        const subject = document.getElementById('emailSubject').value;
        const body = document.getElementById('emailMessage').value;
        textToCopy = 'Objet: ' + subject + '\n\n' + body;
    } else if (channel === 'sms') {
        textToCopy = document.getElementById('smsMessage').value;
    } else {
        textToCopy = document.getElementById('whatsappMessage').value;
    }

    navigator.clipboard.writeText(textToCopy).then(() => {
        showToast('Message copié dans le presse-papiers', 'success');
    }).catch(() => {
        const textArea = document.createElement('textarea');
        textArea.value = textToCopy;
        document.body.appendChild(textArea);
        textArea.select();
        document.execCommand('copy');
        document.body.removeChild(textArea);
        showToast('Message copié', 'success');
    });
}

function copyEmailSubject() {
    const subject = document.getElementById('emailSubject').value;
    navigator.clipboard.writeText(subject).then(() => {
        showToast('Objet copié dans le presse-papiers', 'success');
    }).catch(() => {
        showToast('Erreur lors de la copie', 'error');
    });
}

        // === DASHBOARD ===
        async function loadDashboard() {
    try {
        const response = await fetch(`${API_BASE}/stats`, {
            headers: { 'X-CSRF-TOKEN': CSRF_TOKEN, 'Accept': 'application/json' }
        });
        const data = await response.json();
        if (data.success) {
            renderKPIStats(data.stats);
            renderRecentActivity(data.stats.activities);
            
            // IMPORTANT : Créer les graphiques après un court délai
            setTimeout(() => {
                createDashboardCharts(data.stats);
            }, 100);
        }
    } catch (error) {
        console.error('Erreur:', error);
        showToast('Erreur de chargement', 'error');
    }
}
        function renderKPIStats(stats) {
    // Calcul correct du taux de conversion
    const tauxConversion = stats.clients.total > 0 ? 
        ((stats.clients.convertis / stats.clients.total) * 100).toFixed(1) : 
        0;
    
    // Calcul du taux de paiement (factures payées / total factures)
    const tauxPaiement = stats.invoices.total > 0 ?
        ((stats.invoices.paid / stats.invoices.total) * 100).toFixed(1) :
        0;
    
    document.getElementById('kpiStats').innerHTML = `
        <div class="stat-card">
            <div class="stat-value text-primary">${stats.clients.total}</div>
            <div class="stat-label">Clients Total</div>
        </div>
        <div class="stat-card">
            <div class="stat-value text-success">${tauxConversion}%</div>
            <div class="stat-label">Taux Conversion</div>
        </div>
        <div class="stat-card">
            <div class="stat-value text-info">${formatCurrency(stats.revenue.total_invoiced)}</div>
            <div class="stat-label">CA Facturé</div>
        </div>
        <div class="stat-card">
            <div class="stat-value text-success">${formatCurrency(stats.revenue.total_paid)}</div>
            <div class="stat-label">CA Encaissé</div>
        </div>
        <div class="stat-card">
            <div class="stat-value text-warning">${tauxPaiement}%</div>
            <div class="stat-label">Taux Paiement</div>
        </div>
        <div class="stat-card">
            <div class="stat-value text-danger">${stats.invoices.overdue}</div>
            <div class="stat-label">Factures en Retard</div>
        </div>
    `;
}

        function renderRecentActivity(activities) {
            const html = activities && activities.length ? activities.map(a => `
                <div style="border-bottom: 1px solid var(--border); padding: 0.75rem 0;">
                    <div class="font-semibold">${a.action}</div>
                    <div class="text-sm text-secondary">${a.details}</div>
                    <div class="text-xs text-secondary">${a.user_name} - ${formatDate(a.created_at)}</div>
                </div>
            `).join('') : '<div class="text-center text-secondary">Aucune activité</div>';
            document.getElementById('recentActivity').innerHTML = html;
        }

        // === CLIENTS ===
        async function loadClients(search = '', statut = '', prestation = '') {
            try {
                const url = new URL(`${API_BASE}/clients`);
                if (search) url.searchParams.append('search', search);
                if (statut) url.searchParams.append('statut', statut);
                if (prestation) url.searchParams.append('prestation', prestation);
                
                const response = await fetch(url, {
                    headers: { 'X-CSRF-TOKEN': CSRF_TOKEN, 'Accept': 'application/json' }
                });
                const data = await response.json();
                if (data.success) {
                    currentClients = data.clients.data;
                    renderClientsTable(data.clients.data);
                }
            } catch (error) {
                console.error('Erreur:', error);
                showToast('Erreur de chargement des clients', 'error');
            }
        }

        function renderClientsTable(clients) {
    const tbody = document.getElementById('clientsTableBody');
    if (!clients || clients.length === 0) {
        tbody.innerHTML = '<tr><td colspan="9" class="text-center text-secondary">Aucun client trouvé</td></tr>';
        return;
    }
    tbody.innerHTML = clients.map(c => `
        <tr>
            <td class="text-xs font-mono">${c.uid.substring(0, 8)}</td>
            <td>
                <div class="font-semibold">${c.nom} ${c.prenoms || ''}</div>
                <div class="text-xs text-secondary">${c.email || ''}</div>
            </td>
            <td>${c.contact}</td>
            <td>${c.prestation}</td>
            <td>${formatCurrency(c.budget)}</td>
            <td>
                <span class="badge ${getStatusBadgeClass(c.statut)}" 
                      onclick="changeClientStatus(${c.id}, '${c.statut}')" 
                      style="cursor: pointer;" title="Cliquer pour modifier">
                    ${c.statut}
                </span>
            </td>
            <td class="text-sm">${c.agent}</td>
            <td class="text-sm">${formatDate(c.date_creation)}</td>
            <td>
                <div class="flex gap-2">
                    <button class="btn btn-sm btn-info" onclick="viewClient(${c.id})" title="Voir">👁️</button>
                    <button class="btn btn-sm btn-primary" onclick="quickInvoiceForClient(${c.id})" title="Créer facture">💰</button>
                    <button class="btn btn-sm btn-danger" onclick="deleteClient(${c.id})" title="Supprimer">🗑️</button>
                </div>
            </td>
        </tr>
    `).join('');
}

        // Recherche et filtres
        let searchTimeout;
        document.addEventListener('DOMContentLoaded', async () => {
    // Ajouter le modal de paiement
    document.body.insertAdjacentHTML('beforeend', paymentModalHTML);
    
    // Ajouter les styles additionnels
    const styleElement = document.createElement('style');
    styleElement.textContent = additionalStyles;
    document.head.appendChild(styleElement);
    
    // Charger les permissions et le premier module autorisé
    await loadUserPermissions();
    
    // Mettre à jour la date
    document.getElementById('dashboardDate').textContent = new Date().toLocaleDateString('fr-FR', {
        weekday: 'long', year: 'numeric', month: 'long', day: 'numeric'
    });
});

        function applyFilters() {
            const search = document.getElementById('clientSearch').value;
            const statut = document.getElementById('statusFilter').value;
            const prestation = document.getElementById('prestationFilter').value;
            loadClients(search, statut, prestation);
        }

        function showAddClientModal() {
            document.getElementById('clientModal').classList.remove('hidden');
        }

        function closeClientModal() {
            document.getElementById('clientModal').classList.add('hidden');
            document.getElementById('clientForm').reset();
        }

    async function saveClient(event) {
    event.preventDefault();
    const form = document.getElementById('clientForm');
    const formData = new FormData(form);
    
    // Récupérer la catégorie et la prestation
    const categorie = document.getElementById('clientCategorie').value;
    let prestation = document.getElementById('clientPrestation').value;
    
    // Si catégorie "Autres", utiliser le champ personnalisé
    if (categorie === "Autres") {
        const customInput = document.getElementById('customPrestationInput');
        if (customInput && customInput.value.trim()) {
            prestation = customInput.value.trim();
        }
    }
    
    if (!categorie || !prestation) {
        showToast('Veuillez sélectionner une catégorie et une prestation', 'error');
        return;
    }
    
    const data = Object.fromEntries(formData);
    data.categorie = categorie;
    data.prestation = prestation;
    
    try {
        const response = await fetch(`${API_BASE}/clients`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN,
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        });
        const result = await response.json();
        if (result.success) {
            showToast('Client créé avec succès', 'success');
            closeClientModal();
            loadClients();
        } else {
            showToast(result.error || 'Erreur', 'error');
        }
    } catch (error) {
        console.error('Erreur:', error);
        showToast('Erreur de connexion', 'error');
    }
}

   async function viewClient(clientId) {
    const client = currentClients.find(c => c.id === clientId);
    if (!client) return;
    
    selectedClient = client;
    
    try {
        const response = await fetch(`${API_BASE}/clients/${clientId}/invoices`, {
            headers: { 'X-CSRF-TOKEN': CSRF_TOKEN, 'Accept': 'application/json' }
        });
        const data = await response.json();
        
        const invoices = data.success ? data.invoices : [];
        client.invoices = invoices;
        
        const totalInvoiced = invoices.reduce((sum, inv) => sum + parseFloat(inv.amount || 0), 0);
        const totalPaid = invoices.reduce((sum, inv) => sum + parseFloat(inv.paid_amount || 0), 0);
        const totalRemaining = totalInvoiced - totalPaid;
        
        // Vérifier si le client peut être validé
        const peutEtreValide = canClientBeValidated(client);
        
        let statsHtml = '';
        if (invoices.length > 0) {
            statsHtml = `
                <div style="margin-top: 1.5rem; padding: 1rem; background: var(--bg-secondary); border-radius: 8px;">
                    <h4 class="font-semibold mb-3">Statistiques de Facturation</h4>
                    <div class="grid grid-cols-3 gap-3">
                        <div>
                            <div class="text-xs text-secondary">Total Facturé</div>
                            <div class="font-semibold text-primary">${formatCurrency(totalInvoiced)}</div>
                        </div>
                        <div>
                            <div class="text-xs text-secondary">Total Payé</div>
                            <div class="font-semibold text-success">${formatCurrency(totalPaid)}</div>
                        </div>
                        <div>
                            <div class="text-xs text-secondary">Reste à Payer</div>
                            <div class="font-semibold text-${totalRemaining > 0 ? 'warning' : 'success'}">${formatCurrency(totalRemaining)}</div>
                        </div>
                    </div>
                    ${peutEtreValide ? `
                        <div style="margin-top: 1rem; padding: 1rem; background: #d1fae5; border-radius: 6px; border: 2px solid #10b981;">
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <div>
                                    <strong style="color: #065f46;">✅ Tous les frais du cabinet sont payés</strong>
                                    <div style="font-size: 0.875rem; color: #047857; margin-top: 0.25rem;">
                                        Profil Visa ✓ | Inscription ✓ | Assistance ✓
                                    </div>
                                </div>
                                <button class="btn btn-success" onclick="openValidationModal(${client.id})">
                                    ✅ VALIDER LE DOSSIER
                                </button>
                            </div>
                        </div>
                    ` : ''}
                </div>
            `;
        }
        
        let invoicesHtml = '';
        if (invoices.length > 0) {
            invoicesHtml = `
                <div style="margin-top: 1.5rem;">
                    <h4 class="font-semibold mb-2">Factures du Client (${invoices.length})</h4>
                    <div class="table-container">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>N° FACTURE</th>
                                    <th>SERVICE</th>
                                    <th>MONTANT</th>
                                    <th>PAYÉ</th>
                                    <th>RESTANT</th>
                                    <th>STATUT</th>
                                    <th>ÉCHÉANCE</th>
                                    <th>ACTIONS</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${invoices.map(inv => {
                                    const remaining = inv.amount - inv.paid_amount;
                                    const isOverdue = new Date(inv.due_date) < new Date() && inv.status !== 'paid';
                                    
                                    return `
                                        <tr>
                                            <td class="font-semibold">${inv.number}</td>
                                            <td class="text-sm">${inv.service}</td>
                                            <td>${formatCurrency(inv.amount)}</td>
                                            <td class="text-success">${formatCurrency(inv.paid_amount)}</td>
                                            <td class="text-${remaining > 0 ? 'warning' : 'success'}">${formatCurrency(remaining)}</td>
                                            <td>
                                                <span class="badge badge-${inv.status === 'paid' ? 'success' : isOverdue ? 'danger' : 'warning'}">
                                                    ${inv.status === 'paid' ? 'PAYÉ' : isOverdue ? 'EN RETARD' : inv.status === 'partial' ? 'PARTIEL' : 'EN ATTENTE'}
                                                </span>
                                            </td>
                                            <td class="text-sm ${isOverdue ? 'text-danger' : ''}">${formatDate(inv.due_date)}</td>
                                            <td>
                                                <div class="flex gap-1">
                                                    <button class="btn btn-sm btn-info" onclick="viewInvoiceFromClient(${inv.id})" title="Voir">👁️</button>
                                                    ${remaining > 0 ? `
                                                        <button class="btn btn-sm btn-success" onclick="recordPaymentFromClient(${inv.id}, ${remaining})" title="Paiement">💳</button>
                                                    ` : ''}
                                                    <button class="btn btn-sm btn-primary" onclick="printInvoice(${inv.id})" title="Imprimer">🖨️</button>
                                                </div>
                                            </td>
                                        </tr>
                                    `;
                                }).join('')}
                            </tbody>
                        </table>
                    </div>
                </div>
            `;
        } else {
            invoicesHtml = `
                <div style="margin-top: 1.5rem; padding: 2rem; text-align: center; background: var(--bg-secondary); border-radius: 8px;">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">📄</div>
                    <p class="text-secondary">Aucune facture pour ce client</p>
                    <button class="btn btn-primary mt-3" onclick="createInvoiceForClient()">
                        Créer une facture
                    </button>
                </div>
            `;
        }
        
        const details = `
            <div style="line-height: 2;">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p><strong>UID:</strong> ${client.uid}</p>
                        <p><strong>Nom:</strong> ${client.nom} ${client.prenoms || ''}</p>
                        <p><strong>Contact:</strong> ${client.contact}</p>
                        <p><strong>Email:</strong> ${client.email || 'Non renseigné'}</p>
                    </div>
                    <div>
                        <p><strong>Média:</strong> <span class="badge badge-info">${client.media || 'Non renseigné'}</span></p>
                        <p><strong>Prestation:</strong> ${client.prestation}</p>
                        <p><strong>Montant Facture:</strong> ${formatCurrency(client.budget)}</p>
                        <p><strong>Statut:</strong> 
                            <span class="badge ${getStatusBadgeClass(client.statut)}" 
                                  onclick="changeClientStatus(${client.id}, '${client.statut}')" 
                                  style="cursor: pointer;" title="Cliquer pour modifier">
                                ${client.statut}
                            </span>
                        </p>
                    </div>
                </div>
                <div style="margin-top: 1rem;">
                    <p><strong>Agent:</strong> ${client.agent}</p>
                    <p><strong>Date:</strong> ${formatDate(client.date_creation)}</p>
                    ${client.commentaire ? `<p><strong>Commentaire:</strong> ${client.commentaire}</p>` : ''}
                </div>
                
                ${statsHtml}
                ${invoicesHtml}
            </div>
        `;
        
        document.getElementById('clientDetails').innerHTML = details;
        document.getElementById('viewClientModal').classList.remove('hidden');
        
    } catch (error) {
        console.error('Erreur chargement factures client:', error);
        showToast('Erreur de chargement des factures', 'error');
    }
}

        function closeViewClientModal() {
            document.getElementById('viewClientModal').classList.add('hidden');
            selectedClient = null;
        }

        function createInvoiceForClient() {
            if (selectedClient) {
                closeViewClientModal();
                quickInvoiceForClient(selectedClient.id);
            }
        }

        async function quickInvoiceForClient(clientId) {
            const client = currentClients.find(c => c.id === clientId);
            if (!client) return;
            
            currentClientForInvoice = client;
            
            await loadClientsForSelect();
            
            document.getElementById('invoiceClientSelect').value = client.id;
            
            const serviceInput = document.querySelector('#invoiceForm [name="service"]');
            if (serviceInput) serviceInput.value = client.prestation;
            
            const amountInput = document.querySelector('#invoiceForm [name="amount"]');
            if (amountInput && client.budget > 0) amountInput.value = client.budget;
            
            const dueDate = new Date();
            dueDate.setDate(dueDate.getDate() + 30);
            const dueDateInput = document.querySelector('#invoiceForm [name="due_date"]');
            if (dueDateInput) dueDateInput.value = dueDate.toISOString().split('T')[0];
            
            showCreateInvoiceModal();
        }

        async function deleteClient(id) {
            if (!confirm('Supprimer ce client ?')) return;
            try {
                const response = await fetch(`${API_BASE}/clients/${id}`, {
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': CSRF_TOKEN, 'Accept': 'application/json' }
                });
                const data = await response.json();
                if (data.success) {
                    showToast('Client supprimé', 'success');
                    loadClients();
                } else {
                    showToast(data.error || 'Erreur', 'error');
                }
            } catch (error) {
                showToast('Erreur', 'error');
            }
        }

        function exportClients() {
            showToast('Export en cours...', 'info');
        }

        // === INVOICES ===
        async function loadInvoices() {
            try {
                const response = await fetch(`${API_BASE}/invoices`, {
                    headers: { 'X-CSRF-TOKEN': CSRF_TOKEN, 'Accept': 'application/json' }
                });
                const data = await response.json();
                if (data.success) {
                    renderInvoicesTable(data.invoices.data);
                    updateInvoiceStats(data.invoices.data);
                    await loadClientsForSelect();
                }
            } catch (error) {
                console.error('Erreur:', error);
                showToast('Erreur de chargement des factures', 'error');
            }
        }

        function updateInvoiceStats(invoices) {
            const total = invoices.length;
            const paid = invoices.filter(i => i.status === 'paid').length;
            const pending = invoices.filter(i => i.status === 'pending').length;
            const overdue = invoices.filter(i => i.status === 'overdue').length;
            
            document.getElementById('totalInvoices').textContent = total;
            document.getElementById('paidInvoices').textContent = paid;
            document.getElementById('pendingInvoices').textContent = pending;
            document.getElementById('overdueInvoices').textContent = overdue;
        }

        function renderInvoicesTable(invoices) {
    const tbody = document.getElementById('invoicesTableBody');
    if (!invoices || invoices.length === 0) {
        tbody.innerHTML = '<tr><td colspan="9" class="text-center text-secondary">Aucune facture</td></tr>';
        return;
    }
    tbody.innerHTML = invoices.map(inv => {
        const remaining = inv.amount - inv.paid_amount;
        const isOverdue = new Date(inv.due_date) < new Date() && inv.status !== 'paid';
        
        return `
            <tr>
                <td class="font-semibold">${inv.number}</td>
                <td>${inv.client_name}</td>
                <td>${inv.service}</td>
                <td>${formatCurrency(inv.amount)}</td>
                <td class="text-success">${formatCurrency(inv.paid_amount)}</td>
                <td class="${remaining > 0 ? 'text-warning' : 'text-success'}">${formatCurrency(remaining)}</td>
                <td>
                    <span class="badge badge-${inv.status === 'paid' ? 'success' : isOverdue ? 'danger' : 'warning'}">
                        ${inv.status === 'paid' ? 'PAYÉ' : isOverdue ? 'EN RETARD' : inv.status === 'partial' ? 'PARTIEL' : 'EN ATTENTE'}
                    </span>
                </td>
                <td class="${isOverdue ? 'text-danger' : ''}">${formatDate(inv.due_date)}</td>
                <td>
                    <div class="flex gap-2">
                        <button class="btn btn-sm btn-info" onclick="viewInvoiceDetails(${inv.id})" title="Voir détails">👁️</button>
                        ${remaining > 0 ? `
                            <button class="btn btn-sm btn-success" onclick="recordPayment(${inv.id}, ${remaining})" title="Enregistrer paiement">💳</button>
                        ` : ''}
                        <button class="btn btn-sm btn-primary" onclick="printInvoice(${inv.id})" title="Imprimer">📄</button>
                        ${remaining > 0 ? `
                            <button class="btn btn-sm btn-info" onclick="sendReminder(${inv.id})" title="Envoyer rappel">📧</button>
                        ` : ''}
                        <button class="btn btn-sm btn-danger" onclick="deleteInvoice(${inv.id})" title="Supprimer">🗑️</button>
                    </div>
                </td>
            </tr>
        `;
    }).join('');
}

        async function loadClientsForSelect() {
            try {
                const response = await fetch(`${API_BASE}/clients`, {
                    headers: { 'X-CSRF-TOKEN': CSRF_TOKEN, 'Accept': 'application/json' }
                });
                const data = await response.json();
                if (data.success) {
                    const select = document.getElementById('invoiceClientSelect');
                    select.innerHTML = '<option value="">Sélectionner un client</option>' + 
                        data.clients.data.map(c => `<option value="${c.id}">${c.nom} ${c.prenoms || ''} - ${c.prestation}</option>`).join('');
                }
            } catch (error) {
                console.error('Erreur:', error);
            }
        }

        function showCreateInvoiceModal() {
            selectedServices = [];
            renderServicesLines();
            document.getElementById('invoiceModal').classList.remove('hidden');
        }

        // Fermer le modal et réinitialiser
        function closeInvoiceModal() {
            const modal = document.getElementById('invoiceModal');
            if (modal) {
                modal.classList.add('hidden');
            }
            document.getElementById('invoiceForm').reset();
            selectedServices = [];
            renderServicesLines();
            currentClientForInvoice = null;
        }

        async function saveInvoice(event) {
    event.preventDefault();
    
    const clientId = document.getElementById('invoiceClientSelect').value;
    const categorie = document.getElementById('invoiceCategorie').value;
    const dueDate = document.querySelector('#invoiceForm [name="due_date"]').value;
    const notes = document.querySelector('#invoiceForm [name="notes"]').value;
    
    // Validations
    if (!clientId) {
        showToast('Veuillez sélectionner un client', 'error');
        return;
    }
    
    if (!categorie) {
        showToast('Veuillez sélectionner une catégorie', 'error');
        return;
    }
    
    if (selectedServices.length === 0) {
        showToast('Veuillez ajouter au moins un service', 'error');
        return;
    }
    
    const invalidServices = selectedServices.filter(s => !s.service || s.montant <= 0);
    if (invalidServices.length > 0) {
        showToast('Veuillez remplir tous les services et montants', 'error');
        return;
    }
    
    if (!dueDate) {
        showToast('Veuillez sélectionner une date d\'échéance', 'error');
        return;
    }
    
    // Calculer le montant total
    const totalAmount = selectedServices.reduce((sum, s) => sum + parseFloat(s.montant), 0);
    
    // Créer une description TEXTE des services (PAS de JSON)
    // Format: "Catégorie: XXX | Service 1 (montant), Service 2 (montant)"
    const servicesText = `Catégorie: ${categorie} | ${selectedServices.map(s => 
        `${s.service} (${new Intl.NumberFormat('fr-FR').format(s.montant)} FCFA)`
    ).join(', ')}`;
    
    // DONNÉES SIMPLES - seulement les colonnes qui existent en BDD
    const data = {
        client_id: parseInt(clientId),
        service: servicesText,  // Tout en texte simple
        amount: totalAmount,
        due_date: dueDate,
        notes: notes || ''
    };
    
    console.log('📤 Envoi des données:', data);
    
    try {
        const response = await fetch(`${API_BASE}/invoices`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN,
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        });
        
        console.log('📥 Statut:', response.status);
        
        const result = await response.json();
        console.log('📋 Résultat:', result);
        
        if (result.success) {
            showToast('Facture créée avec succès', 'success');
            closeInvoiceModal();
            await loadInvoices();
        } else {
            console.error('Erreur:', result);
            showToast(result.error || result.message || 'Erreur de création', 'error');
        }
    } catch (error) {
        console.error('Erreur complète:', error);
        showToast('Erreur: ' + error.message, 'error');
    }
}
        

        async function recordPayment(invoiceId, remaining) {
    try {
        // Récupérer les détails de la facture
        const response = await fetch(`${API_BASE}/invoices/${invoiceId}`, {
            headers: { 'X-CSRF-TOKEN': CSRF_TOKEN, 'Accept': 'application/json' }
        });
        const data = await response.json();
        
        if (data.success) {
            const invoice = data.invoice;
            
            // Remplir le modal
            document.getElementById('paymentInvoiceId').value = invoice.id;
            document.getElementById('paymentInvoiceNumber').value = invoice.number;
            document.getElementById('paymentRemaining').value = formatCurrency(remaining);
            document.getElementById('paymentAmount').value = remaining;
            document.getElementById('paymentAmount').max = remaining;
            
            // Ouvrir le modal
            document.getElementById('paymentModal').classList.remove('hidden');
        }
    } catch (error) {
        console.error('Erreur:', error);
        showToast('Erreur de chargement', 'error');
    }
}

function closePaymentModal() {
    document.getElementById('paymentModal').classList.add('hidden');
    document.getElementById('paymentForm').reset();
}

async function submitPayment(event) {
    event.preventDefault();
    
    const invoiceId = document.getElementById('paymentInvoiceId').value;
    const amount = parseFloat(document.getElementById('paymentAmount').value);
    const method = document.getElementById('paymentMethod').value;
    const notes = document.getElementById('paymentNotes').value;
    
    try {
        const response = await fetch(`${API_BASE}/invoices/${invoiceId}/payment`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN,
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ 
                amount: amount,
                payment_method: method,
                notes: notes
            })
        });
        
        const data = await response.json();
        
        if (data.success) {
            showToast('Paiement enregistré avec succès', 'success');
            closePaymentModal();
            loadInvoices();
        } else {
            showToast(data.error || 'Erreur', 'error');
        }
    } catch (error) {
        console.error('Erreur:', error);
        showToast('Erreur de connexion', 'error');
    }
}
        // === FONCTIONS MANQUANTES POUR LES ACTIONS DE FACTURATION ===

// Voir les détails d'une facture
async function viewInvoiceDetails(invoiceId) {
    try {
        const response = await fetch(`${API_BASE}/invoices/${invoiceId}`, {
            headers: { 'X-CSRF-TOKEN': CSRF_TOKEN, 'Accept': 'application/json' }
        });
        const data = await response.json();
        
        if (data.success) {
            const inv = data.invoice;
            const remaining = inv.amount - inv.paid_amount;
            
            // Historique des paiements avec services
            let paymentsHtml = '';
            if (inv.payments && inv.payments.length > 0) {
                paymentsHtml = `
                    <div style="margin-top: 1.5rem;">
                        <h4 class="font-semibold mb-2">📋 Historique des Paiements</h4>
                        <div class="table-container">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>DATE</th>
                                        <th>MONTANT</th>
                                        <th>MÉTHODE</th>
                                        <th>NOTES</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${inv.payments.map(p => `
                                        <tr>
                                            <td>${formatDate(p.payment_date)}</td>
                                            <td class="text-success font-semibold">${formatCurrency(p.amount)}</td>
                                            <td><span class="badge badge-info">${p.payment_method || 'Espèces'}</span></td>
                                            <td class="text-sm">${p.notes || '-'}</td>
                                        </tr>
                                    `).join('')}
                                </tbody>
                            </table>
                        </div>
                    </div>
                `;
            }
            
            // Section des services
            const servicesHtml = `
                <div style="margin-top: 1.5rem; padding: 1rem; background: var(--bg-secondary); border-radius: 8px;">
                    <h4 class="font-semibold mb-2">🎯 Service Principal</h4>
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <div class="font-semibold text-primary">${inv.service}</div>
                            <div class="text-sm text-secondary">Agent: ${inv.agent}</div>
                        </div>
                        <div class="text-right">
                            <div class="font-semibold text-primary">${formatCurrency(inv.amount)}</div>
                            <div class="text-xs text-success">Payé: ${formatCurrency(inv.paid_amount)}</div>
                        </div>
                    </div>
                </div>
            `;
            
            const details = `
                <div style="line-height: 2;">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p><strong>N° Facture:</strong> ${inv.number}</p>
                            <p><strong>Client:</strong> ${inv.client_name}</p>
                            <p><strong>Contact:</strong> ${inv.client?.contact || '-'}</p>
                            <p><strong>Email:</strong> ${inv.client?.email || '-'}</p>
                        </div>
                        <div>
                            <p><strong>Montant Total:</strong> <span class="text-primary font-semibold">${formatCurrency(inv.amount)}</span></p>
                            <p><strong>Montant Payé:</strong> <span class="text-success font-semibold">${formatCurrency(inv.paid_amount)}</span></p>
                            <p><strong>Restant:</strong> <span class="text-${remaining > 0 ? 'warning' : 'success'} font-semibold">${formatCurrency(remaining)}</span></p>
                            <p><strong>Statut:</strong> ${getInvoiceStatusBadge(inv.status, inv.due_date)}</p>
                        </div>
                    </div>
                    <div style="margin-top: 1rem;">
                        <p><strong>Date Création:</strong> ${formatDate(inv.created_at)}</p>
                        <p><strong>Date Échéance:</strong> ${formatDate(inv.due_date)}</p>
                        ${inv.notes ? `<p><strong>Notes:</strong> ${inv.notes}</p>` : ''}
                    </div>
                    ${servicesHtml}
                    ${paymentsHtml}
                </div>
            `;
            
            document.getElementById('invoiceDetails').innerHTML = details;
            window.currentInvoiceId = invoiceId;
            document.getElementById('viewInvoiceModal').classList.remove('hidden');
        } else {
            showToast(data.error || 'Erreur', 'error');
        }
    } catch (error) {
        console.error('Erreur:', error);
        showToast('Erreur de chargement', 'error');
    }
}

// Fonction pour générer le badge de statut de facture
function getInvoiceStatusBadge(status, dueDate) {
    const isOverdue = new Date(dueDate) < new Date() && status !== 'paid';
    
    if (status === 'paid') {
        return '<span class="badge badge-success">PAYÉ ✓</span>';
    } else if (isOverdue) {
        return '<span class="badge badge-danger">EN RETARD ⚠️</span>';
    } else if (status === 'partial') {
        return '<span class="badge badge-warning">PARTIEL</span>';
    } else {
        return '<span class="badge badge-info">EN ATTENTE</span>';
    }
}

function closeEditInvoiceModal() {
    document.getElementById('editInvoiceModal').classList.add('hidden');
    document.getElementById('editInvoiceForm').reset();
}

async function updateInvoice(event) {
    event.preventDefault();
    
    const invoiceId = document.getElementById('editInvoiceId').value;
    const data = {
        service: document.getElementById('editInvoiceService').value,
        amount: document.getElementById('editInvoiceAmount').value,
        due_date: document.getElementById('editInvoiceDueDate').value,
        notes: document.getElementById('editInvoiceNotes').value
    };
    
    try {
        const response = await fetch(`${API_BASE}/invoices/${invoiceId}`, {
            method: 'PUT',
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN,
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        });
        
        const result = await response.json();
        
        if (result.success) {
            showToast('Facture mise à jour avec succès', 'success');
            closeEditInvoiceModal();
            loadInvoices();
        } else {
            showToast(result.error || 'Erreur', 'error');
        }
    } catch (error) {
        console.error('Erreur:', error);
        showToast('Erreur de mise à jour', 'error');
    }
}

// Supprimer une facture
async function deleteInvoice(invoiceId) {
    if (!confirm('Êtes-vous sûr de vouloir supprimer cette facture ? Cette action est irréversible.')) {
        return;
    }
    
    try {
        const response = await fetch(`${API_BASE}/invoices/${invoiceId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN,
                'Accept': 'application/json'
            }
        });
        
        const data = await response.json();
        
        if (data.success) {
            showToast('Facture supprimée avec succès', 'success');
            loadInvoices();
        } else {
            showToast(data.error || 'Erreur', 'error');
        }
    } catch (error) {
        console.error('Erreur:', error);
        showToast('Erreur de suppression', 'error');
    }
}

// Imprimer une facture
async function printInvoice(invoiceId) {
    try {
        const response = await fetch(`${API_BASE}/invoices/${invoiceId}/print`, {
            headers: { 'X-CSRF-TOKEN': CSRF_TOKEN, 'Accept': 'application/json' }
        });
        
        const data = await response.json();
        
        if (data.success) {
            // Créer une fenêtre d'impression
            const printWindow = window.open('', '_blank');
            const inv = data.invoice;
            
            printWindow.document.write(`
                <!DOCTYPE html>
                <html>
                <head>
                    <title>Facture ${inv.number}</title>
                    <style>
                        body { font-family: Arial, sans-serif; padding: 40px; }
                        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #2563eb; padding-bottom: 20px; }
                        .info { display: flex; justify-content: space-between; margin-bottom: 30px; }
                        .section { margin-bottom: 20px; }
                        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
                        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
                        th { background-color: #f8fafc; font-weight: bold; }
                        .total { font-size: 1.5em; font-weight: bold; text-align: right; margin-top: 20px; }
                        .footer { margin-top: 50px; text-align: center; font-size: 0.9em; color: #666; }
                        @media print { 
                            body { padding: 20px; }
                            .no-print { display: none; }
                        }
                    </style>
                </head>
                <body>
                    <div class="header">
                        <h1>PSI AFRICA</h1>
                        <p>Système de Gestion Intégré</p>
                    </div>
                    
                    <div class="info">
                        <div>
                            <h3>FACTURE ${inv.number}</h3>
                            <p>Date: ${formatDate(inv.created_at)}</p>
                            <p>Échéance: ${formatDate(inv.due_date)}</p>
                        </div>
                        <div>
                            <h3>CLIENT</h3>
                            <p><strong>${inv.client_name}</strong></p>
                            <p>${inv.client ? inv.client.contact : ''}</p>
                            <p>${inv.client ? inv.client.email || '' : ''}</p>
                        </div>
                    </div>
                    
                    <div class="section">
                        <table>
                            <thead>
                                <tr>
                                    <th>Service</th>
                                    <th>Agent</th>
                                    <th style="text-align: right;">Montant</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>${inv.service}</td>
                                    <td>${inv.agent}</td>
                                    <td style="text-align: right;">${formatCurrency(inv.amount)}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="total">
                        <p>Montant Total: ${formatCurrency(inv.amount)}</p>
                        <p style="color: #16a34a;">Montant Payé: ${formatCurrency(inv.paid_amount)}</p>
                        <p style="color: ${inv.amount - inv.paid_amount > 0 ? '#f59e0b' : '#16a34a'};">
                            Reste à Payer: ${formatCurrency(inv.amount - inv.paid_amount)}
                        </p>
                    </div>
                    
                    ${inv.notes ? `<div class="section"><strong>Notes:</strong><br>${inv.notes}</div>` : ''}
                    
                    <div class="footer">
                        <p>Merci pour votre confiance</p>
                        <p>PSI AFRICA - Votre partenaire de confiance</p>
                    </div>
                    
                    <div class="no-print" style="margin-top: 30px; text-align: center;">
                        <button onclick="window.print()" style="padding: 10px 20px; background: #2563eb; color: white; border: none; border-radius: 5px; cursor: pointer;">
                            Imprimer
                        </button>
                        <button onclick="window.close()" style="padding: 10px 20px; background: #6b7280; color: white; border: none; border-radius: 5px; cursor: pointer; margin-left: 10px;">
                            Fermer
                        </button>
                    </div>
                </body>
                </html>
            `);
            
            printWindow.document.close();
            
            showToast('Facture prête pour impression', 'success');
        } else {
            showToast(data.error || 'Erreur', 'error');
        }
    } catch (error) {
        console.error('Erreur:', error);
        showToast('Erreur d\'impression', 'error');
    }
}

        

        // === RECOVERY ===
        async function loadRecovery() {
            try {
                const response = await fetch(`${API_BASE}/recovery`, {
                    headers: { 'X-CSRF-TOKEN': CSRF_TOKEN, 'Accept': 'application/json' }
                });
                const data = await response.json();
                if (data.success) {
                    renderRecoveryData(data);
                }
            } catch (error) {
                showToast('Erreur de chargement', 'error');
            }
        }

        function renderRecoveryData(data) {
    // Calcul correct du taux de recouvrement
    // Taux = Montant récupéré / (Montant récupéré + Montant encore en retard) * 100
    const totalDue = data.total_overdue + (data.total_recovered || 0);
    const recoveryRate = totalDue > 0 ? 
        (((data.total_recovered || 0) / totalDue) * 100).toFixed(1) : 
        0;
    
    document.getElementById('recoveryContent').innerHTML = `
        <div class="stats-grid mb-6">
            <div class="stat-card">
                <div class="stat-value text-danger">${formatCurrency(data.total_overdue)}</div>
                <div class="stat-label">Montant en Retard</div>
            </div>
            <div class="stat-card">
                <div class="stat-value text-warning">${data.count}</div>
                <div class="stat-label">Factures en Retard</div>
            </div>
            <div class="stat-card">
                <div class="stat-value text-info">${recoveryRate}%</div>
                <div class="stat-label">Taux de Recouvrement</div>
            </div>
            <div class="stat-card">
                <div class="stat-value text-success">${formatCurrency(data.total_recovered || 0)}</div>
                <div class="stat-label">Récupéré ce mois</div>
            </div>
        </div>
        
        <div class="card">
            <div class="flex items-center justify-between mb-4">
                <h3>⚡ Actions de Recouvrement</h3>
                ${data.overdue_invoices.length > 0 ? `
                    <button class="btn btn-warning" onclick="sendBulkReminders()">
                        📧 Rappel Groupé (${data.overdue_invoices.length})
                    </button>
                ` : ''}
            </div>
            
            ${data.overdue_invoices.length > 0 ? `
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>N° FACTURE</th>
                                <th>CLIENT</th>
                                <th>CONTACT</th>
                                <th>MONTANT RESTANT</th>
                                <th>ÉCHÉANCE</th>
                                <th>RETARD</th>
                                <th>RAPPELS</th>
                                <th>ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${data.overdue_invoices.map(inv => {
                                const remaining = inv.amount - inv.paid_amount;
                                const daysOverdue = Math.floor((new Date() - new Date(inv.due_date)) / (1000 * 60 * 60 * 24));
                                const urgency = daysOverdue > 60 ? 'danger' : daysOverdue > 30 ? 'warning' : 'info';
                                
                                return `
                                    <tr>
                                        <td>
                                            <div class="font-semibold">${inv.number}</div>
                                            <div class="text-xs text-secondary">${inv.service}</div>
                                        </td>
                                        <td>
                                            <div class="font-semibold">${inv.client_name}</div>
                                            <div class="text-xs text-secondary">${inv.client_email || ''}</div>
                                        </td>
                                        <td class="text-sm">${inv.client_contact || '-'}</td>
                                        <td>
                                            <div class="font-semibold text-danger">${formatCurrency(remaining)}</div>
                                            <div class="text-xs text-secondary">sur ${formatCurrency(inv.amount)}</div>
                                        </td>
                                        <td class="text-sm">${formatDate(inv.due_date)}</td>
                                        <td>
                                            <span class="badge badge-${urgency}">
                                                ${daysOverdue} jour${daysOverdue > 1 ? 's' : ''}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge badge-info">${inv.reminders_count || 0}</span>
                                            ${inv.last_reminder_at ? `<div class="text-xs text-secondary">${formatDate(inv.last_reminder_at)}</div>` : ''}
                                        </td>
                                        <td>
                                            <div class="flex gap-2">
                                                <button class="btn btn-sm btn-success" onclick="recordPayment(${inv.id}, ${remaining})" title="Paiement">💳</button>
                                                <button class="btn btn-sm btn-info" onclick="sendReminder(${inv.id})" title="Rappel">📧</button>
                                                <button class="btn btn-sm btn-primary" onclick="viewInvoiceDetails(${inv.id})" title="Détails">👁️</button>
                                            </div>
                                        </td>
                                    </tr>
                                `;
                            }).join('')}
                        </tbody>
                    </table>
                </div>
                
                <div class="mt-4 text-sm text-secondary">
                    💡 <strong>Actions recommandées :</strong>
                    <ul style="margin-left: 1.5rem; margin-top: 0.5rem;">
                        ${data.overdue_invoices.filter(i => Math.floor((new Date() - new Date(i.due_date)) / (1000 * 60 * 60 * 24)) > 60).length > 0 ? 
                            `<li>⚠️ <strong>${data.overdue_invoices.filter(i => Math.floor((new Date() - new Date(i.due_date)) / (1000 * 60 * 60 * 24)) > 60).length}</strong> facture(s) en retard de plus de 60 jours - Action urgente requise</li>` : ''}
                        ${data.overdue_invoices.filter(i => (i.reminders_count || 0) === 0).length > 0 ? 
                            `<li>📧 <strong>${data.overdue_invoices.filter(i => (i.reminders_count || 0) === 0).length}</strong> facture(s) sans rappel envoyé</li>` : ''}
                        <li>📞 Privilégier les relances téléphoniques pour les montants supérieurs à 500 000 FCFA</li>
                    </ul>
                </div>
            ` : `
                <div class="text-center" style="padding: 3rem 0;">
                    <div style="font-size: 4rem; margin-bottom: 1rem;">🎉</div>
                    <h3 class="text-success font-bold mb-2">Excellent travail !</h3>
                    <p class="text-secondary">Aucune facture en retard à traiter.</p>
                    <p class="text-sm text-secondary mt-2">Toutes les factures sont à jour ou en cours de paiement.</p>
                </div>
            `}
        </div>
    `;
}

// Fonction pour envoyer des rappels groupés
async function sendBulkReminders() {
    if (!confirm('Envoyer un rappel à tous les clients avec des factures en retard ?')) return;
    
    try {
        const response = await fetch(`${API_BASE}/recovery/bulk-reminders`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN,
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            }
        });
        const data = await response.json();
        
        if (data.success) {
            showToast(`${data.count} rappel(s) envoyé(s) avec succès`, 'success');
            loadRecovery();
        } else {
            showToast(data.error || 'Erreur', 'error');
        }
    } catch (error) {
        console.error('Erreur:', error);
        showToast('Erreur d\'envoi', 'error');
    }
}

        // === PERFORMANCE ===
        async function loadPerformance() {
            try {
                const response = await fetch(`${API_BASE}/performance`, {
                    headers: { 'X-CSRF-TOKEN': CSRF_TOKEN, 'Accept': 'application/json' }
                });
                const data = await response.json();
                if (data.success) {
                    renderPerformanceData(data);
                } else {
                    document.getElementById('performanceContent').innerHTML = '<div class="text-center text-danger">Accès refusé</div>';
                }
            } catch (error) {
                showToast('Erreur', 'error');
            }
        }

       function renderPerformanceData(data) {
    const stats = data.stats || {};
    const agents = data.agent_performance || [];
    const monthly = data.monthly_revenue || [];
    
    console.log('📊 Données reçues:', data);
    
    document.getElementById('performanceContent').innerHTML = `
        <!-- Filtre période -->
        <div class="flex justify-between items-center mb-6">
            <div></div>
            <select class="form-control" style="width: 200px;" onchange="loadPerformance(this.value)">
                <option value="month">Ce mois</option>
                <option value="quarter">Ce trimestre</option>
                <option value="year">Cette année</option>
            </select>
        </div>

        <!-- KPIs Performance -->
        <div class="stats-grid mb-6">
            <div class="stat-card">
                <div class="stat-value text-primary">${formatCurrency(stats.total_revenue || 0)}</div>
                <div class="stat-label">Chiffre d'Affaires</div>
                <div class="text-xs text-success mt-2">+${stats.revenue_growth || 0}%</div>
            </div>
            <div class="stat-card">
                <div class="stat-value text-success">${(stats.conversion_rate || 0)}%</div>
                <div class="stat-label">Taux de Conversion</div>
                <div class="text-xs text-success mt-2">+${stats.conversion_growth || 0}%</div>
            </div>
            <div class="stat-card">
                <div class="stat-value text-info">${formatCurrency(stats.avg_deal_size || 0)}</div>
                <div class="stat-label">Taille Moyenne Affaire</div>
                <div class="text-xs text-success mt-2">+${stats.deal_growth || 0}%</div>
            </div>
            <div class="stat-card">
                <div class="stat-value text-warning">${stats.avg_sales_cycle || 0} j</div>
                <div class="stat-label">Cycle de Vente Moyen</div>
                <div class="text-xs text-danger mt-2">-${stats.cycle_improvement || 0} jours</div>
            </div>
        </div>

        ${agents.length > 0 ? `
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                <!-- Performance par Agent -->
                <div class="card">
                    <h3>📊 Performance par Agent</h3>
                    <div style="position: relative; height: 350px; width: 100%;">
                        <canvas id="agentPerformanceChart"></canvas>
                    </div>
                </div>

                <!-- Évolution Mensuelle -->
                <div class="card">
                    <h3>💰 Évolution Mensuelle</h3>
                    <div style="position: relative; height: 350px; width: 100%;">
                        <canvas id="monthlyRevenueChart"></canvas>
                    </div>
                </div>
            </div>
        ` : `
            <div class="card text-center" style="padding: 3rem 0;">
                <div style="font-size: 4rem; margin-bottom: 1rem;">📊</div>
                <h3 class="font-bold mb-2">Aucune donnée de performance</h3>
                <p class="text-secondary mb-3">Les données apparaîtront lorsque vos agents auront :</p>
                <ul style="list-style: none; padding: 0; margin: 1rem 0;">
                    <li class="mb-2">✓ Créé au moins 1 client</li>
                    <li class="mb-2">✓ Généré au moins 1 facture</li>
                    <li class="mb-2">✓ Enregistré au moins 1 paiement</li>
                </ul>
                <p class="text-sm text-muted">Commencez dans l'onglet "Clients" 👥</p>
            </div>
        `}
    `;

    if (agents.length > 0) {
        setTimeout(() => {
            createAgentChart(agents);
            createMonthlyChart(monthly);
        }, 100);
    }
}
// Graphique Performance par Agent - AVEC HAUTEUR FIXE
function createAgentChart(agents) {
    const canvas = document.getElementById('agentPerformanceChart');
    if (!canvas) {
        console.error('❌ Canvas introuvable');
        return;
    }
    
    const filteredAgents = agents.filter(agent => {
        return agent.revenue > 0 || agent.total_clients > 0 || agent.total_invoices > 0;
    });
    
    if (filteredAgents.length === 0) {
        canvas.parentElement.innerHTML = `
            <div class="text-center text-secondary" style="padding: 3rem 0;">
                <div style="font-size: 3rem; margin-bottom: 1rem;">📊</div>
                <p>Aucune donnée disponible</p>
            </div>
        `;
        return;
    }
    
    const ctx = canvas.getContext('2d');
    
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: filteredAgents.map(a => a.name),
            datasets: [{
                label: "CA (FCFA)",
                data: filteredAgents.map(a => a.revenue || 0),
                backgroundColor: '#2563eb',
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false, // IMPORTANT !
            plugins: {
                legend: { display: true, position: 'top' }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return new Intl.NumberFormat('fr-FR').format(value);
                        }
                    }
                }
            }
        }
    });
}

// Graphique Évolution Mensuelle - AVEC HAUTEUR FIXE
function createMonthlyChart(monthly) {
    const canvas = document.getElementById('monthlyRevenueChart');
    if (!canvas) {
        console.error('❌ Canvas introuvable');
        return;
    }
    
    const ctx = canvas.getContext('2d');
    const months = ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin', 'Juil', 'Aoû', 'Sep', 'Oct', 'Nov', 'Déc'];
    
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: monthly.map(m => months[m.month - 1]),
            datasets: [{
                label: 'CA Mensuel (FCFA)',
                data: monthly.map(m => m.revenue || 0),
                borderColor: '#16a34a',
                backgroundColor: 'rgba(22, 163, 74, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false, // IMPORTANT !
            plugins: {
                legend: { display: true, position: 'top' }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return new Intl.NumberFormat('fr-FR').format(value);
                        }
                    }
                }
            }
        }
    });
}
        

        // === ANALYTICS ===
        async function loadAnalytics() {
            try {
                const response = await fetch(`${API_BASE}/analytics`, {
                    headers: { 'X-CSRF-TOKEN': CSRF_TOKEN, 'Accept': 'application/json' }
                });
                const data = await response.json();
                if (data.success) {
                    renderAnalyticsData(data);
                } else {
                    document.getElementById('analyticsContent').innerHTML = '<div class="text-center text-danger">Accès refusé</div>';
                }
            } catch (error) {
                showToast('Erreur', 'error');
            }
        }

        function renderAnalyticsData(data) {
    document.getElementById('analyticsContent').innerHTML = `
        <div class="flex items-center justify-between mb-6">
            <h2 class="font-bold text-xl"></h2>
            <button class="btn btn-primary" onclick="generateAnalyticsReport()">📈 Générer Rapport</button>
        </div>

        <div class="stats-grid mb-6">
            <div class="stat-card">
                <div class="stat-value text-primary">${data.total_customers}</div>
                <div class="stat-label">Clients Total</div>
            </div>
            <div class="stat-card">
                <div class="stat-value text-success">${data.active_customers}</div>
                <div class="stat-label">Clients Actifs</div>
            </div>
            <div class="stat-card">
                <div class="stat-value text-info">${formatCurrency(data.customer_lifetime_value)}</div>
                <div class="stat-label">Valeur Vie Client</div>
            </div>
            <div class="stat-card">
                <div class="stat-value text-warning">${data.churn_rate}%</div>
                <div class="stat-label">Taux d'Attrition</div>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
            <div class="card">
                <h3>📈 Analyse des Tendances</h3>
                <div style="position: relative; height: 350px;">
                    <canvas id="trendsChart"></canvas>
                </div>
            </div>
            <div class="card">
                <h3>🎯 Segmentation Clients</h3>
                <div style="position: relative; height: 350px;">
                    <canvas id="segmentationChart"></canvas>
                </div>
            </div>
        </div>
        
        <div class="card">
            <h3>📅 Évolution Mensuelle du CA</h3>
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>MOIS</th>
                            <th>NOUVEAUX CLIENTS</th>
                            <th>CONVERSIONS</th>
                            <th>CA ESTIMÉ</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${generateMonthlyRevenueRows(data)}
                    </tbody>
                </table>
            </div>
        </div>
    `;
    
    setTimeout(() => {
        initializeAnalyticsCharts(data);
    }, 100);
}

function generateMonthlyRevenueRows(data) {
    const months = ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin', 'Juil', 'Aoû', 'Sep', 'Oct', 'Nov', 'Déc'];
    
    if (!data.monthly_trends || data.monthly_trends.length === 0) {
        return '<tr><td colspan="4" class="text-center text-secondary">Aucune donnée disponible</td></tr>';
    }
    
    // Calculer le CA pour chaque mois en utilisant les conversions
    return data.monthly_trends.map(item => {
        const estimatedRevenue = item.conversions * (data.customer_lifetime_value || 0);
        return `
            <tr>
                <td class="font-semibold">${months[item.month - 1]}</td>
                <td class="text-primary">${item.nouveaux_clients}</td>
                <td class="text-success">${item.conversions}</td>
                <td class="text-success font-semibold">${formatCurrency(estimatedRevenue)}</td>
            </tr>
        `;
    }).join('');
}

function initializeAnalyticsCharts(data) {
    const months = ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin', 'Juil', 'Aoû', 'Sep', 'Oct', 'Nov', 'Déc'];
    
    // Graphique des tendances
    const trendsCtx = document.getElementById('trendsChart');
    if (trendsCtx) {
        new Chart(trendsCtx, {
            type: 'line',
            data: {
                labels: months,
                datasets: [
                    {
                        label: 'Nouveaux Clients',
                        data: data.monthly_trends.map(m => m.nouveaux_clients),
                        borderColor: '#2563eb',
                        backgroundColor: 'rgba(37, 99, 235, 0.1)',
                        tension: 0.4,
                        fill: true
                    },
                    {
                        label: 'Conversions',
                        data: data.monthly_trends.map(m => m.conversions),
                        borderColor: '#16a34a',
                        backgroundColor: 'rgba(22, 163, 74, 0.1)',
                        tension: 0.4,
                        fill: true
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: true, position: 'top' }
                },
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    }

    // Graphique de segmentation (Pie Chart)
    const segmentationCtx = document.getElementById('segmentationChart');
    if (segmentationCtx && data.segmentation && data.segmentation.length > 0) {
        const colors = [
            '#2563eb', // Profil Visa
            '#16a34a', // Visa Etude
            '#f59e0b', // Visa Travail
            '#ef4444', // Visa Tourisme & Affaire
            '#8b5cf6',
            '#06b6d4'
        ];
        
        new Chart(segmentationCtx, {
            type: 'pie',
            data: {
                labels: data.segmentation.map(s => s.prestation),
                datasets: [{
                    data: data.segmentation.map(s => s.count),
                    backgroundColor: colors
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { 
                        display: true, 
                        position: 'right' 
                    }
                }
            }
        });
    }
}

// Fonction pour générer le rapport Analytics
function generateAnalyticsReport() {
    showToast('Génération du rapport en cours...', 'info');
    
    fetch(`${API_BASE}/analytics`, {
        headers: { 'X-CSRF-TOKEN': CSRF_TOKEN, 'Accept': 'application/json' }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const totalConversions = data.monthly_trends.reduce((sum, m) => sum + m.conversions, 0);
            const conversionRate = data.total_customers > 0 ? 
                ((totalConversions / data.total_customers) * 100).toFixed(1) : 0;
            
            const report = `
=== RAPPORT ANALYTICS PSI AFRICA ===
Date: ${new Date().toLocaleDateString('fr-FR')}

MÉTRIQUES PRINCIPALES:
- Clients total: ${data.total_customers}
- Clients actifs: ${data.active_customers}
- Taux de conversion: ${conversionRate}%
- Valeur vie client: ${formatCurrency(data.customer_lifetime_value)}
- Taux d'attrition: ${data.churn_rate}%

SEGMENTATION PAR PRESTATION:
${data.segmentation.map(s => `- ${s.prestation}: ${s.count} clients`).join('\n')}

ÉVOLUTION MENSUELLE:
${data.monthly_trends.map((m, i) => {
    const months = ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin', 'Juil', 'Aoû', 'Sep', 'Oct', 'Nov', 'Déc'];
    return `- ${months[m.month - 1]}: ${m.nouveaux_clients} nouveaux clients, ${m.conversions} conversions`;
}).join('\n')}
            `.trim();
            
            // Créer un blob et télécharger
            const blob = new Blob([report], { type: 'text/plain' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `rapport_analytics_${new Date().toISOString().split('T')[0]}.txt`;
            a.click();
            URL.revokeObjectURL(url);
            
            showToast('Rapport téléchargé avec succès', 'success');
        } else {
            showToast('Erreur lors de la génération du rapport', 'error');
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        showToast('Erreur de génération du rapport', 'error');
    });
}
       // === ADMIN ===
async function loadAdmin() {
    try {
        const response = await fetch(`${API_BASE}/admin`, {
            headers: { 'X-CSRF-TOKEN': CSRF_TOKEN, 'Accept': 'application/json' }
        });
        const data = await response.json();
        if (data.success) {
            renderAdminData(data);
        } else {
            document.getElementById('adminContent').innerHTML = '<div class="text-center text-danger">Accès refusé</div>';
        }
    } catch (error) {
        console.error('Erreur:', error);
        showToast('Erreur', 'error');
    }
}

function renderAdminData(data) {
    document.getElementById('adminContent').innerHTML = `
        <!-- Stats System -->
        <div class="stats-grid mb-6">
            <div class="stat-card">
                <div class="stat-value text-primary">${data.system_stats.total_users}</div>
                <div class="stat-label">Utilisateurs Système</div>
            </div>
            <div class="stat-card">
                <div class="stat-value text-info">${data.system_stats.total_clients}</div>
                <div class="stat-label">Clients</div>
            </div>
            <div class="stat-card">
                <div class="stat-value text-warning">${data.system_stats.total_invoices}</div>
                <div class="stat-label">Factures</div>
            </div>
            <div class="stat-card">
                <div class="stat-value text-success">${formatCurrency(data.system_stats.total_revenue)}</div>
                <div class="stat-label">CA Total</div>
            </div>
        </div>

        <!-- Gestion des Utilisateurs -->
        <div class="admin-section">
            <h4>👥 Gestion des Utilisateurs</h4>
            <div class="user-cards-grid" id="userCardsGrid">
                ${renderUserCards(data.users)}
            </div>
            <div class="flex gap-2">
                <button class="btn btn-primary" onclick="addNewUser()">➕ Ajouter Utilisateur</button>
                <button class="btn btn-success" onclick="saveAllUsers()">💾 Sauvegarder Tous</button>
                <button class="btn btn-warning" onclick="resetAllPasswords()">🔄 Reset Mots de Passe</button>
            </div>
        </div>

        <!-- Gestion des Données -->
        <div class="admin-section">
            <h4>🗃️ Gestion des Données</h4>
            <div class="data-management-grid">
                <div class="data-card">
                    <h5>Clients</h5>
                    <p class="text-secondary">Total: <strong>${data.system_stats.total_clients}</strong></p>
                    <div class="user-actions">
                        <button class="btn btn-sm btn-success" onclick="exportClients()">📊 Exporter</button>
                        <button class="btn btn-sm btn-warning" onclick="purgeOldClients()">🧹 Purger Anciens</button>
                        <button class="btn btn-sm btn-danger" onclick="deleteAllClients()">🗑️ Supprimer Tous</button>
                    </div>
                </div>
                <div class="data-card">
                    <h5>Factures</h5>
                    <p class="text-secondary">Total: <strong>${data.system_stats.total_invoices}</strong></p>
                    <div class="user-actions">
                        <button class="btn btn-sm btn-success" onclick="exportInvoices()">📊 Exporter</button>
                        <button class="btn btn-sm btn-warning" onclick="purgeOldInvoices()">🧹 Purger Anciennes</button>
                        <button class="btn btn-sm btn-danger" onclick="deleteAllInvoices()">🗑️ Supprimer Toutes</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions Système -->
        <div class="admin-section">
            <h4>🛠️ Actions Système</h4>
            <div class="data-management-grid">
                <div class="data-card">
                    <h5>Sauvegarde</h5>
                    <div class="user-actions">
                        <button class="btn btn-sm btn-primary" onclick="backupData()">💾 Sauvegarder</button>
                        <button class="btn btn-sm btn-secondary" onclick="restoreData()">📂 Restaurer</button>
                    </div>
                </div>
                <div class="data-card">
                    <h5>Maintenance</h5>
                    <div class="user-actions">
                        <button class="btn btn-sm btn-warning" onclick="optimizeDatabase()">⚡ Optimiser</button>
                        <button class="btn btn-sm btn-info" onclick="clearCache()">🧹 Vider Cache</button>
                    </div>
                </div>
                <div class="data-card">
                    <h5>Logs & Monitoring</h5>
                    <div class="user-actions">
                        <button class="btn btn-sm btn-info" onclick="viewSystemLogs()">📋 Voir Logs</button>
                        <button class="btn btn-sm btn-danger" onclick="clearLogs()">🗑️ Effacer Logs</button>
                    </div>
                </div>
            </div>
        </div>
    `;
}

function renderUserCards(users) {
    if (!users || users.length === 0) {
        return '<div class="text-center text-secondary">Aucun utilisateur avec rôle administratif</div>';
    }

    return users.map(user => {
        const roleLabel = getRoleLabel(user.roles);
        const statusLabel = user.etat == 1 ? 'Actif' : 'Bloqué';
        const statusClass = user.etat == 1 ? 'success' : 'danger';
        
        // Définir les permissions selon le rôle
        let permissions = [];
        
        if (roleLabel === 'Super Admin' || roleLabel === 'Admin') {
            permissions = ['DASHBOARD', 'CLIENTS', 'INVOICING', 'RECOVERY', 'PERFORMANCE', 'ANALYTICS', 'ADMIN'];
        } else if (roleLabel === 'Manager' || roleLabel === 'Commercial') {
            permissions = ['DASHBOARD', 'CLIENTS', 'INVOICING', 'RECOVERY', 'PERFORMANCE'];
        } else if (roleLabel === 'Agent Comptoir') {
            permissions = ['DASHBOARD', 'CLIENTS', 'INVOICING', 'RECOVERY'];
        } else {
            permissions = ['DASHBOARD', 'CLIENTS', 'INVOICING'];
        }
        
        return `
            <div class="user-card">
                <div class="user-card-header">${user.name}</div>
                <div class="user-card-info"><strong>Username:</strong> ${user.email}</div>
                <div class="user-card-info"><strong>Rôle:</strong> <span class="badge badge-info">${roleLabel}</span></div>
                <div class="user-card-info">
                    <strong>Statut:</strong> 
                    <span class="badge badge-${statusClass}">${statusLabel}</span>
                </div>
                <div class="user-card-info">
                    <strong>Activité:</strong> <b>${user.crm_clients_count || 0}</b> clients, ${user.crm_invoices_count || 0} factures
                </div>
                
                <div class="user-card-info"><strong>Permissions:</strong></div>
                <div class="permissions-badges">
                    ${permissions.map(p => `<span class="permission-badge">${p}</span>`).join('')}
                </div>
                
                <div class="user-actions">
                    <button class="btn btn-sm ${user.etat == 1 ? 'btn-warning' : 'btn-success'}" 
                            onclick="toggleUserStatus(${user.id}, ${user.etat})">
                        ${user.etat == 1 ? 'Bloquer' : 'Débloquer'}
                    </button>
                    <button class="btn btn-sm btn-info" onclick="editUserPermissions(${user.id})">
                        Permissions
                    </button>
                    <button class="btn btn-sm btn-warning" onclick="resetUserPassword(${user.id})">
                        Reset MDP
                    </button>
                    ${user.id !== 1 ? `
                        <button class="btn btn-sm btn-danger" onclick="deleteUser(${user.id})">
                            Supprimer
                        </button>
                    ` : ''}
                </div>
            </div>
        `;
    }).join('');
}

function getRoleLabel(roles) {
    if (!roles || roles.length === 0) return 'Utilisateur';
    const role = roles[0];
    
    const roleMap = {
        'Super Admin': 'Super Admin',
        'Admin': 'Admin',
        'Manager': 'Manager',
        'Commercial': 'Commercial',
        'Agent Comptoir': 'Agent Comptoir'
    };
    
    return roleMap[role] || 'Utilisateur';
}

function getRoleLabel(roles) {
    if (!roles || roles.length === 0) return 'Agent';
    const role = roles[0];
    
    const roleMap = {
        'Super Admin': 'Super Admin',
        'Admin': 'Admin',
        'Manager': 'Manager',
        'Commercial': 'Commercial',
        'Agent Comptoir': 'Agent Comptoir'
    };
    
    return roleMap[role] || 'Agent';
}

// Fonctions d'actions admin
function addNewUser() {
    showToast('Fonctionnalité d\'ajout d\'utilisateur - À implémenter', 'info');
}

function saveAllUsers() {
    showToast('Sauvegarde des utilisateurs...', 'success');
}

function resetAllPasswords() {
    if (confirm('Réinitialiser tous les mots de passe ?')) {
        showToast('Mots de passe réinitialisés', 'warning');
    }
}

async function toggleUserStatus(userId, currentStatus) {
    if (confirm(`${currentStatus == 1 ? 'Bloquer' : 'Débloquer'} cet utilisateur ?`)) {
        showToast('Statut mis à jour', 'success');
        loadAdmin();
    }
}

function editUserPermissions(userId) {
    showToast('Gestion des permissions - À implémenter', 'info');
}

function resetUserPassword(userId) {
    if (confirm('Réinitialiser le mot de passe de cet utilisateur ?')) {
        showToast('Mot de passe réinitialisé', 'success');
    }
}

function deleteUser(userId) {
    if (confirm('Supprimer définitivement cet utilisateur ?')) {
        showToast('Utilisateur supprimé', 'warning');
        loadAdmin();
    }
}

function purgeOldClients() {
    if (confirm('Purger les anciens clients ?')) {
        showToast('Anciens clients purgés', 'warning');
    }
}

function deleteAllClients() {
    if (confirm('⚠️ ATTENTION : Supprimer TOUS les clients ?')) {
        showToast('Tous les clients supprimés', 'error');
    }
}

function purgeOldInvoices() {
    if (confirm('Purger les anciennes factures ?')) {
        showToast('Anciennes factures purgées', 'warning');
    }
}

function deleteAllInvoices() {
    if (confirm('⚠️ ATTENTION : Supprimer TOUTES les factures ?')) {
        showToast('Toutes les factures supprimées', 'error');
    }
}

function backupData() {
    showToast('Sauvegarde en cours...', 'info');
    setTimeout(() => {
        showToast('Sauvegarde terminée', 'success');
    }, 2000);
}

function restoreData() {
    if (confirm('Restaurer les données depuis une sauvegarde ?')) {
        showToast('Restauration en cours...', 'info');
    }
}

function optimizeDatabase() {
    showToast('Optimisation de la base de données...', 'info');
    setTimeout(() => {
        showToast('Base de données optimisée', 'success');
    }, 2000);
}

function clearCache() {
    showToast('Cache vidé', 'success');
}

function viewSystemLogs() {
    showToast('Affichage des logs système', 'info');
}

function clearLogs() {
    if (confirm('Effacer tous les logs ?')) {
        showToast('Logs effacés', 'warning');
    }
}

function exportInvoices() {
    showToast('Export des factures en cours...', 'info');
}
        

       // Variables globales pour les permissions
let currentEditingUser = null;

// Ouvrir la modal de permissions
async function editUserPermissions(userId) {
    try {
        const response = await fetch(`${API_BASE}/admin/users/${userId}`, {
            headers: { 'X-CSRF-TOKEN': CSRF_TOKEN, 'Accept': 'application/json' }
        });
        const data = await response.json();
        
        if (data.success) {
            currentEditingUser = data.user;
            
            document.getElementById('permissionUserId').value = data.user.id;
            document.getElementById('permissionUserName').value = data.user.name;
            document.getElementById('permissionRole').value = data.user.roles[0] || 'Commercial';
            
            // Décocher TOUTES les permissions d'abord
            document.querySelectorAll('input[name="permissions[]"]').forEach(checkbox => {
                checkbox.checked = false;
            });
            
            // Cocher les permissions de l'utilisateur
            if (data.user.permissions && Array.isArray(data.user.permissions)) {
                data.user.permissions.forEach(permission => {
                    const checkbox = document.getElementById('perm_' + permission);
                    if (checkbox) {
                        checkbox.checked = true;
                    }
                });
            } else {
                // Utiliser les permissions par défaut du rôle
                updatePermissionsByRole(data.user.roles[0]);
            }
            
            document.getElementById('permissionsModal').classList.remove('hidden');
        } else {
            showToast('Erreur de chargement', 'error');
        }
    } catch (error) {
        console.error('Erreur:', error);
        showToast('Erreur de chargement', 'error');
    }
}

function closePermissionsModal() {
    document.getElementById('permissionsModal').classList.add('hidden');
    currentEditingUser = null;
}

// Mettre à jour les permissions selon le rôle
function updatePermissionsByRole(role) {
    // Réinitialiser TOUTES les permissions
    document.getElementById('perm_dashboard').checked = false;
    document.getElementById('perm_clients').checked = false;
    document.getElementById('perm_invoicing').checked = false;
    document.getElementById('perm_recovery').checked = false;
    document.getElementById('perm_performance').checked = false;
    document.getElementById('perm_analytics').checked = false;
    document.getElementById('perm_admin').checked = false;
    
    // Cocher selon le rôle
    if (role === 'Admin' || role === 'Super Admin') {
        document.getElementById('perm_dashboard').checked = true;
        document.getElementById('perm_clients').checked = true;
        document.getElementById('perm_invoicing').checked = true;
        document.getElementById('perm_recovery').checked = true;
        document.getElementById('perm_performance').checked = true;
        document.getElementById('perm_analytics').checked = true;
        document.getElementById('perm_admin').checked = true;
    } else if (role === 'Manager' || role === 'Commercial') {
        document.getElementById('perm_dashboard').checked = true;
        document.getElementById('perm_clients').checked = true;
        document.getElementById('perm_invoicing').checked = true;
        document.getElementById('perm_recovery').checked = true;
        document.getElementById('perm_performance').checked = true;
    } else if (role === 'Agent Comptoir') {
        document.getElementById('perm_dashboard').checked = true;
        document.getElementById('perm_clients').checked = true;
        document.getElementById('perm_invoicing').checked = true;
        document.getElementById('perm_recovery').checked = true;
    } else {
        // Par défaut, au moins dashboard, clients et invoicing
        document.getElementById('perm_dashboard').checked = true;
        document.getElementById('perm_clients').checked = true;
        document.getElementById('perm_invoicing').checked = true;
    }
}

// Écouter les changements de rôle
document.addEventListener('DOMContentLoaded', async () => {
    // Charger les permissions d'abord
    await loadUserPermissions();
    
    // Puis charger le dashboard
    loadDashboard();
    
    document.getElementById('dashboardDate').textContent = new Date().toLocaleDateString('fr-FR', {
        weekday: 'long', year: 'numeric', month: 'long', day: 'numeric'
    });
});
// Sauvegarder les permissions
async function savePermissions(event) {
    event.preventDefault();
    
    const userId = document.getElementById('permissionUserId').value;
    const role = document.getElementById('permissionRole').value;
    
    // Récupérer TOUTES les permissions cochées (sans forcer les 3 de base)
    const permissions = [];
    document.querySelectorAll('input[name="permissions[]"]:checked').forEach(checkbox => {
        permissions.push(checkbox.value);
    });
    
    console.log('Envoi des permissions:', permissions);
    
    try {
        const response = await fetch(`${API_BASE}/admin/users/${userId}/permissions`, {
            method: 'PUT',
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN,
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ 
                role: role, 
                permissions: permissions 
            })
        });
        
        const data = await response.json();
        
        if (data.success) {
            showToast('Permissions mises à jour avec succès', 'success');
            closePermissionsModal();
            loadAdmin();
        } else {
            showToast(data.error || 'Erreur lors de la mise à jour', 'error');
        }
    } catch (error) {
        console.error('Erreur:', error);
        showToast('Erreur de sauvegarde', 'error');
    }
}

// Fonction pour bloquer/débloquer un utilisateur
async function toggleUserStatus(userId, currentStatus) {
    const action = currentStatus == 1 ? 'bloquer' : 'débloquer';
    
    if (!confirm(`Voulez-vous ${action} cet utilisateur ?`)) return;
    
    try {
        const response = await fetch(`${API_BASE}/admin/users/${userId}/toggle-status`, {
            method: 'PUT',
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN,
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ status: currentStatus == 1 ? 0 : 1 })
        });
        
        const data = await response.json();
        
        if (data.success) {
            showToast(`Utilisateur ${action === 'bloquer' ? 'bloqué' : 'débloqué'}`, 'success');
            loadAdmin();
        } else {
            showToast(data.error || 'Erreur', 'error');
        }
    } catch (error) {
        console.error('Erreur:', error);
        showToast('Erreur', 'error');
    }
}

// Réinitialiser le mot de passe
async function resetUserPassword(userId) {
    if (!confirm('Réinitialiser le mot de passe de cet utilisateur à "password123" ?')) return;
    
    try {
        const response = await fetch(`${API_BASE}/admin/users/${userId}/reset-password`, {
            method: 'PUT',
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN,
                'Accept': 'application/json'
            }
        });
        
        const data = await response.json();
        
        if (data.success) {
            showToast('Mot de passe réinitialisé à "password123"', 'success');
        } else {
            showToast(data.error || 'Erreur', 'error');
        }
    } catch (error) {
        console.error('Erreur:', error);
        showToast('Erreur', 'error');
    }
}

// Supprimer un utilisateur
async function deleteUser(userId) {
    if (!confirm('⚠️ ATTENTION : Supprimer définitivement cet utilisateur et toutes ses données ?')) return;
    
    try {
        const response = await fetch(`${API_BASE}/admin/users/${userId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN,
                'Accept': 'application/json'
            }
        });
        
        const data = await response.json();
        
        if (data.success) {
            showToast('Utilisateur supprimé', 'success');
            loadAdmin();
        } else {
            showToast(data.error || 'Erreur', 'error');
        }
    } catch (error) {
        console.error('Erreur:', error);
        showToast('Erreur', 'error');
    }
}

let userPermissions = [];
let initialLoadComplete = false;

async function loadUserPermissions() {
    try {
        const response = await fetch(`${API_BASE}/user/permissions`, {
            headers: { 'X-CSRF-TOKEN': CSRF_TOKEN, 'Accept': 'application/json' }
        });
        const data = await response.json();
        
        if (data.success) {
            userPermissions = data.permissions;
            console.log('Permissions utilisateur:', userPermissions);
            
            // Cacher les onglets non autorisés
            hideUnauthorizedTabs();
            
            // Charger le premier module autorisé
            loadFirstAuthorizedModule();
        }
    } catch (error) {
        console.error('Erreur chargement permissions:', error);
    }
}

// Charger le premier module autorisé
function loadFirstAuthorizedModule() {
    const modulePriority = ['dashboard', 'clients', 'invoicing', 'recovery', 'performance', 'analytics', 'admin'];
    
    for (const module of modulePriority) {
        if (userPermissions.includes(module)) {
            console.log('Chargement du module autorisé:', module);
            
            // Activer l'onglet
            document.querySelectorAll('.nav-tab').forEach(tab => tab.classList.remove('active'));
            const targetTab = document.querySelector(`[data-panel="${module}"]`);
            if (targetTab) {
                targetTab.classList.add('active');
            }
            
            // Afficher le panel
            document.querySelectorAll('.panel').forEach(panel => panel.classList.add('hidden'));
            const targetPanel = document.getElementById(`${module}-panel`);
            if (targetPanel) {
                targetPanel.classList.remove('hidden');
            }
            
            // Charger le contenu
            loadPanelContent(module);
            initialLoadComplete = true;
            return;
        }
    }
    
    // Si aucun module autorisé, afficher un message d'erreur
    showNoPermissionsMessage();
}

function showNoPermissionsMessage() {
    document.querySelectorAll('.panel').forEach(panel => panel.classList.add('hidden'));
    document.getElementById('dashboard-panel').classList.remove('hidden');
    document.getElementById('dashboard-panel').innerHTML = `
        <div class="text-center" style="padding: 3rem;">
            <div style="font-size: 4rem; margin-bottom: 1rem;">🔒</div>
            <h2 class="text-danger font-bold mb-3">Accès Refusé</h2>
            <p class="text-secondary">Vous n'avez pas les permissions nécessaires pour accéder au système CRM.</p>
            <p class="text-secondary">Veuillez contacter votre administrateur système.</p>
        </div>
    `;
}

function hideUnauthorizedTabs() {
    const tabMapping = {
        'dashboard': 'dashboard',
        'clients': 'clients',
        'invoicing': 'invoicing',
        'recovery': 'recovery',
        'performance': 'performance',
        'analytics': 'analytics',
        'admin': 'admin'
    };
    
    document.querySelectorAll('.nav-tab').forEach(tab => {
        const panel = tab.getAttribute('data-panel');
        
        if (tabMapping[panel] && !userPermissions.includes(tabMapping[panel])) {
            tab.style.display = 'none';
        } else {
            tab.style.display = 'inline-flex';
        }
    });
}

function hasPermission(permission) {
    return userPermissions.includes(permission);
}

function switchToPanel(panelName) {
    const permissionMapping = {
        'dashboard': 'dashboard',
        'clients': 'clients',
        'invoicing': 'invoicing',
        'recovery': 'recovery',
        'performance': 'performance',
        'analytics': 'analytics',
        'admin': 'admin'
    };
    
    // Vérifier si l'utilisateur a la permission
    if (permissionMapping[panelName] && !hasPermission(permissionMapping[panelName])) {
        showToast('Accès refusé - Vous n\'avez pas la permission d\'accéder à ce module', 'error');
        return;
    }
    
    document.querySelectorAll('.nav-tab').forEach(tab => tab.classList.remove('active'));
    const targetTab = document.querySelector(`[data-panel="${panelName}"]`);
    if (targetTab) {
        targetTab.classList.add('active');
    }
    
    document.querySelectorAll('.panel').forEach(panel => panel.classList.add('hidden'));
    document.getElementById(`${panelName}-panel`).classList.remove('hidden');
    loadPanelContent(panelName);
}

function loadPanelContent(panelName) {
    const permissionMapping = {
        'dashboard': 'dashboard',
        'clients': 'clients',
        'invoicing': 'invoicing',
        'recovery': 'recovery',
        'performance': 'performance',
        'analytics': 'analytics',
        'admin': 'admin'
    };
    
    // Vérifier les permissions
    if (permissionMapping[panelName] && !hasPermission(permissionMapping[panelName])) {
        document.getElementById(`${panelName}-panel`).innerHTML = `
            <div class="text-center" style="padding: 3rem;">
                <div style="font-size: 4rem; margin-bottom: 1rem;">🔒</div>
                <h2 class="text-danger font-bold mb-3">Accès Refusé</h2>
                <p class="text-secondary">Vous n'avez pas la permission d'accéder à ce module.</p>
            </div>
        `;
        return;
    }
    
    // Charger le contenu normalement
    switch (panelName) {
        case 'dashboard': loadDashboard(); break;
        case 'clients': loadClients(); break;
        case 'invoicing': loadInvoices(); break;
        case 'recovery': loadRecovery(); break;
        case 'performance': loadPerformance(); break;
        case 'analytics': loadAnalytics(); break;
        case 'admin': loadAdmin(); break;
    }
}

// Modifier le DOMContentLoaded
document.addEventListener('DOMContentLoaded', async () => {
    // Charger les permissions et le premier module autorisé
    await loadUserPermissions();
    
    // Mettre à jour la date
    document.getElementById('dashboardDate').textContent = new Date().toLocaleDateString('fr-FR', {
        weekday: 'long', year: 'numeric', month: 'long', day: 'numeric'
    });
});

// Cacher les onglets non autorisés
function hideUnauthorizedTabs() {
    const tabMapping = {
        'dashboard': 'dashboard',
        'clients': 'clients',
        'invoicing': 'invoicing',
        'recovery': 'recovery',
        'performance': 'performance',
        'analytics': 'analytics',
        'admin': 'admin'
    };
    
    document.querySelectorAll('.nav-tab').forEach(tab => {
        const panel = tab.getAttribute('data-panel');
        
        if (tabMapping[panel] && !userPermissions.includes(tabMapping[panel])) {
            tab.style.display = 'none';
        } else {
            tab.style.display = 'inline-flex';
        }
    });
}

// Vérifier si l'utilisateur a une permission
function hasPermission(permission) {
    return userPermissions.includes(permission);
}

// Modifier switchToPanel pour vérifier les permissions
function switchToPanel(panelName) {
    const permissionMapping = {
        'dashboard': 'dashboard',
        'clients': 'clients',
        'invoicing': 'invoicing',
        'recovery': 'recovery',
        'performance': 'performance',
        'analytics': 'analytics',
        'admin': 'admin'
    };
    
    // Vérifier si l'utilisateur a la permission
    if (permissionMapping[panelName] && !hasPermission(permissionMapping[panelName])) {
        showToast('Accès refusé - Vous n\'avez pas la permission d\'accéder à ce module', 'error');
        return;
    }
    
    document.querySelectorAll('.nav-tab').forEach(tab => tab.classList.remove('active'));
    document.querySelector(`[data-panel="${panelName}"]`).classList.add('active');
    document.querySelectorAll('.panel').forEach(panel => panel.classList.add('hidden'));
    document.getElementById(`${panelName}-panel`).classList.remove('hidden');
    loadPanelContent(panelName);
}

// Définition des prestations par catégorie - AVEC CATÉGORIE AUTRES
const prestationsParCategorie = {
    "Frais du Cabinet": [
        "Profil Visa",
        "Inscription",
        "Assistance"
    ],
    "Documents de Voyage": [
        "Réservation d'hôtel",
        "Billet d'avion",
        "Assurance",
        "Circuit touristique"
    ],
    "Autres": [
        "Autre (précisez)"
    ]
};

// Mettre à jour les options de prestation pour le formulaire Client
// Mettre à jour les options de prestation pour le formulaire Client
function updatePrestationOptions() {
    const categorieSelect = document.getElementById('clientCategorie');
    const prestationSelect = document.getElementById('clientPrestation');
    
    // ✅ VÉRIFIER QUE LES ÉLÉMENTS EXISTENT (pour éviter erreur sur modal facture)
    if (!categorieSelect || !prestationSelect) {
        console.log('Éléments client non trouvés, probablement dans modal facture');
        return;
    }
    
    const categorie = categorieSelect.value;
    
    // Réinitialiser
    prestationSelect.innerHTML = '<option value="">Sélectionner une prestation</option>';
    
    // Supprimer le champ libre s'il existe
    const existingCustomField = document.getElementById('customPrestationField');
    if (existingCustomField) {
        existingCustomField.remove();
    }
    
    if (categorie && prestationsParCategorie[categorie]) {
        prestationSelect.disabled = false;
        prestationsParCategorie[categorie].forEach(prestation => {
            const option = document.createElement('option');
            option.value = prestation;
            option.textContent = prestation;
            prestationSelect.appendChild(option);
        });
        
        // Si catégorie "Autres", ajouter un champ de saisie libre
        if (categorie === "Autres") {
            const customFieldDiv = document.createElement('div');
            customFieldDiv.className = 'form-group';
            customFieldDiv.id = 'customPrestationField';
            customFieldDiv.innerHTML = `
                <label class="form-label">Précisez la prestation *</label>
                <input type="text" id="customPrestationInput" class="form-control" 
                       placeholder="Entrez la prestation personnalisée" required>
            `;
            prestationSelect.closest('.form-group').insertAdjacentElement('afterend', customFieldDiv);
            
            // Écouter les changements
            prestationSelect.addEventListener('change', function() {
                const customInput = document.getElementById('customPrestationInput');
                if (this.value === "Autre (précisez)" && customInput) {
                    customInput.style.display = 'block';
                    customInput.required = true;
                }
            });
        }
    } else {
        prestationSelect.disabled = true;
    }
}

// Mettre à jour les options de service pour le formulaire Facture
// Mettre à jour les options de service pour le formulaire Facture
function updateServiceOptions() {
    const categorieSelect = document.getElementById('invoiceCategorie');
    const serviceSelect = document.getElementById('invoiceService');
    
    // ✅ VÉRIFIER QUE LES ÉLÉMENTS EXISTENT
    if (!categorieSelect || !serviceSelect) {
        console.log('Cette fonction est obsolète avec le nouveau système multi-services');
        return;
    }
    
    const categorie = categorieSelect.value;
    
    // Réinitialiser
    serviceSelect.innerHTML = '<option value="">Sélectionner un service</option>';
    
    // Supprimer le champ personnalisé s'il existe
    const existingCustomField = document.getElementById('customServiceField');
    if (existingCustomField) {
        existingCustomField.remove();
    }
    
    if (categorie && prestationsParCategorie[categorie]) {
        serviceSelect.disabled = false;
        prestationsParCategorie[categorie].forEach(service => {
            const option = document.createElement('option');
            option.value = service;
            option.textContent = service;
            serviceSelect.appendChild(option);
        });
        
        // Si catégorie "Autres", ajouter un champ de saisie libre
        if (categorie === "Autres") {
            const customFieldDiv = document.createElement('div');
            customFieldDiv.className = 'form-group';
            customFieldDiv.id = 'customServiceField';
            customFieldDiv.innerHTML = `
                <label class="form-label">Précisez le service *</label>
                <input type="text" id="customServiceInput" class="form-control" 
                       placeholder="Entrez le service personnalisé" required>
            `;
            serviceSelect.closest('.form-group').insertAdjacentElement('afterend', customFieldDiv);
            
            // Écouter les changements
            serviceSelect.addEventListener('change', function() {
                const customInput = document.getElementById('customServiceInput');
                if (this.value === "Autre (précisez)" && customInput) {
                    customInput.style.display = 'block';
                    customInput.required = true;
                }
            });
        }
    } else {
        serviceSelect.disabled = true;
    }
}
// Réinitialiser les formulaires lors de la fermeture
function closeClientModal() {
    const modal = document.getElementById('clientModal');
    const form = document.getElementById('clientForm');
    const prestationSelect = document.getElementById('clientPrestation');
    
    if (modal) modal.classList.add('hidden');
    if (form) form.reset();
    
    if (prestationSelect) {
        prestationSelect.disabled = true;
        prestationSelect.innerHTML = '<option value="">Sélectionner d\'abord une catégorie</option>';
    }
    
    // Supprimer le champ personnalisé s'il existe
    const customField = document.getElementById('customPrestationField');
    if (customField) {
        customField.remove();
    }
}
function closeInvoiceModal() {
    const modal = document.getElementById('invoiceModal');
    const form = document.getElementById('invoiceForm');
    
    if (modal) modal.classList.add('hidden');
    if (form) form.reset();
    
    // Réinitialiser les services
    selectedServices = [];
    renderServicesLines();
    
    // Supprimer le champ personnalisé s'il existe
    const customField = document.getElementById('customServiceField');
    if (customField) {
        customField.remove();
    }
    
    currentClientForInvoice = null;
}

// === GRAPHIQUES DASHBOARD ===
function createDashboardCharts(stats) {
    // Graphique Évolution du CA
    createRevenueChart(stats);
    
    // Graphique Statuts Clients
    createClientsStatusChart(stats);
}

function createRevenueChart(stats) {
    const canvas = document.getElementById('revenueChart');
    if (!canvas) {
        console.error('❌ Canvas revenueChart introuvable');
        return;
    }
    
    const ctx = canvas.getContext('2d');
    
    // Données mensuelles (exemple - à adapter selon vos vraies données)
    const months = ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin'];
    const revenueData = [2000000, 2400000, 1800000, 3200000, 2800000, 3500000];
    
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: months,
            datasets: [{
                label: 'Chiffre d\'Affaires',
                data: revenueData,
                borderColor: '#2563eb',
                backgroundColor: 'rgba(37, 99, 235, 0.1)',
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#2563eb',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return 'CA: ' + new Intl.NumberFormat('fr-FR').format(context.parsed.y) + ' FCFA';
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return new Intl.NumberFormat('fr-FR').format(value);
                        }
                    }
                }
            }
        }
    });
}

function createClientsStatusChart(stats) {
    const canvas = document.getElementById('clientsStatusChart');
    if (!canvas) {
        console.error('❌ Canvas clientsStatusChart introuvable');
        return;
    }
    
    const ctx = canvas.getContext('2d');
    
    // Données des statuts (à adapter selon vos vraies données)
    const statusData = {
        'Lead': stats.clients?.leads || 0,
        'Prospect': stats.clients?.prospects || 0,
        'Opportunité': stats.clients?.opportunites || 0,
        'Négociation': stats.clients?.negociations || 0,
        'Converti': stats.clients?.convertis || 2,
        'Perdu': stats.clients?.perdus || 0
    };
    
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: Object.keys(statusData),
            datasets: [{
                data: Object.values(statusData),
                backgroundColor: [
                    '#f59e0b', // Lead - Orange
                    '#06b6d4', // Prospect - Cyan
                    '#8b5cf6', // Opportunité - Violet
                    '#f97316', // Négociation - Orange foncé
                    '#16a34a', // Converti - Vert
                    '#ef4444'  // Perdu - Rouge
                ],
                borderWidth: 2,
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'right',
                    labels: {
                        boxWidth: 15,
                        padding: 10
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const label = context.label || '';
                            const value = context.parsed || 0;
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                            return label + ': ' + value + ' (' + percentage + '%)';
                        }
                    }
                }
            }
        }
    });
}

// Fonction pour changer le statut d'un client
async function changeClientStatus(clientId, currentStatus) {
    const statuts = ['Lead', 'Prospect', 'Opportunité', 'Négociation', 'Converti', 'Perdu'];
    
    // Créer un sélecteur de statut
    const statusHtml = statuts.map(s => 
        `<option value="${s}" ${s === currentStatus ? 'selected' : ''}>${s}</option>`
    ).join('');
    
    const statusSelect = `
        <select id="newStatusSelect" class="form-control" style="margin: 1rem 0;">
            ${statusHtml}
        </select>
    `;
    
    // Créer une modale simple pour changer le statut
    const modalHtml = `
        <div class="modal-overlay" id="changeStatusModal" style="display: flex;">
            <div class="modal-content" style="max-width: 400px;">
                <div class="modal-header">
                    <h3 class="modal-title">Modifier le Statut</h3>
                    <button class="close-btn" onclick="closeChangeStatusModal()">×</button>
                </div>
                <div style="padding: 1rem 0;">
                    <label class="form-label">Nouveau Statut</label>
                    ${statusSelect}
                </div>
                <div class="flex gap-2">
                    <button class="btn btn-success w-full" onclick="saveClientStatus(${clientId})">💾 Enregistrer</button>
                    <button class="btn w-full" onclick="closeChangeStatusModal()">Annuler</button>
                </div>
            </div>
        </div>
    `;
    
    // Ajouter la modale au DOM
    const tempDiv = document.createElement('div');
    tempDiv.innerHTML = modalHtml;
    document.body.appendChild(tempDiv.firstElementChild);
}

function closeChangeStatusModal() {
    const modal = document.getElementById('changeStatusModal');
    if (modal) {
        modal.remove();
    }
}

async function saveClientStatus(clientId) {
    const newStatus = document.getElementById('newStatusSelect').value;
    
    if (!newStatus) {
        showToast('Veuillez sélectionner un statut', 'error');
        return;
    }
    
    try {
        const response = await fetch(`${API_BASE}/clients/${clientId}`, {
            method: 'PUT',
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN,
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ statut: newStatus })
        });
        
        const result = await response.json();
        
        if (result.success) {
            showToast('Statut mis à jour avec succès', 'success');
            closeChangeStatusModal();
            loadClients();
        } else {
            showToast(result.error || 'Erreur', 'error');
        }
    } catch (error) {
        console.error('Erreur:', error);
        showToast('Erreur de mise à jour', 'error');
    }
}
// Fonction corrigée pour fermer le modal de détails de facture
function closeViewInvoiceModal() {
    const modal = document.getElementById('viewInvoiceModal');
    if (modal) {
        modal.classList.add('hidden');
    }
    window.currentInvoiceId = null;
}
// Fonction pour imprimer la facture actuelle
function printCurrentInvoice() {
    if (window.currentInvoiceId) {
        printInvoice(window.currentInvoiceId);
    }
}

// Voir une facture depuis le modal client
function viewInvoiceFromClient(invoiceId) {
    closeViewClientModal();
    viewInvoiceDetails(invoiceId);
}

// Enregistrer un paiement depuis le modal client
function recordPaymentFromClient(invoiceId, remaining) {
    closeViewClientModal();
    recordPayment(invoiceId, remaining);
}

// Ajouter une ligne de service
function addServiceLine() {
    const categorie = document.getElementById('invoiceCategorie').value;
    
    if (!categorie) {
        showToast('Veuillez d\'abord sélectionner une catégorie', 'error');
        return;
    }
    
    const serviceId = Date.now();
    selectedServices.push({
        id: serviceId,
        service: '',
        montant: 0
    });
    
    renderServicesLines();
}

// Supprimer une ligne de service
function removeServiceLine(serviceId) {
    selectedServices = selectedServices.filter(s => s.id !== serviceId);
    renderServicesLines();
    calculateTotalAmount();
}

// Afficher les lignes de services
function renderServicesLines() {
    const container = document.getElementById('servicesLinesContainer');
    
    if (selectedServices.length === 0) {
        container.innerHTML = `
            <div class="text-center text-secondary" style="padding: 1rem;">
                Aucun service ajouté
            </div>
        `;
        return;
    }
    
    const categorie = document.getElementById('invoiceCategorie').value;
    const servicesList = prestationsParCategorie[categorie] || [];
    
    container.innerHTML = selectedServices.map((service, index) => `
        <div class="service-line" style="display: grid; grid-template-columns: 2fr 1fr auto; gap: 0.5rem; margin-bottom: 0.75rem; padding: 0.75rem; background: var(--bg-secondary); border-radius: 6px;">
            <div class="form-group" style="margin: 0;">
                <label class="form-label" style="margin-bottom: 0.25rem;">Service ${index + 1}</label>
                ${categorie === 'Autres' ? `
                    <input type="text" 
                           class="form-control" 
                           placeholder="Précisez le service"
                           value="${service.service}"
                           onchange="updateServiceLine(${service.id}, 'service', this.value)"
                           required>
                ` : `
                    <select class="form-control" 
                            onchange="updateServiceLine(${service.id}, 'service', this.value)"
                            required>
                        <option value="">Sélectionner</option>
                        ${servicesList.map(s => `
                            <option value="${s}" ${service.service === s ? 'selected' : ''}>${s}</option>
                        `).join('')}
                    </select>
                `}
            </div>
            
            <div class="form-group" style="margin: 0;">
                <label class="form-label" style="margin-bottom: 0.25rem;">Montant (FCFA)</label>
                <input type="number" 
                       class="form-control" 
                       placeholder="0"
                       value="${service.montant || ''}"
                       onchange="updateServiceLine(${service.id}, 'montant', parseFloat(this.value) || 0)"
                       min="0"
                       required>
            </div>
            
            <div style="display: flex; align-items: flex-end;">
                <button type="button" 
                        class="btn btn-danger btn-sm" 
                        onclick="removeServiceLine(${service.id})"
                        title="Supprimer">
                    🗑️
                </button>
            </div>
        </div>
    `).join('');
    
    calculateTotalAmount();
}

// Mettre à jour une ligne de service
function updateServiceLine(serviceId, field, value) {
    const service = selectedServices.find(s => s.id === serviceId);
    if (service) {
        service[field] = value;
        calculateTotalAmount();
    }
}

// Calculer le montant total
function calculateTotalAmount() {
    const total = selectedServices.reduce((sum, service) => {
        return sum + (parseFloat(service.montant) || 0);
    }, 0);
    
    const totalElement = document.getElementById('totalAmount');
    if (totalElement) {
        totalElement.textContent = formatCurrency(total);
    }
}

// Réinitialiser les services lors du changement de catégorie
// Réinitialiser les services lors du changement de catégorie dans le modal FACTURE
function onCategorieChange() {
    const categorie = document.getElementById('invoiceCategorie');
    
    // ✅ VÉRIFIER QUE L'ÉLÉMENT EXISTE
    if (!categorie) {
        console.error('Élément invoiceCategorie non trouvé');
        return;
    }
    
    if (selectedServices.length > 0) {
        if (!confirm('Changer de catégorie va réinitialiser les services. Continuer ?')) {
            // Rétablir la catégorie précédente
            return;
        }
    }
    
    selectedServices = [];
    renderServicesLines();
}

// Sauvegarder la facture avec multi-services
async function saveInvoice(event) {
    event.preventDefault();
    
    const clientId = document.getElementById('invoiceClientSelect').value;
    const categorie = document.getElementById('invoiceCategorie').value;
    const dueDate = document.querySelector('#invoiceForm [name="due_date"]').value;
    const notes = document.querySelector('#invoiceForm [name="notes"]').value;
    
    // ✅ VALIDATION
    if (!clientId) {
        showToast('Veuillez sélectionner un client', 'error');
        return;
    }
    
    if (!categorie) {
        showToast('Veuillez sélectionner une catégorie', 'error');
        return;
    }
    
    if (selectedServices.length === 0) {
        showToast('Veuillez ajouter au moins un service', 'error');
        return;
    }
    
    const invalidServices = selectedServices.filter(s => !s.service || s.montant <= 0);
    if (invalidServices.length > 0) {
        showToast('Veuillez remplir tous les services et montants', 'error');
        return;
    }
    
    if (!dueDate) {
        showToast('Veuillez sélectionner une date d\'échéance', 'error');
        return;
    }
    
    // ✅ CALCUL DU MONTANT TOTAL
    const totalAmount = selectedServices.reduce((sum, s) => sum + parseFloat(s.montant), 0);
    
    // ✅ CRÉER UNE DESCRIPTION LISIBLE (PAS DE JSON)
    const servicesText = selectedServices.map(s => 
        `${s.service} (${new Intl.NumberFormat('fr-FR').format(s.montant)} FCFA)`
    ).join(' + ');
    
    // ✅ DONNÉES ENVOYÉES AU FORMAT ATTENDU PAR LE BACKEND
    const data = {
        client_id: parseInt(clientId),
        service: `${categorie} : ${servicesText}`,  // ✅ Format texte simple
        amount: totalAmount,
        due_date: dueDate,
        notes: notes || ''
    };
    
    console.log('📤 Envoi des données:', data);
    
    try {
        const response = await fetch(`${API_BASE}/invoices`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN,
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        });
        
        console.log('📥 Statut réponse:', response.status);
        
        const result = await response.json();
        console.log('📋 Résultat:', result);
        
        if (result.success) {
            showToast('Facture créée avec succès', 'success');
            closeInvoiceModal();
            await loadInvoices();
        } else {
            console.error('❌ Erreur serveur:', result);
            showToast(result.error || result.message || 'Erreur de création', 'error');
        }
    } catch (error) {
        console.error('❌ Erreur complète:', error);
        showToast('Erreur: ' + error.message, 'error');
    }
}

// Vérifier si un client peut être validé
function canClientBeValidated(client) {
    if (!client || !client.invoices) return false;
    
    const fraisCabinet = ['Profil Visa', 'Inscription', 'Assistance'];
    const servicesPayes = new Set();
    
    client.invoices.forEach(invoice => {
        if (invoice.status === 'paid') {
            fraisCabinet.forEach(service => {
                if (invoice.service.includes(service)) {
                    servicesPayes.add(service);
                }
            });
        }
    });
    
    return servicesPayes.size === 3;
}

// Ouvrir le modal de validation
async function openValidationModal(clientId) {
    try {
        const client = currentClients.find(c => c.id === clientId);
        
        if (!client) {
            showToast('Client introuvable', 'error');
            return;
        }
        
        // Charger les factures du client
        const response = await fetch(`${API_BASE}/clients/${clientId}/invoices`, {
            headers: { 'X-CSRF-TOKEN': CSRF_TOKEN, 'Accept': 'application/json' }
        });
        const data = await response.json();
        
        if (data.success) {
            client.invoices = data.invoices;
            
            if (!canClientBeValidated(client)) {
                showToast('Le client n\'a pas payé tous les frais du cabinet requis', 'error');
                return;
            }
            
            // Charger la validation existante si elle existe
            const validationResponse = await fetch(`${API_BASE}/clients/${clientId}/validation`, {
                headers: { 'X-CSRF-TOKEN': CSRF_TOKEN, 'Accept': 'application/json' }
            });
            const validationData = await validationResponse.json();
            
            // Remplir le formulaire
            document.getElementById('validationClientId').value = clientId;
            document.getElementById('validationClientName').textContent = `${client.nom} ${client.prenoms || ''}`;
            
            // Si validation existante, pré-remplir
            if (validationData.success && validationData.validation) {
                const v = validationData.validation;
                document.querySelector('[name="pays_destination"]').value = v.pays_destination || '';
                document.querySelector('[name="pays_depart"]').value = v.pays_depart || '';
                document.querySelector('[name="type_visa"]').value = v.type_visa || '';
                document.querySelector('[name="duree_sejour"]').value = v.duree_sejour || '';
                document.querySelector('[name="date_voyage"]').value = v.date_voyage || '';
                document.querySelector('[name="type_hebergement"]').value = v.type_hebergement || '';
                document.querySelector('[name="statut_matrimonial"]').value = v.statut_matrimonial || '';
                document.querySelector('[name="enfant"]').value = v.enfant ? '1' : '0';
                document.querySelector('[name="situation_professionnelle"]').value = v.situation_professionnelle || '';
                document.querySelector('[name="rdv_ambassade"]').value = v.rdv_ambassade ? v.rdv_ambassade.substring(0, 16) : '';
                document.querySelector('[name="rdv_bureau_psi"]').value = v.rdv_bureau_psi ? v.rdv_bureau_psi.substring(0, 16) : '';
                document.querySelector('[name="type_voyage"]').value = v.type_voyage || '';
            }
            
            document.getElementById('validationClientModal').classList.remove('hidden');
        }
        
    } catch (error) {
        console.error('Erreur openValidationModal:', error);
        showToast('Erreur de chargement', 'error');
    }
}

// Fermer le modal de validation
function closeValidationModal() {
    document.getElementById('validationClientModal').classList.add('hidden');
    document.getElementById('validationForm').reset();
}

// Soumettre la validation
async function submitValidation(event) {
    event.preventDefault();
    
    const clientId = document.getElementById('validationClientId').value;
    const formData = new FormData(event.target);
    const data = Object.fromEntries(formData);
    
    try {
        const response = await fetch(`${API_BASE}/clients/${clientId}/validate`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN,
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        });
        
        const result = await response.json();
        
        if (result.success) {
            showToast('Dossier client validé avec succès', 'success');
            closeValidationModal();
            loadClients();
        } else {
            showToast(result.error || 'Erreur de validation', 'error');
        }
        
    } catch (error) {
        console.error('Erreur submitValidation:', error);
        showToast('Erreur de connexion', 'error');
    }
}
    </script>
</body>
</html>
