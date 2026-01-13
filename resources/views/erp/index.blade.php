<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ERP Ops PSI Africa - Immigration & Mobilité</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
    }

    .container {
        max-width: 1400px;
        margin: 0 auto;
        background: white;
        min-height: 100vh;
        box-shadow: 0 0 30px rgba(0,0,0,0.1);
    }

    .header {
        background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
        color: white;
        padding: 1rem 2rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .logo {
        font-size: 1.5rem;
        font-weight: bold;
    }

    .nav-tabs {
        background: #ecf0f1;
        padding: 0;
        display: flex;
        border-bottom: 1px solid #bdc3c7;
    }

    .nav-tab {
        padding: 1rem 1.5rem;
        background: none;
        border: none;
        cursor: pointer;
        font-weight: 500;
        transition: all 0.3s;
        border-bottom: 3px solid transparent;
    }

    .nav-tab.active {
        background: white;
        border-bottom-color: #3498db;
        color: #3498db;
    }

    .nav-tab:hover {
        background: #d5dbdb;
    }

    .content {
        padding: 2rem;
    }

    .tab-content {
        display: none;
    }

    .tab-content.active {
        display: block;
    }

    .card {
        background: white;
        border-radius: 8px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        border: 1px solid #ecf0f1;
    }

    .card-header {
        font-size: 1.2rem;
        font-weight: bold;
        margin-bottom: 1rem;
        color: #2c3e50;
        border-bottom: 2px solid #3498db;
        padding-bottom: 0.5rem;
    }

    .btn {
        padding: 0.75rem 1.5rem;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-weight: 500;
        transition: all 0.3s;
        margin: 0.25rem;
    }

    .btn-primary {
        background: #3498db;
        color: white;
    }

    .btn-primary:hover {
        background: #2980b9;
    }

    .btn-success {
        background: #27ae60;
        color: white;
    }

    .btn-success:hover {
        background: #229954;
    }

    .btn-warning {
        background: #f39c12;
        color: white;
    }

    .table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 1rem;
    }

    .table th, .table td {
        padding: 0.75rem;
        text-align: left;
        border-bottom: 1px solid #ecf0f1;
    }

    .table th {
        background: #f8f9fa;
        font-weight: 500;
        color: #2c3e50;
    }

    .table tr:hover {
        background: #f8f9fa;
    }

    .form-group {
        margin-bottom: 1rem;
    }

    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 500;
        color: #2c3e50;
    }

    .form-group input, .form-group select {
        width: 100%;
        padding: 0.75rem;
        border: 1px solid #bdc3c7;
        border-radius: 4px;
        font-size: 1rem;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        background: linear-gradient(135deg, #3498db, #2980b9);
        color: white;
        padding: 1.5rem;
        border-radius: 8px;
        text-align: center;
    }

    .stat-card h3 {
        font-size: 2rem;
        margin-bottom: 0.5rem;
    }

    .stat-card.success {
        background: linear-gradient(135deg, #27ae60, #229954);
    }

    .stat-card.warning {
        background: linear-gradient(135deg, #f39c12, #e67e22);
    }

    /* ✅ STYLES MODAL AJOUTÉS */
    .modal {
        display: none;
        position: fixed;
        z-index: 9999;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.7);
        overflow: auto;
        animation: fadeIn 0.3s ease;
    }

    .modal.active {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .modal-content {
        background-color: white;
        margin: auto;
        padding: 0;
        border-radius: 12px;
        width: 90%;
        max-width: 900px;
        max-height: 90vh;
        overflow-y: auto;
        box-shadow: 0 10px 50px rgba(0,0,0,0.3);
        animation: slideIn 0.3s ease;
    }

    .modal-header {
        background: linear-gradient(135deg, #2c3e50, #34495e);
        color: white;
        padding: 1.5rem;
        border-radius: 12px 12px 0 0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .modal-close {
        background: none;
        border: none;
        color: white;
        font-size: 2rem;
        cursor: pointer;
        line-height: 1;
        padding: 0;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        transition: all 0.3s;
    }

    .modal-close:hover {
        background: rgba(255,255,255,0.2);
        transform: rotate(90deg);
    }

    .modal-body {
        padding: 2rem;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .detail-item {
        padding: 1rem;
        background: #f8f9fa;
        border-radius: 8px;
        border-left: 4px solid #3498db;
    }

    .detail-label {
        font-size: 0.875rem;
        color: #7f8c8d;
        margin-bottom: 0.5rem;
        text-transform: uppercase;
        font-weight: 600;
    }

    .detail-value {
        font-size: 1.125rem;
        color: #2c3e50;
        font-weight: 500;
    }

    .section-title {
        font-size: 1.25rem;
        font-weight: bold;
        color: #2c3e50;
        margin: 2rem 0 1rem 0;
        padding-bottom: 0.5rem;
        border-bottom: 2px solid #3498db;
    }

    .badge-status {
        display: inline-block;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.875rem;
    }

    .badge-success {
        background: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }

    .badge-info {
        background: #d1ecf1;
        color: #0c5460;
        border: 1px solid #bee5eb;
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    @keyframes slideIn {
        from {
            transform: translateY(-50px);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    @media (max-width: 768px) {
        .grid-2 {
            grid-template-columns: 1fr;
        }
        
        .nav-tabs {
            flex-wrap: wrap;
        }
        
        .nav-tab {
            flex: 1;
            min-width: 120px;
        }

        .detail-grid {
            grid-template-columns: 1fr;
        }

        .modal-content {
            width: 95%;
            max-height: 95vh;
        }

        .modal-body {
            padding: 1rem;
        }
    }
.timeline {
    position: relative;
    padding-left: 2rem;
    margin: 1rem 0;
}

.timeline:before {
    content: '';
    position: absolute;
    left: 0.5rem;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #bdc3c7;
}

.timeline-item {
    position: relative;
    margin-bottom: 1.5rem;
    padding-left: 1rem;
}

.timeline-item:before {
    content: '';
    position: absolute;
    left: -1.25rem;
    top: 0.5rem;
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: #bdc3c7;
    border: 2px solid white;
}

.timeline-item.completed:before {
    background: #27ae60;
}

.timeline-item.current:before {
    background: #3498db;
    box-shadow: 0 0 0 4px rgba(52, 152, 219, 0.2);
}

.timeline-item.pending:before {
    background: #95a5a6;
}

.timeline-date {
    font-size: 0.875rem;
    color: #7f8c8d;
    margin-top: 0.25rem;
}

.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
    margin: 1rem 0;
}

.info-item {
    padding: 0.75rem;
    background: #f8f9fa;
    border-radius: 6px;
    border-left: 3px solid #3498db;
}

.info-label {
    font-size: 0.75rem;
    color: #7f8c8d;
    text-transform: uppercase;
    font-weight: 600;
    margin-bottom: 0.25rem;
}

.info-value {
    font-size: 1rem;
    color: #2c3e50;
    font-weight: 500;
}

.action-buttons {
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
    margin-top: 1.5rem;
    padding-top: 1.5rem;
    border-top: 1px solid #ecf0f1;
}

.badge-danger {
    background: #fee;
    color: #c00;
    border: 1px solid #fcc;
}

.timeline-item strong {
    display: block;
    font-size: 0.95rem;
    margin-bottom: 0.25rem;
}

.timeline-item.completed strong {
    color: #27ae60;
}

.timeline-item.current strong {
    color: #3498db;
    font-weight: bold;
}

.timeline-item.pending strong {
    color: #95a5a6;
}

.timeline-date {
    font-size: 0.875rem;
    color: #7f8c8d;
    margin-top: 0.25rem;
}

.timeline-item.completed .timeline-date {
    color: #27ae60;
}

.timeline-item.current .timeline-date {
    color: #3498db;
    font-weight: 500;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
}

.grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 1.5rem;
}

.alert {
    padding: 1rem;
    border-radius: 4px;
    margin-bottom: 1rem;
}

.alert-warning {
    background: rgba(243, 156, 18, 0.1);
    border: 1px solid rgba(243, 156, 18, 0.3);
    color: #e67e22;
}

.alert-success {
    background: rgba(39, 174, 96, 0.1);
    border: 1px solid rgba(39, 174, 96, 0.3);
    color: #229954;
}

.alert-danger {
    background: rgba(231, 76, 60, 0.1);
    border: 1px solid rgba(231, 76, 60, 0.3);
    color: #c0392b;
}

.verdict-badge {
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-weight: bold;
    text-align: center;
    margin: 1rem 0;
}

.verdict-favorable {
    background: rgba(39, 174, 96, 0.15);
    color: #27ae60;
    border: 2px solid #27ae60;
}

.verdict-mitige {
    background: rgba(243, 156, 18, 0.15);
    color: #f39c12;
    border: 2px solid #f39c12;
}

.verdict-defavorable {
    background: rgba(231, 76, 60, 0.15);
    color: #e74c3c;
    border: 2px solid #e74c3c;
}

.score-bar {
    width: 100%;
    height: 20px;
    background: #ecf0f1;
    border-radius: 10px;
    overflow: hidden;
    margin: 0.5rem 0;
}

.score-fill {
    height: 100%;
    border-radius: 10px;
    transition: width 0.8s ease;
}

.score-fill.vert { 
    background: linear-gradient(90deg, #27ae60, #2ecc71); 
}

.score-fill.orange { 
    background: linear-gradient(90deg, #f39c12, #e67e22); 
}

.score-fill.rouge { 
    background: linear-gradient(90deg, #e74c3c, #c0392b); 
}

.amelioration-item {
    background: rgba(52, 152, 219, 0.05);
    border-left: 4px solid #3498db;
    padding: 1rem;
    margin: 0.5rem 0;
    border-radius: 0 4px 4px 0;
}

@media (max-width: 768px) {
    .form-row {
        grid-template-columns: 1fr;
    }
}

.document-item:hover {
    background: #f8f9fa !important;
}

.document-item input[type="checkbox"]:checked + label {
    color: #27ae60 !important;
    font-weight: 500;
}

.checklist-documents {
    max-height: 400px;
    overflow-y: auto;
}

.checklist-documents::-webkit-scrollbar {
    width: 8px;
}

.checklist-documents::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 4px;
}

.checklist-documents::-webkit-scrollbar-thumb {
    background: #bdc3c7;
    border-radius: 4px;
}

.checklist-documents::-webkit-scrollbar-thumb:hover {
    background: #95a5a6;
}

.accordion-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 1rem 1.5rem;
    cursor: pointer;
    border-radius: 8px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    transition: all 0.3s ease;
    margin-bottom: 0.5rem;
    user-select: none;
}

.accordion-header:hover {
    transform: translateX(5px);
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
}

.accordion-header.active {
    border-radius: 8px 8px 0 0;
    margin-bottom: 0;
}

.accordion-icon {
    font-size: 1.2rem;
    transition: transform 0.3s ease;
}

.accordion-header.active .accordion-icon {
    transform: rotate(180deg);
}

.accordion-content {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.4s ease;
    background: white;
    border-radius: 0 0 8px 8px;
    border: 1px solid #e0e0e0;
    border-top: none;
}

.accordion-content.active {
    max-height: 2000px;
    margin-bottom: 1rem;
}

.accordion-badge {
    background: rgba(255, 255, 255, 0.3);
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.85rem;
    margin-left: 1rem;
    font-weight: 600;
}

</style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">🌍 ERP Ops PSI Africa</div>
            <div class="user-info">
                <span>Admin - Bingerville, CI</span>
                <button class="btn btn-primary" onclick="window.location.href='/logout'">Déconnexion</button>
            </div>
        </div>
    <div class="nav-tabs">
        <button class="nav-tab active" onclick="showTab('dashboard')">📊 Dashboard</button>
        <button class="nav-tab" onclick="showTab('clients')">👥 Clients</button>
        <button class="nav-tab" onclick="showTab('dossiers')">📁 Dossiers</button>
        <button class="nav-tab" onclick="showTab('profilage')">🎯 Profilage Visa</button>
        <button class="nav-tab" onclick="showTab('regles')">⚙️ Règles Visa</button>
        <button class="nav-tab" onclick="showTab('relances')">📢 Relances</button>
    </div>

    <div class="content">
    <!-- Dashboard Tab -->
    <div id="dashboard" class="tab-content active">
        <!-- Contenu du dashboard existant -->
        <div class="stats-grid">
            <div class="stat-card">
                <h3 id="totalClients">0</h3>
                <p>Clients Validés</p>
            </div>
            <div class="stat-card success">
                <h3 id="dossiersApprouves">0</h3>
                <p>Visas Approuvés</p>
            </div>
            <div class="stat-card warning">
                <h3 id="dossiersEnCours">0</h3>
                <p>En Traitement</p>
            </div>
        </div>

        <div class="card">
            <div class="card-header">📋 Dossiers Récents</div>
            <table class="table">
                <thead>
                    <tr>
                        <th>Réf</th>
                        <th>Client</th>
                        <th>Destination</th>
                        <th>Type Visa</th>
                        <th>Statut</th>
                        <th>Date Création</th>
                    </tr>
                </thead>
                <tbody id="recentDossiersTable">
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 2rem;">
                            Chargement des données...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Clients Tab -->
    <div id="clients" class="tab-content">
        <div class="card">
            <div class="card-header">👥 Clients Validés depuis le CRM</div>
            
            <div class="form-group">
                <label>🔍 Rechercher un client:</label>
                <input type="text" id="searchClient" placeholder="Nom, email, téléphone..." onkeyup="filterClients()">
            </div>

            <table class="table">
                <thead>
                    <tr>
                        <th>Nom Complet</th>
                        <th>Contact</th>
                        <th>Destination</th>
                        <th>Type Visa</th>
                        <th>Date Voyage</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="clientsTable">
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 2rem;">
                            Chargement des clients...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Dossiers Tab -->
    <div id="dossiers" class="tab-content">
        <div class="card">
            <div class="card-header">📁 Suivi des Dossiers</div>

            <div class="form-group">
                <label>Filtrer par statut:</label>
                <select id="filterStatus" onchange="filterDossiers()">
                    <option value="">Tous</option>
                    <option value="Nouveau">Nouveau</option>
                    <option value="En cours">En cours</option>
                    <option value="Approuvé">Approuvé</option>
                </select>
            </div>

            <table class="table">
                <thead>
                    <tr>
                        <th>Réf</th>
                        <th>Client</th>
                        <th>Destination</th>
                        <th>Type Visa</th>
                        <th>Statut</th>
                        <th>Date Création</th>
                        <th>RDV Ambassade</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="dossiersTable">
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 2rem;">
                            Chargement des dossiers...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

<!-- Profilage Tab - VERSION SIMPLIFIÉE -->
<div id="profilage" class="tab-content">
    <div class="card">
        <div class="card-header">🎯 Profilage & Éligibilité Visa Avancé</div>
        
        <div class="form-group">
            <label>Sélectionner un client:</label>
            <select id="profilageClient" onchange="chargerProfilClient()" style="width: 100%;">
                <option value="">Choisir un client...</option>
            </select>
        </div>

        <div id="eligibilityResults" style="display: none; margin-top: 2rem;">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                <!-- Colonne gauche : Destination & Type de Visa -->
                <div class="card" style="background: #f8f9fa;">
                    <div class="card-header">🌍 Destination & Type de Visa</div>
                    
                    <div class="alert" style="background: #e3f2fd; border: 1px solid #2196f3; color: #1976d2; margin-bottom: 1rem; padding: 0.75rem; border-radius: 4px;">
                        ℹ️ <strong>Pré-rempli depuis le CRM</strong> - Vous pouvez modifier si nécessaire
                    </div>
                    
                    <div class="form-group">
                        <label>🌏 Destination:</label>
                        <select id="destinationVisa" onchange="updateTypesVisa()">
                            <option value="">Choisir...</option>
                            <optgroup label="🇪🇺 Europe/Schengen">
                                <option value="France">France</option>
                                <option value="Belgique">Belgique</option>
                                <option value="Espagne">Espagne</option>
                                <option value="Portugal">Portugal</option>
                                <option value="Suisse">Suisse</option>
                                <option value="Allemagne">Allemagne</option>
                                <option value="Italie">Italie</option>
                                <option value="Pologne">Pologne</option>
                            </optgroup>
                            <optgroup label="🌍 Asie & Moyen-Orient">
                                <option value="Chine">Chine</option>
                                <option value="Dubai">Dubai (É.A.U.)</option>
                                <option value="Singapour">Singapour</option>
                                <option value="Japon">Japon</option>
                            </optgroup>
                            <optgroup label="🌎 Amériques & Océanie">
                                <option value="Canada">Canada</option>
                                <option value="USA">USA</option>
                                <option value="Australie">Australie</option>
                                <option value="Nouvelle-Zelande">Nouvelle-Zélande</option>
                            </optgroup>
                            <optgroup label="🌍 Afrique">
                                <option value="Maroc">Maroc</option>
                                <option value="Egypte">Égypte</option>
                                <option value="Afrique du Sud">Afrique du Sud</option>
                                <option value="Tanzanie">Tanzanie</option>
                            </optgroup>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>📋 Type de visa:</label>
                        <select id="typeVisa">
                            <option value="">D'abord choisir destination...</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>⏱️ Durée prévue (jours):</label>
                        <input type="number" id="dureePrevue" value="14" min="1" max="365">
                    </div>
                    
                    <div class="form-group">
                        <label>👥 Type de voyage:</label>
                        <select id="typeVoyage">
                            <option value="Seul">Seul(e)</option>
                            <option value="En couple">En couple</option>
                            <option value="En famille">En famille</option>
                            <option value="En groupe">En groupe</option>
                        </select>
                    </div>
                </div>

                <!-- Colonne droite : Aperçu Profil Client -->
                <div class="card" style="background: #f8f9fa;">
                    <div class="card-header">📊 Aperçu Profil Client</div>
                    <div id="apercuProfil" style="min-height: 450px;">
                        <p style="text-align: center; padding: 2rem; color: #7f8c8d;"><em>Sélectionnez un client pour voir son profil</em></p>
                    </div>
                </div>
            </div>

            <!-- NOUVELLE SECTION : DOSSIERS -->
            <div id="dossiersSectionProfilage" style="margin-top: 2rem; display: none;">
                <div class="card">
                    <div class="card-header">📁 Dossiers du Client</div>
                    <div id="dossiersClientContent">
                        <!-- Contenu chargé dynamiquement -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

    <!-- Règles Visa Tab -->
    <div id="regles" class="tab-content">
        <div class="card">
            <div class="card-header">
                ⚙️ Configuration des Règles Visa
                <button class="btn btn-primary" style="float: right;" onclick="showToast('⏳ Fonctionnalité en cours de développement...')">➕ Nouvelle Règle</button>
            </div>
            
            <div class="grid">
                <div class="card">
                    <div class="card-header">🇪🇺 Schengen</div>
                    <ul style="list-style: none; padding: 0;">
                        <li style="padding: 0.5rem 0;"><strong>Tourisme C:</strong> 5 règles actives</li>
                        <li style="padding: 0.5rem 0;"><strong>Affaires C:</strong> 4 règles actives</li>
                        <li style="padding: 0.5rem 0;"><strong>Études D:</strong> 6 règles actives</li>
                    </ul>
                    <button class="btn btn-warning" onclick="showToast('⏳ Édition en cours de développement...')">Éditer</button>
                </div>
                
                <div class="card">
                    <div class="card-header">🇺🇸 USA</div>
                    <ul style="list-style: none; padding: 0;">
                        <li style="padding: 0.5rem 0;"><strong>B1/B2:</strong> 7 règles actives</li>
                        <li style="padding: 0.5rem 0;"><strong>F-1:</strong> 8 règles actives</li>
                        <li style="padding: 0.5rem 0;"><strong>J-1:</strong> 5 règles actives</li>
                    </ul>
                    <button class="btn btn-warning" onclick="showToast('⏳ Édition en cours de développement...')">Éditer</button>
                </div>
                
                <div class="card">
                    <div class="card-header">🇨🇦 Canada</div>
                    <ul style="list-style: none; padding: 0;">
                        <li style="padding: 0.5rem 0;"><strong>Visiteur:</strong> 6 règles actives</li>
                        <li style="padding: 0.5rem 0;"><strong>Études:</strong> 9 règles actives</li>
                        <li style="padding: 0.5rem 0;"><strong>Travail:</strong> 7 règles actives</li>
                    </ul>
                    <button class="btn btn-warning" onclick="showToast('⏳ Édition en cours de développement...')">Éditer</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Relances Tab -->
    <div id="relances" class="tab-content">
        <div class="card">
            <div class="card-header">📢 Système de Relances</div>
            
            <div class="alert alert-warning">
                <strong>⏳ Fonctionnalité en cours de développement</strong>
            </div>

            <table class="table">
                <thead>
                    <tr>
                        <th>Client</th>
                        <th>Dossier</th>
                        <th>Type Relance</th>
                        <th>Date Prévue</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 2rem;">
                            📋 Aucune relance programmée
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ✅ MODAL DÉTAILS CLIENT CORRIGÉE -->
<div id="clientModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>👤 Détails du Client</h2>
            <button class="modal-close" onclick="closeClientModal()">&times;</button>
        </div>
        <div class="modal-body" id="clientModalBody">
            <!-- Contenu chargé dynamiquement -->
        </div>
    </div>
</div>

<!-- ✅ MODAL DÉTAILS DOSSIER -->
<div id="dossierModal" class="modal">
    <div class="modal-content" style="max-width: 1000px;">
        <div class="modal-header">
            <h2>📁 <span id="dossierTitle">Dossier</span></h2>
            <button class="modal-close" onclick="closeDossierModal()">&times;</button>
        </div>
        <div class="modal-body" id="dossierModalBody">
            <!-- Contenu chargé dynamiquement -->
        </div>
    </div>
</div>

<!-- Profil Complet Modal -->
<div id="profilCompletModal" class="modal">
    <div class="modal-content" style="max-width: 900px;">
        <div class="modal-header">
            <h2>👤 Profil Client Complet</h2>
            <button class="modal-close" onclick="hideModal('profilCompletModal')">&times;</button>
        </div>
        <div class="modal-body">
            <div class="alert alert-warning">
                <strong>⏳ Fonctionnalité en cours de développement</strong><br>
                Cette interface permettra de saisir le profil complet du client pour une analyse d'éligibilité avancée.
            </div>
        </div>
    </div>
</div>

<script>
    // ==================== GESTION DES ONGLETS ====================
    function showTab(tabName) {
        document.querySelectorAll('.tab-content').forEach(tab => {
            tab.classList.remove('active');
        });
        document.querySelectorAll('.nav-tab').forEach(tab => {
            tab.classList.remove('active');
        });

        document.getElementById(tabName).classList.add('active');
        event.target.classList.add('active');

        // Charger les données de l'onglet
        if (tabName === 'clients') chargerClients();
        if (tabName === 'dossiers') chargerDossiers();
        if (tabName === 'dashboard') chargerStatistiques();
    }

    // ==================== CHARGEMENT DES DONNÉES ====================
    
    // Variable globale pour stocker les clients
    let clientsData = [];
    
    async function chargerClients() {
        try {
            console.log('🔍 Chargement des clients validés...');
            showToast('⏳ Chargement des clients...');
            
            const response = await fetch('/erp/api/clients', {
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            });
            
            console.log('📡 Response status:', response.status);
            
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            
            const data = await response.json();
            console.log('📦 Données reçues:', data);
            
            if (data.success) {
                // ✅ Stocker les données globalement
                clientsData = data.clients || [];
                console.log('💾 Données stockées:', clientsData.length, 'clients');
                
                afficherClients(clientsData);
                showToast(`✅ ${data.count || 0} client(s) validé(s) chargés`);
            } else {
                console.error('❌ Erreur API:', data.error);
                showToast('❌ ' + (data.error || 'Erreur inconnue'));
            }
        } catch (error) {
            console.error('❌ Erreur complète:', error);
            showToast('❌ Erreur de connexion: ' + error.message);
            
            document.getElementById('clientsTable').innerHTML = `
                <tr>
                    <td colspan="6" style="text-align: center; padding: 2rem; color: #e74c3c;">
                        ❌ Erreur de chargement<br>
                        <small>${error.message}</small><br>
                        <button class="btn btn-primary" onclick="chargerClients()" style="margin-top: 1rem;">🔄 Réessayer</button>
                    </td>
                </tr>
            `;
        }
    }

    function afficherClients(clients) {
        const tbody = document.getElementById('clientsTable');
        
        console.log('📊 Affichage de', clients.length, 'clients validés');
        
        if (!Array.isArray(clients)) {
            console.error('❌ clients n\'est pas un tableau:', clients);
            tbody.innerHTML = '<tr><td colspan="6" style="text-align: center; padding: 2rem; color: #e74c3c;">Erreur: données invalides</td></tr>';
            return;
        }
        
        if (clients.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="6" style="text-align: center; padding: 2rem;">
                        ℹ️ Aucun client validé<br>
                        <small style="color: #7f8c8d;">Les clients validés depuis le CRM apparaîtront ici</small>
                    </td>
                </tr>
            `;
            return;
        }

        tbody.innerHTML = clients.map((client, index) => {
            console.log(`📝 Client ${index + 1}:`, client.id, client.nom);
            
            return `
                <tr>
                    <td>
                        <strong>${client.nom || 'Inconnu'} ${client.prenom || ''}</strong><br>
                        <small style="color: #27ae60;">✅ Validé le ${client.date_validation ? formatDate(client.date_validation) : 'N/A'}</small>
                    </td>
                    <td>
                        ${client.telephone || 'Non renseigné'}<br>
                        <small style="color: #7f8c8d;">${client.email || 'Non renseigné'}</small>
                    </td>
                    <td>${client.pays_destination || 'N/A'}</td>
                    <td>${client.type_visa || 'N/A'}</td>
                    <td>${client.date_voyage ? formatDate(client.date_voyage) : 'Non défini'}</td>
                    <td>
                        <button class="btn btn-primary" onclick="voirClient(${client.id})" title="Voir les détails complets">
                            👁️ Voir
                        </button>
                        <button class="btn btn-success" onclick="validerClient(${client.id})" title="Créer le dossier">
                            ✅ Valider
                        </button>
                    </td>
                </tr>
            `;
        }).join('');
        
        console.log('✅ Clients affichés avec succès');
    }

    async function chargerDossiers() {
        try {
            console.log('🔍 Chargement des dossiers...');
            
            const response = await fetch('/erp/api/dossiers', {
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            });
            
            const data = await response.json();
            console.log('Dossiers reçus:', data);
            
            if (data.success) {
                afficherDossiers(data.dossiers);
            } else {
                showToast('❌ Erreur lors du chargement des dossiers');
            }
        } catch (error) {
            console.error('❌ Erreur:', error);
            showToast('❌ Erreur de connexion');
        }
    }

    function afficherDossiers(dossiers) {
        const tbody = document.getElementById('dossiersTable');
        
        if (!Array.isArray(dossiers) || dossiers.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="8" style="text-align: center; padding: 2rem;">
                        ℹ️ Aucun dossier créé
                    </td>
                </tr>
            `;
            return;
        }

        tbody.innerHTML = dossiers.map(dossier => `
            <tr>
                <td><strong>${dossier.uid || 'N/A'}</strong></td>
                <td>${dossier.nom || ''} ${dossier.prenoms || ''}</td>
                <td>${dossier.pays_destination || 'N/A'}</td>
                <td>${dossier.type_visa || 'N/A'}</td>
                <td><span class="badge-status badge-success">${dossier.statut || 'Nouveau'}</span></td>
                <td>${dossier.created_at ? formatDate(dossier.created_at) : 'N/A'}</td>
                <td>${dossier.rdv_ambassade ? formatDate(dossier.rdv_ambassade) : 'Non défini'}</td>
                <td>
                    <button class="btn btn-primary" onclick="voirDossier('${dossier.uid}')" title="Voir les détails">
                        👁️ Voir
                    </button>
                </td>
            </tr>
        `).join('');
    }

    async function chargerStatistiques() {
        try {
            const response = await fetch('/erp/api/statistiques', {
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            });
            
            const data = await response.json();
            
            if (data.success && data.stats) {
                document.getElementById('totalClients').textContent = data.stats.total_clients || 0;
                document.getElementById('dossiersApprouves').textContent = data.stats.dossiers_approuves || 0;
                document.getElementById('dossiersEnCours').textContent = data.stats.dossiers_en_cours || 0;
            }
        } catch (error) {
            console.error('❌ Erreur stats:', error);
        }
    }

    // ==================== VALIDATION CLIENT ====================
    
    async function validerClient(clientId) {
        if (!confirm('⚠️ Confirmer la validation ?\n\nCela créera automatiquement un dossier dans "Suivi des Dossiers".')) {
            return;
        }

        showToast('⏳ Création du dossier en cours...');

        try {
            const response = await fetch('/erp/api/valider-client', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ client_id: clientId })
            });

            const data = await response.json();

            if (data.success) {
            showToast('✅ Dossier créé avec succès !');
            
            alert(`🎉 DOSSIER CRÉÉ AVEC SUCCÈS !\n\n` +
                `Référence: ${data.dossier.uid}\n` +
                `Destination: ${data.validation.pays_destination}\n` +
                `Type de visa: ${data.validation.type_visa}\n\n` +
                `Le dossier est maintenant visible dans "Suivi des Dossiers"`);
            
            chargerClients();
            chargerStatistiques();
        }else {
                showToast('❌ ' + data.error);
            }
        } catch (error) {
            console.error('Erreur:', error);
            showToast('❌ Erreur lors de la validation');
        }
    }

    // ==================== MODAL CLIENT ====================
    
    function voirClient(id) {
        try {
            console.log('🔍 Ouverture modal pour client:', id);
            console.log('📊 Données disponibles:', clientsData.length, 'clients');
            
            const client = clientsData.find(c => c.id === parseInt(id));
            
            if (!client) {
                console.error('❌ Client introuvable avec ID:', id);
                showToast('❌ Client introuvable');
                return;
            }
            
            afficherModalClient(client);
            
        } catch (error) {
            console.error('❌ Erreur voirClient:', error);
            showToast('❌ Erreur: ' + error.message);
        }
    }

    function afficherModalClient(client) {
        console.log('📋 Affichage modal pour:', client.nom);
        
        const modalBody = document.getElementById('clientModalBody');
        
        modalBody.innerHTML = `
            <div class="detail-grid">
                <div class="detail-item">
                    <div class="detail-label">👤 Nom Complet</div>
                    <div class="detail-value">${client.nom || 'N/A'} ${client.prenom || ''}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">📊 Statut CRM</div>
                    <div class="detail-value">
                        <span class="badge-status badge-success">${client.statut_crm || 'Converti'}</span>
                    </div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">📞 Contact</div>
                    <div class="detail-value">${client.telephone || 'Non renseigné'}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">📧 Email</div>
                    <div class="detail-value">${client.email || 'Non renseigné'}</div>
                </div>
            </div>

            <div class="section-title">✈️ Projet de Voyage</div>
            <div class="detail-grid">
                <div class="detail-item">
                    <div class="detail-label">🌍 Destination</div>
                    <div class="detail-value">${client.pays_destination || 'N/A'}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">📋 Type de Visa</div>
                    <div class="detail-value">
                        <span class="badge-status badge-info">${client.type_visa || 'N/A'}</span>
                    </div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">📅 Date de Voyage</div>
                    <div class="detail-value">${client.date_voyage ? formatDate(client.date_voyage) : 'Non défini'}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">⏱️ Durée Séjour</div>
                    <div class="detail-value">${client.duree_sejour || 'N/A'}</div>
                </div>
            </div>

            <div class="section-title">📅 Rendez-vous</div>
            <div class="detail-grid">
                <div class="detail-item">
                    <div class="detail-label">🏛️ RDV Ambassade</div>
                    <div class="detail-value">${client.rdv_ambassade ? formatDate(client.rdv_ambassade) : 'Non défini'}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">🏢 RDV Bureau PSI</div>
                    <div class="detail-value">${client.rdv_bureau_psi ? formatDate(client.rdv_bureau_psi) : 'Non défini'}</div>
                </div>
            </div>
        `;
        
        document.getElementById('clientModal').classList.add('active');
        console.log('✅ Modal ouverte avec succès');
    }

    function closeClientModal() {
        document.getElementById('clientModal').classList.remove('active');
    }

    // Fermer avec Escape
    window.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeClientModal();
        }
    });

    // Fermer en cliquant en dehors
    window.addEventListener('click', function(event) {
        const modal = document.getElementById('clientModal');
        if (event.target === modal) {
            closeClientModal();
        }
    });

    // ==================== UTILITAIRES ====================
    
    function formatDate(dateStr) {
        if (!dateStr) return 'Non défini';
        return new Date(dateStr).toLocaleDateString('fr-FR');
    }

    function filterClients() {
        const searchTerm = document.getElementById('searchClient').value.toLowerCase();
        const rows = document.querySelectorAll('#clientsTable tr');
        
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(searchTerm) ? '' : 'none';
        });
    }

    function filterDossiers() {
        const statusFilter = document.getElementById('filterStatus').value;
        const rows = document.querySelectorAll('#dossiersTable tr');
        
        rows.forEach(row => {
            if (!statusFilter) {
                row.style.display = '';
                return;
            }
            
            const text = row.textContent;
            row.style.display = text.includes(statusFilter) ? '' : 'none';
        });
    }

    function showToast(message) {
        const toast = document.createElement('div');
        toast.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            background: ${message.includes('✅') ? '#27ae60' : message.includes('❌') ? '#e74c3c' : '#3498db'};
            color: white;
            padding: 1rem 2rem;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
            z-index: 10000;
            animation: slideIn 0.3s ease;
        `;
        toast.textContent = message;
        document.body.appendChild(toast);
        
        setTimeout(() => {
            toast.style.animation = 'slideOut 0.3s ease';
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    }

    // ==================== INITIALISATION ====================
    
    document.addEventListener('DOMContentLoaded', function() {
        chargerStatistiques();
        chargerClients();
    });

    // ==================== MODAL DOSSIER ====================

function voirDossier(uid) {
    try {
        console.log('📁 Ouverture modal pour dossier:', uid);
        showToast('⏳ Chargement du dossier...');
        
        fetch(`/erp/api/dossier/${uid}`, {
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                afficherModalDossier(data.dossier);
            } else {
                showToast('❌ ' + data.error);
            }
        })
        .catch(error => {
            console.error('❌ Erreur:', error);
            showToast('❌ Erreur lors du chargement du dossier');
        });
        
    } catch (error) {
        console.error('❌ Erreur voirDossier:', error);
        showToast('❌ Erreur: ' + error.message);
    }
}

// ==================== MODIFIER LA FONCTION afficherModalDossier ====================
function afficherModalDossier(dossier) {
    console.log('📋 Affichage modal pour dossier:', dossier.uid);
    
    document.getElementById('dossierTitle').textContent = `Dossier ${dossier.uid}`;
    
    const modalBody = document.getElementById('dossierModalBody');
    
    // Déterminer l'état de chaque étape
    const etapes = getEtapesDossier(dossier);
    
    modalBody.innerHTML = `
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
            <!-- Colonne gauche : Informations générales -->
            <div>
                <div class="section-title">📋 Informations Générales</div>
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">Référence</div>
                        <div class="info-value">${dossier.uid}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Client</div>
                        <div class="info-value">${dossier.nom} ${dossier.prenoms || ''}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Destination</div>
                        <div class="info-value">${dossier.pays_destination}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Type de visa</div>
                        <div class="info-value">
                            <span class="badge-status badge-info">${dossier.type_visa}</span>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Statut</div>
                        <div class="info-value">
                            <span class="badge-status ${getStatutClass(dossier.statut)}">${dossier.statut}</span>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Date création</div>
                        <div class="info-value">${formatDate(dossier.created_at)}</div>
                    </div>
                </div>

                <div class="section-title">✈️ Détails Voyage</div>
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">Date voyage</div>
                        <div class="info-value">${dossier.date_voyage ? formatDate(dossier.date_voyage) : 'Non défini'}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Durée séjour</div>
                        <div class="info-value">${dossier.duree_sejour || 'N/A'}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Type hébergement</div>
                        <div class="info-value">${dossier.type_hebergement || 'N/A'}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Type voyage</div>
                        <div class="info-value">${dossier.type_voyage || 'N/A'}</div>
                    </div>
                </div>

                <div class="section-title">📞 Contact</div>
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">Téléphone</div>
                        <div class="info-value">${dossier.contact}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Email</div>
                        <div class="info-value">${dossier.email || 'Non renseigné'}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Agent</div>
                        <div class="info-value">${dossier.agent}</div>
                    </div>
                </div>
            </div>

            <!-- Colonne droite : Timeline INTERACTIVE -->
            <div>
                <div class="section-title">🕐 Procédure & Timeline</div>
                <div class="timeline">
                    ${etapes.map(etape => {
                        let boutons = '';
                        
                        // Boutons pour l'étape RDV PSI
                        if (etape.label.includes('RDV à PSI Africa')) {
                            if (!dossier.rdv_bureau_psi) {
                                boutons = `<button class="btn btn-warning" style="margin-top: 0.5rem; padding: 0.4rem 0.8rem; font-size: 0.85rem;" onclick="planifierRDV('${dossier.uid}', 'psi')">📅 Planifier</button>`;
                            } else {
                                boutons = `
                                    <div style="margin-top: 0.5rem; display: flex; gap: 0.5rem;">
                                        <button class="btn btn-primary" style="padding: 0.4rem 0.8rem; font-size: 0.85rem;" onclick="planifierRDV('${dossier.uid}', 'psi')">✏️ Modifier</button>
                                        <button class="btn btn-success" style="padding: 0.4rem 0.8rem; font-size: 0.85rem;" onclick="confirmerRDV('${dossier.uid}', 'psi')">✅ Confirmer</button>
                                    </div>
                                `;
                            }
                        }
                        
                        // Boutons pour l'étape RDV Ambassade
                        if (etape.label.includes('RDV Ambassade')) {
                            if (!dossier.rdv_ambassade) {
                                boutons = `<button class="btn btn-warning" style="margin-top: 0.5rem; padding: 0.4rem 0.8rem; font-size: 0.85rem;" onclick="planifierRDV('${dossier.uid}', 'ambassade')">📅 Planifier</button>`;
                            } else {
                                boutons = `
                                    <div style="margin-top: 0.5rem; display: flex; gap: 0.5rem;">
                                        <button class="btn btn-primary" style="padding: 0.4rem 0.8rem; font-size: 0.85rem;" onclick="planifierRDV('${dossier.uid}', 'ambassade')">✏️ Modifier</button>
                                        <button class="btn btn-success" style="padding: 0.4rem 0.8rem; font-size: 0.85rem;" onclick="confirmerRDV('${dossier.uid}', 'ambassade')">✅ Confirmer</button>
                                    </div>
                                `;
                            }
                        }
                        
                        return `
                            <div class="timeline-item ${etape.class}">
                                <strong>${etape.icon} ${etape.label}</strong>
                                <div class="timeline-date">${etape.date}</div>
                                ${etape.details ? `<div style="font-size: 0.875rem; color: #7f8c8d; margin-top: 0.25rem;">${etape.details}</div>` : ''}
                                ${boutons}
                            </div>
                        `;
                    }).join('')}
                </div>
            </div>
        </div>

        <!-- Boutons d'action -->
        <div class="action-buttons">
            <button class="btn btn-primary" onclick="changerStatutDossier('${dossier.uid}')">
                🔄 Changer Statut
            </button>
            <button class="btn btn-primary" onclick="voirChecklist('${dossier.uid}')">
                📋 Voir Checklist
            </button>
            <button class="btn btn-success" onclick="genererCourriers('${dossier.uid}')">
                📧 Générer Courriers
            </button>
        </div>
    `;
    
    document.getElementById('dossierModal').classList.add('active');
    console.log('✅ Modal dossier ouverte avec succès');
}

// Remplacer les anciennes fonctions par de vrais appels
function changerStatut(uid) {
    changerStatutDossier(uid);
}

function planifierRDV(uid) {
    showToast('⚠️ Utilisez les boutons dans la timeline pour planifier les RDV');
}

function getEtapesDossier(dossier) {
    // Vérifier si les documents sont complets
    const statusDocs = verifierDocumentsComplets(dossier.uid);
    
    // Déterminer quelle étape est actuelle selon le statut
    let currentStep = 0;
    
    switch(dossier.statut) {
        case 'Nouveau':
            currentStep = 0;
            break;
        case 'Documents validés':
        case 'En préparation':
            currentStep = 1;
            break;
        case 'RDV PSI planifié':
            currentStep = 2;
            break;
        case 'RDV Ambassade planifié':
        case 'En attente RDV':
            currentStep = 3;
            break;
        case 'Dossier soumis':
        case 'En cours de traitement':
            currentStep = 4;
            break;
        case 'Décision reçue':
            currentStep = 5;
            break;
        case 'Approuvé':
        case 'Refusé':
        case 'Complété':
            currentStep = 6;
            break;
        default:
            currentStep = 0;
    }
    
    // ✅ SI TOUS LES DOCUMENTS SONT FOURNIS, AVANCER À L'ÉTAPE 1 minimum
    if (statusDocs.isComplete && currentStep === 0) {
        currentStep = 1;
    }
    
    const etapes = [
        {
            label: 'Création dossier',
            date: formatDate(dossier.created_at),
            class: 'completed',
            icon: '📋'
        },
        {
            label: 'Validation documents de voyage',
            date: statusDocs.isComplete 
                ? `✅ Tous les documents fournis (${statusDocs.checked}/${statusDocs.total})` 
                : currentStep >= 1 
                    ? (dossier.validation_docs_at ? formatDate(dossier.validation_docs_at) : formatDate(dossier.created_at)) 
                    : `⏳ En attente (${statusDocs.checked}/${statusDocs.total})`,
            class: statusDocs.isComplete 
                ? 'completed' 
                : currentStep > 1 
                    ? 'completed' 
                    : (currentStep === 1 ? 'current' : 'pending'),
            icon: statusDocs.isComplete ? '✅' : '📄',
            details: !statusDocs.isComplete && statusDocs.total > 0 
                ? `Progression: ${statusDocs.percentage}%` 
                : null
        },
        {
            label: 'RDV à PSI Africa',
            date: dossier.rdv_bureau_psi ? formatDate(dossier.rdv_bureau_psi) : (currentStep >= 2 ? 'En attente de planification' : 'À venir'),
            class: currentStep > 2 ? 'completed' : (currentStep === 2 ? 'current' : 'pending'),
            icon: '🏢'
        },
        {
            label: 'RDV Ambassade',
            date: dossier.rdv_ambassade ? formatDate(dossier.rdv_ambassade) : (currentStep >= 3 ? 'En attente de planification' : 'À venir'),
            class: currentStep > 3 ? 'completed' : (currentStep === 3 ? 'current' : 'pending'),
            icon: '🏛️'
        },
        {
            label: 'Soumission dossier',
            date: currentStep >= 4 ? (dossier.soumission_at ? formatDate(dossier.soumission_at) : 'En cours') : 'À venir',
            class: currentStep > 4 ? 'completed' : (currentStep === 4 ? 'current' : 'pending'),
            icon: '📤'
        },
        {
            label: 'Décision',
            date: currentStep >= 5 ? (dossier.decision_at ? formatDate(dossier.decision_at) : 'En attente') : 'À venir',
            class: currentStep > 5 ? 'completed' : (currentStep === 5 ? 'current' : 'pending'),
            icon: '⚖️'
        },
        {
            label: 'Conduite à tenir',
            date: currentStep >= 6 ? formatDate(dossier.updated_at) : 'À venir',
            class: currentStep === 6 ? 'completed' : 'pending',
            icon: '🎯',
            details: getConduiteATenir(dossier)
        }
    ];
    
    return etapes;
}

// Fonction pour déterminer la conduite à tenir selon le statut
function getConduiteATenir(dossier) {
    const conduites = {
        'Approuvé': '✅ Visa approuvé - Récupérer le passeport',
        'Refusé': '❌ Visa refusé - Analyser les motifs',
        'En attente': '⏳ En attente - Préparer les documents complémentaires',
        'Nouveau': '📋 Préparer le dossier',
        'En cours': '⏳ Suivre l\'évolution du dossier'
    };
    
    return conduites[dossier.statut] || '📋 Suivre les instructions de l\'agent';
}

function getStatutClass(statut) {
    const classes = {
        'Nouveau': 'badge-info',
        'En cours': 'badge-info',
        'Approuvé': 'badge-success',
        'Refusé': 'badge-danger',
        'En attente': 'badge-warning'
    };
    return classes[statut] || 'badge-info';
}

function closeDossierModal() {
    document.getElementById('dossierModal').classList.remove('active');
}

// Fonctions d'actions (à implémenter selon vos besoins)
function planifierRDV(uid) {
    showToast('⏳ Fonctionnalité en cours de développement...');
}

function voirChecklist(uid) {
    showToast('⏳ Fonctionnalité en cours de développement...');
}

function genererCourriers(uid) {
    showToast('⏳ Fonctionnalité en cours de développement...');
}

function changerStatut(uid) {
    showToast('⏳ Fonctionnalité en cours de développement...');
}

// Fermer avec Escape
window.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeDossierModal();
    }
});

// Fermer en cliquant en dehors
window.addEventListener('click', function(event) {
    const modal = document.getElementById('dossierModal');
    if (event.target === modal) {
        closeDossierModal();
    }
});

// ==================== PROFILAGE VISA ====================

async function chargerClientsProfilage() {
    try {
        const response = await fetch('/erp/api/clients', {
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });
        
        const data = await response.json();
        
        if (data.success) {
            const select = document.getElementById('profilageClient');
            select.innerHTML = '<option value="">Choisir un client...</option>';
            
            data.clients.forEach(client => {
                const option = document.createElement('option');
                option.value = client.id;
                option.textContent = `${client.nom} ${client.prenom} - ${client.pays_destination}`;
                option.dataset.client = JSON.stringify(client);
                select.appendChild(option);
            });
        }
    } catch (error) {
        console.error('Erreur chargement clients profilage:', error);
    }
}

// ==================== CORRECTION FONCTION chargerProfilClient ====================
function chargerProfilClient() {
    const select = document.getElementById('profilageClient');
    const clientId = select.value;
    
    console.log('👤 Chargement profil client:', clientId);
    
    if (!clientId) {
        document.getElementById('eligibilityResults').style.display = 'none';
        document.getElementById('dossiersSectionProfilage').style.display = 'none';
        return;
    }
    
    const option = select.options[select.selectedIndex];
    
    if (!option.dataset.client) {
        console.error('❌ Données client manquantes dans le dataset');
        showToast('❌ Erreur: données client manquantes');
        return;
    }
    
    let client;
    try {
        client = JSON.parse(option.dataset.client);
        console.log('✅ Client parsé:', client);
    } catch (error) {
        console.error('❌ Erreur parsing client:', error);
        showToast('❌ Erreur lors du chargement du profil');
        return;
    }
    
    // ✅ PRÉ-REMPLIR AUTOMATIQUEMENT la destination
    if (client.pays_destination) {
        document.getElementById('destinationVisa').value = client.pays_destination;
        updateTypesVisa();
        
        setTimeout(() => {
            if (client.type_visa) {
                const typeSelect = document.getElementById('typeVisa');
                for (let i = 0; i < typeSelect.options.length; i++) {
                    if (typeSelect.options[i].value === client.type_visa || 
                        typeSelect.options[i].text.includes(client.type_visa)) {
                        typeSelect.selectedIndex = i;
                        break;
                    }
                }
            }
        }, 100);
    }
    
    // ✅ PRÉ-REMPLIR la durée de séjour
    if (client.duree_sejour) {
        const jours = parseInt(client.duree_sejour);
        if (!isNaN(jours)) {
            document.getElementById('dureePrevue').value = jours;
        }
    }
    
    // ✅ PRÉ-REMPLIR le type de voyage
    if (client.type_voyage) {
        const typeVoyageSelect = document.getElementById('typeVoyage');
        for (let i = 0; i < typeVoyageSelect.options.length; i++) {
            if (typeVoyageSelect.options[i].value === client.type_voyage) {
                typeVoyageSelect.selectedIndex = i;
                break;
            }
        }
    }
    
    // ✅ AFFICHER l'aperçu profil - VERSION SIMPLIFIÉE
    document.getElementById('apercuProfil').innerHTML = `
        <div style="padding: 1.5rem;">
            <div style="margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 2px solid #3498db;">
                <h3 style="color: #2c3e50; margin-bottom: 0.5rem; font-size: 1.3rem;">
                    ${client.nom} ${client.prenom || ''}
                </h3>
                <span class="badge-status badge-success">✅ Client validé CRM</span>
            </div>
            
            <div style="background: white; padding: 1.5rem; border-radius: 8px; border-left: 4px solid #3498db;">
                <h4 style="color: #2c3e50; margin-bottom: 1rem; font-size: 1.1rem;">🌍 Projet de voyage</h4>
                <div style="display: grid; gap: 1rem;">
                    <div>
                        <div style="font-size: 0.75rem; color: #7f8c8d; text-transform: uppercase; font-weight: 600; margin-bottom: 0.25rem;">Destination</div>
                        <div style="font-weight: 600; color: #2c3e50; font-size: 1.2rem;">${client.pays_destination}</div>
                    </div>
                    
                    <div>
                        <div style="font-size: 0.75rem; color: #7f8c8d; text-transform: uppercase; font-weight: 600; margin-bottom: 0.25rem;">Type de visa</div>
                        <div style="font-weight: 600; color: #2c3e50; font-size: 1.05rem;">${client.type_visa}</div>
                    </div>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div>
                            <div style="font-size: 0.75rem; color: #7f8c8d; text-transform: uppercase; font-weight: 600; margin-bottom: 0.25rem;">Date voyage</div>
                            <div style="font-weight: 500; color: #2c3e50;">${client.date_voyage ? formatDate(client.date_voyage) : 'Non défini'}</div>
                        </div>
                        
                        <div>
                            <div style="font-size: 0.75rem; color: #7f8c8d; text-transform: uppercase; font-weight: 600; margin-bottom: 0.25rem;">Durée séjour</div>
                            <div style="font-weight: 500; color: #2c3e50;">${client.duree_sejour || 'Non défini'}</div>
                        </div>
                    </div>
                    
                    <div>
                        <div style="font-size: 0.75rem; color: #7f8c8d; text-transform: uppercase; font-weight: 600; margin-bottom: 0.25rem;">Type de voyage</div>
                        <div style="font-weight: 500; color: #2c3e50;">${client.type_voyage || 'Non défini'}</div>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    // ✅ CHARGER et AFFICHER les dossiers du client
    chargerDossiersClient(client.id);
    
    // Afficher la section
    document.getElementById('eligibilityResults').style.display = 'block';
    
    // Scroll
    setTimeout(() => {
        document.getElementById('eligibilityResults').scrollIntoView({ behavior: 'smooth', block: 'start' });
    }, 100);
    
    showToast('✅ Profil client chargé');
}

function updateTypesVisa() {
    const destination = document.getElementById('destinationVisa').value;
    const typeSelect = document.getElementById('typeVisa');
    
    const typesParDestination = {
        'France': ['Tourisme C', 'Affaires C', 'Études D', 'Visite familiale', 'Transit A'],
        'Belgique': ['Tourisme C', 'Affaires C', 'Études D', 'Visite familiale'],
        'Espagne': ['Tourisme C', 'Affaires C', 'Études D', 'Visite familiale'],
        'Portugal': ['Tourisme C', 'Affaires C', 'Études D', 'Visite familiale'],
        'Suisse': ['Tourisme C', 'Affaires C', 'Études D'],
        'Allemagne': ['Tourisme C', 'Affaires C', 'Études D', 'Visite familiale'],
        'Italie': ['Tourisme C', 'Affaires C', 'Études D', 'Visite familiale'],
        'Pologne': ['Tourisme C', 'Affaires C', 'Études D'],
        'USA': ['B1/B2 Tourisme/Affaires', 'F-1 Études', 'J-1 Échange', 'H-1B Travail'],
        'Canada': ['Visiteur', 'Études', 'Travail', 'Transit'],
        'Chine': ['L Tourisme', 'M Affaires', 'X Études', 'Z Travail'],
        'Dubai': ['Tourisme 30j', 'Tourisme 90j', 'Affaires', 'Transit'],
        'Singapour': ['Tourisme', 'Affaires', 'Études'],
        'Japon': ['Tourisme', 'Affaires', 'Études', 'Travail'],
        'Maroc': ['Court séjour', 'Long séjour'],
        'Egypte': ['Tourisme', 'Affaires'],
        'Afrique du Sud': ['Tourisme', 'Affaires', 'Études'],
        'Tanzanie': ['Tourisme', 'Affaires'],
        'Australie': ['Visiteur', 'Études', 'Travail'],
        'Nouvelle-Zelande': ['Visiteur', 'Études', 'Travail']
    };
    
    typeSelect.innerHTML = '<option value="">Choisir...</option>';
    
    const types = typesParDestination[destination] || ['Tourisme', 'Affaires', 'Études'];
    
    types.forEach(type => {
        const option = document.createElement('option');
        option.value = type;
        option.textContent = type;
        typeSelect.appendChild(option);
    });
}

function lancerProfilageAvance() {
    const clientId = document.getElementById('profilageClient').value;
    const destination = document.getElementById('destinationVisa').value;
    const typeVisa = document.getElementById('typeVisa').value;
    const dureePrevue = document.getElementById('dureePrevue').value;
    const typeVoyage = document.getElementById('typeVoyage').value;
    
    if (!clientId) {
        showToast('⚠️ Veuillez sélectionner un client');
        return;
    }
    
    if (!destination || !typeVisa) {
        showToast('⚠️ Veuillez sélectionner une destination et un type de visa');
        return;
    }
    
    showToast('⏳ Analyse d\'éligibilité en cours...');
    
    // Simulation d'analyse
    setTimeout(() => {
        const score = Math.floor(Math.random() * 30) + 70;
        const verdict = score >= 85 ? 'favorable' : score >= 70 ? 'mitige' : 'defavorable';
        
        afficherResultatsProfilage({
            destination: destination,
            typeVisa: typeVisa,
            dureePrevue: dureePrevue,
            typeVoyage: typeVoyage,
            score: score,
            verdict: verdict,
            raisons: [
                '✅ Dossier CRM validé et complet',
                '✅ Destination et type de visa cohérents',
                '✅ Situation professionnelle stable',
                score >= 85 ? '✅ Tous les critères remplis' : '⚠️ Quelques améliorations possibles'
            ],
            ameliorations: [
                { action: 'Souscrire une assurance voyage', points: '+10' },
                { action: 'Obtenir une lettre d\'invitation', points: '+8' },
                { action: 'Fournir relevés bancaires 6 mois', points: '+5' }
            ]
        });
    }, 2000);
}

function afficherResultatsProfilage(resultats) {
    const couleurScore = resultats.verdict === 'favorable' ? 'vert' : 
                         resultats.verdict === 'mitige' ? 'orange' : 'rouge';
    
    const html = `
        <div class="card">
            <div class="card-header">🎯 Résultats du Profilage - ${resultats.destination} (${resultats.typeVisa})</div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                <!-- Colonne gauche : Score et raisons -->
                <div>
                    <div class="verdict-badge verdict-${resultats.verdict}">
                        <div style="font-size: 3rem; margin-bottom: 0.5rem; font-weight: bold;">
                            ${resultats.score}/100
                        </div>
                        <div style="font-size: 1.2rem; letter-spacing: 2px;">${resultats.verdict.toUpperCase()}</div>
                    </div>
                    
                    <div style="margin-top: 1.5rem;">
                        <div class="score-bar">
                            <div class="score-fill ${couleurScore}" style="width: ${resultats.score}%"></div>
                        </div>
                    </div>
                    
                    <h4 style="margin-top: 2rem; color: #2c3e50;">📋 Points Clés</h4>
                    <ul style="list-style: none; padding: 0;">
                        ${resultats.raisons.map(r => `
                            <li style="padding: 0.5rem 0; border-bottom: 1px solid #ecf0f1;">${r}</li>
                        `).join('')}
                    </ul>
                    
                    <div style="margin-top: 1.5rem; padding: 1rem; background: #e8f5e9; border-radius: 8px; border-left: 4px solid #27ae60;">
                        <strong>📊 Informations voyage:</strong><br>
                        <small style="color: #555;">
                            Durée: ${resultats.dureePrevue} jours | Type: ${resultats.typeVoyage}
                        </small>
                    </div>
                </div>
                
                <!-- Colonne droite : Améliorations -->
                <div>
                    <h4 style="color: #2c3e50;">🚀 Actions d'Amélioration</h4>
                    ${resultats.ameliorations.map(a => `
                        <div class="amelioration-item">
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <span>${a.action}</span>
                                <span style="color: #27ae60; font-weight: bold;">${a.points}</span>
                            </div>
                        </div>
                    `).join('')}
                    
                    <div style="margin-top: 2rem; padding-top: 2rem; border-top: 2px solid #ecf0f1;">
                        <button class="btn btn-success" style="width: 100%; padding: 1rem; font-size: 1.1rem;" onclick="creerDossierDepuisProfilage()">
                            ✅ Créer Dossier Maintenant
                        </button>
                        
                        <button class="btn btn-primary" style="width: 100%; margin-top: 0.5rem;" onclick="telechargerRapport()">
                            📄 Télécharger Rapport PDF
                        </button>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    document.getElementById('resultatsProfilage').innerHTML = html;
    document.getElementById('resultatsProfilage').style.display = 'block';
    
    // Scroll vers les résultats
    document.getElementById('resultatsProfilage').scrollIntoView({ behavior: 'smooth', block: 'start' });
    
    showToast('✅ Analyse terminée !');
}

function creerDossierDepuisProfilage() {
    const clientId = document.getElementById('profilageClient').value;
    if (clientId) {
        validerClient(clientId);
    }
}

function hideModal(modalId) {
    document.getElementById(modalId).classList.remove('active');
}

function showModal(modalId) {
    document.getElementById(modalId).classList.add('active');
}

function showTab(tabName) {
    document.querySelectorAll('.tab-content').forEach(tab => {
        tab.classList.remove('active');
    });
    document.querySelectorAll('.nav-tab').forEach(tab => {
        tab.classList.remove('active');
    });

    document.getElementById(tabName).classList.add('active');
    event.target.classList.add('active');

    // Charger les données de l'onglet
    if (tabName === 'clients') chargerClients();
    if (tabName === 'dossiers') chargerDossiers();
    if (tabName === 'dashboard') chargerStatistiques();
    if (tabName === 'profilage') chargerClientsProfilage(); // ✅ Nouveau
}

// ==================== FONCTION MANQUANTE : Charger les dossiers d'un client ====================
async function chargerDossiersClient(clientId) {
    try {
        console.log('📋 Chargement des dossiers pour client:', clientId);
        
        // Récupérer les informations du client pour obtenir sa situation professionnelle et statut matrimonial
        const select = document.getElementById('profilageClient');
        const option = select.options[select.selectedIndex];
        let client = null;
        
        if (option && option.dataset.client) {
            client = JSON.parse(option.dataset.client);
        }
        
        const response = await fetch('/erp/api/dossiers', {
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });
        
        const data = await response.json();
        
        if (data.success) {
            const dossiers = data.dossiers.filter(d => d.crm_client_id == clientId);
            
            console.log('📦 Dossiers trouvés:', dossiers.length);
            
            // Afficher la section dossiers
            document.getElementById('dossiersSectionProfilage').style.display = 'block';
            
            let html = '';
            
            // ✅ 1. DOCUMENTS PROFESSIONNELS
            if (client && client.situation_professionnelle) {
                html += afficherChecklistDocuments(client.situation_professionnelle, 'professionnel');
            }
            
            // ✅ 2. DOCUMENTS MATRIMONIAUX
            if (client && client.statut_matrimonial) {
                html += afficherChecklistDocumentsMatrimoniaux(client.statut_matrimonial);
            }
            
            // ✅ 3. RÉCAPITULATIF GLOBAL
            if (client && (client.situation_professionnelle || client.statut_matrimonial)) {
                html += afficherRecapitulatifGlobal(client);
            }
            
            // ✅ 4. DOSSIERS EXISTANTS
            if (dossiers.length > 0) {
                html += `
                    <div class="card" style="margin-top: 1.5rem;">
                        <div class="card-header">📁 Dossiers Existants (${dossiers.length})</div>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Référence</th>
                                    <th>Destination</th>
                                    <th>Type Visa</th>
                                    <th>Statut</th>
                                    <th>Date création</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${dossiers.map(d => `
                                    <tr>
                                        <td><strong>${d.uid}</strong></td>
                                        <td>${d.pays_destination}</td>
                                        <td>${d.type_visa}</td>
                                        <td><span class="badge-status badge-success">${d.statut}</span></td>
                                        <td>${formatDate(d.created_at)}</td>
                                        <td>
                                            <button class="btn btn-primary" onclick="voirDossier('${d.uid}')" title="Voir les détails">
                                                👁️ Voir
                                            </button>
                                        </td>
                                    </tr>
                                `).join('')}
                            </tbody>
                        </table>
                    </div>
                `;
            }
            
            // Si aucune information
            if (!html) {
                html = `
                    <div class="alert alert-warning">
                        <strong>ℹ️ Informations manquantes</strong><br>
                        Ce client n'a pas de situation professionnelle ou de statut matrimonial défini.
                    </div>
                `;
            }
            
            document.getElementById('dossiersClientContent').innerHTML = html;
        }
        
    } catch (error) {
        console.error('❌ Erreur chargement dossiers client:', error);
        document.getElementById('dossiersSectionProfilage').style.display = 'none';
    }
}

const documentsParSituation = {
    // ===== SELON LA CAPTURE D'ÉCRAN DU CRM =====
    
    // "Salarié privé" - EXACTEMENT comme dans le CRM
    'Salarié privé': [
        { nom: 'Bulletin de salaire (3 derniers)', obligatoire: true, categorie: 'Revenus' },
        { nom: 'Attestation de travail', obligatoire: true, categorie: 'Emploi' },
        { nom: 'CNPS', obligatoire: true, categorie: 'Sécurité sociale' },
        { nom: 'Congés', obligatoire: true, categorie: 'Emploi' },
        { nom: '3 relevés bancaires', obligatoire: true, categorie: 'Financier' },
        { nom: 'Attestation solde +3M', obligatoire: true, categorie: 'Financier' }
    ],
    
    // Variations possibles de "Salarié privé"
    'Salarie prive': [
        { nom: 'Bulletin de salaire (3 derniers)', obligatoire: true, categorie: 'Revenus' },
        { nom: 'Attestation de travail', obligatoire: true, categorie: 'Emploi' },
        { nom: 'CNPS', obligatoire: true, categorie: 'Sécurité sociale' },
        { nom: 'Congés', obligatoire: true, categorie: 'Emploi' },
        { nom: '3 relevés bancaires', obligatoire: true, categorie: 'Financier' },
        { nom: 'Attestation solde +3M', obligatoire: true, categorie: 'Financier' }
    ],
    'salarie prive': [
        { nom: 'Bulletin de salaire (3 derniers)', obligatoire: true, categorie: 'Revenus' },
        { nom: 'Attestation de travail', obligatoire: true, categorie: 'Emploi' },
        { nom: 'CNPS', obligatoire: true, categorie: 'Sécurité sociale' },
        { nom: 'Congés', obligatoire: true, categorie: 'Emploi' },
        { nom: '3 relevés bancaires', obligatoire: true, categorie: 'Financier' },
        { nom: 'Attestation solde +3M', obligatoire: true, categorie: 'Financier' }
    ],
    
    // "Fonctionnaire" - EXACTEMENT comme dans le CRM
    'Fonctionnaire': [
        { nom: 'Bulletins de salaire', obligatoire: true, categorie: 'Revenus' },
        { nom: 'Attestation de travail', obligatoire: true, categorie: 'Emploi' },
        { nom: 'CGRAE', obligatoire: true, categorie: 'Sécurité sociale' },
        { nom: 'Congés', obligatoire: true, categorie: 'Emploi' },
        { nom: 'Autorisation sortie territoire', obligatoire: true, categorie: 'Administratif' },
        { nom: 'Attestation de prise de fonction', obligatoire: true, categorie: 'Emploi' },
        { nom: 'Reprise de poste', obligatoire: true, categorie: 'Emploi' },
        { nom: 'Espace fonctionnaire', obligatoire: true, categorie: 'Administratif' },
        { nom: '3 relevés bancaires', obligatoire: true, categorie: 'Financier' },
        { nom: 'Solde +3M', obligatoire: true, categorie: 'Financier' }
    ],
    'fonctionnaire': [
        { nom: 'Bulletins de salaire', obligatoire: true, categorie: 'Revenus' },
        { nom: 'Attestation de travail', obligatoire: true, categorie: 'Emploi' },
        { nom: 'CGRAE', obligatoire: true, categorie: 'Sécurité sociale' },
        { nom: 'Congés', obligatoire: true, categorie: 'Emploi' },
        { nom: 'Autorisation sortie territoire', obligatoire: true, categorie: 'Administratif' },
        { nom: 'Attestation de prise de fonction', obligatoire: true, categorie: 'Emploi' },
        { nom: 'Reprise de poste', obligatoire: true, categorie: 'Emploi' },
        { nom: 'Espace fonctionnaire', obligatoire: true, categorie: 'Administratif' },
        { nom: '3 relevés bancaires', obligatoire: true, categorie: 'Financier' },
        { nom: 'Solde +3M', obligatoire: true, categorie: 'Financier' }
    ],
    
    // "Commerçant" - EXACTEMENT comme dans le CRM
    'Commerçant': [
        { nom: 'Registre commerce (authentifié)', obligatoire: true, categorie: 'Entreprise' },
        { nom: 'DFE (Déclaration Fiscale d\'Établissement)', obligatoire: true, categorie: 'Fiscal' },
        { nom: '3 relevés bancaires', obligatoire: true, categorie: 'Financier' },
        { nom: 'Solde +3M', obligatoire: true, categorie: 'Financier' }
    ],
    'Commercant': [
        { nom: 'Registre commerce (authentifié)', obligatoire: true, categorie: 'Entreprise' },
        { nom: 'DFE (Déclaration Fiscale d\'Établissement)', obligatoire: true, categorie: 'Fiscal' },
        { nom: '3 relevés bancaires', obligatoire: true, categorie: 'Financier' },
        { nom: 'Solde +3M', obligatoire: true, categorie: 'Financier' }
    ],
    
    // "Chef d'entreprise" - EXACTEMENT comme dans le CRM
    'Chef d\'entreprise': [
        { nom: 'Registre commerce (authentifié)', obligatoire: true, categorie: 'Entreprise' },
        { nom: 'DFE (Déclaration Fiscale d\'Établissement)', obligatoire: true, categorie: 'Fiscal' },
        { nom: 'Statuts société', obligatoire: true, categorie: 'Entreprise' },
        { nom: 'CNPS', obligatoire: true, categorie: 'Sécurité sociale' },
        { nom: 'ARF (Attestation Régularité Fiscale)', obligatoire: true, categorie: 'Fiscal' },
        { nom: '3 relevés bancaires', obligatoire: true, categorie: 'Financier' },
        { nom: 'Solde +3M', obligatoire: true, categorie: 'Financier' }
    ],
    'Chef d entreprise': [
        { nom: 'Registre commerce (authentifié)', obligatoire: true, categorie: 'Entreprise' },
        { nom: 'DFE (Déclaration Fiscale d\'Établissement)', obligatoire: true, categorie: 'Fiscal' },
        { nom: 'Statuts société', obligatoire: true, categorie: 'Entreprise' },
        { nom: 'CNPS', obligatoire: true, categorie: 'Sécurité sociale' },
        { nom: 'ARF (Attestation Régularité Fiscale)', obligatoire: true, categorie: 'Fiscal' },
        { nom: '3 relevés bancaires', obligatoire: true, categorie: 'Financier' },
        { nom: 'Solde +3M', obligatoire: true, categorie: 'Financier' }
    ],
    
    // "Retraité" - EXACTEMENT comme dans le CRM
    'Retraité': [
        { nom: 'Pensions (3 derniers)', obligatoire: true, categorie: 'Revenus' },
        { nom: 'Certificat retraite', obligatoire: true, categorie: 'Administratif' },
        { nom: 'Relevé bancaire +3M', obligatoire: true, categorie: 'Financier' }
    ],
    'Retraite': [
        { nom: 'Pensions (3 derniers)', obligatoire: true, categorie: 'Revenus' },
        { nom: 'Certificat retraite', obligatoire: true, categorie: 'Administratif' },
        { nom: 'Relevé bancaire +3M', obligatoire: true, categorie: 'Financier' }
    ],
    
    // ✅ "Étudiant/Élève" - EXACTEMENT comme dans le CRM (VU DANS LA CAPTURE)
    'Étudiant/Élève': [
        { nom: 'Attestation fréquentation', obligatoire: true, categorie: 'Scolarité' },
        { nom: 'Reçu inscription', obligatoire: true, categorie: 'Scolarité' },
        { nom: 'Carte scolaire/étudiante', obligatoire: true, categorie: 'Scolarité' }
    ],
    // Variations possibles
    'Etudiant/Eleve': [
        { nom: 'Attestation fréquentation', obligatoire: true, categorie: 'Scolarité' },
        { nom: 'Reçu inscription', obligatoire: true, categorie: 'Scolarité' },
        { nom: 'Carte scolaire/étudiante', obligatoire: true, categorie: 'Scolarité' }
    ],
    'etudiant/eleve': [
        { nom: 'Attestation fréquentation', obligatoire: true, categorie: 'Scolarité' },
        { nom: 'Reçu inscription', obligatoire: true, categorie: 'Scolarité' },
        { nom: 'Carte scolaire/étudiante', obligatoire: true, categorie: 'Scolarité' }
    ],
    'Étudiant/élève': [
        { nom: 'Attestation fréquentation', obligatoire: true, categorie: 'Scolarité' },
        { nom: 'Reçu inscription', obligatoire: true, categorie: 'Scolarité' },
        { nom: 'Carte scolaire/étudiante', obligatoire: true, categorie: 'Scolarité' }
    ],
    'Etudiant': [
        { nom: 'Attestation fréquentation', obligatoire: true, categorie: 'Scolarité' },
        { nom: 'Reçu inscription', obligatoire: true, categorie: 'Scolarité' },
        { nom: 'Carte scolaire/étudiante', obligatoire: true, categorie: 'Scolarité' }
    ],
    'etudiant': [
        { nom: 'Attestation fréquentation', obligatoire: true, categorie: 'Scolarité' },
        { nom: 'Reçu inscription', obligatoire: true, categorie: 'Scolarité' },
        { nom: 'Carte scolaire/étudiante', obligatoire: true, categorie: 'Scolarité' }
    ],
    'Élève': [
        { nom: 'Attestation fréquentation', obligatoire: true, categorie: 'Scolarité' },
        { nom: 'Reçu inscription', obligatoire: true, categorie: 'Scolarité' },
        { nom: 'Carte scolaire/étudiante', obligatoire: true, categorie: 'Scolarité' }
    ],
    'Eleve': [
        { nom: 'Attestation fréquentation', obligatoire: true, categorie: 'Scolarité' },
        { nom: 'Reçu inscription', obligatoire: true, categorie: 'Scolarité' },
        { nom: 'Carte scolaire/étudiante', obligatoire: true, categorie: 'Scolarité' }
    ],
    
    // "Sans emploi" - EXACTEMENT comme dans le CRM
    'Sans emploi': [
        { nom: 'Garant - Prise en charge légalisée', obligatoire: true, categorie: 'Garant' },
        { nom: 'Garant - CNI', obligatoire: true, categorie: 'Garant' },
        { nom: 'Garant - Relevés bancaires', obligatoire: true, categorie: 'Garant' },
        { nom: 'Garant - Preuve activité professionnelle', obligatoire: true, categorie: 'Garant' }
    ],
    'sans emploi': [
        { nom: 'Garant - Prise en charge légalisée', obligatoire: true, categorie: 'Garant' },
        { nom: 'Garant - CNI', obligatoire: true, categorie: 'Garant' },
        { nom: 'Garant - Relevés bancaires', obligatoire: true, categorie: 'Garant' },
        { nom: 'Garant - Preuve activité professionnelle', obligatoire: true, categorie: 'Garant' }
    ],
    
    // "Autre/Garant" - EXACTEMENT comme dans le CRM
    'Autre/Garant': [
        { nom: 'Garant - Prise en charge légalisée', obligatoire: true, categorie: 'Garant' },
        { nom: 'Garant - CNI', obligatoire: true, categorie: 'Garant' },
        { nom: 'Garant - Relevés bancaires', obligatoire: true, categorie: 'Garant' },
        { nom: 'Garant - Preuve activité professionnelle', obligatoire: true, categorie: 'Garant' }
    ],
    'Autre': [
        { nom: 'Garant - Prise en charge légalisée', obligatoire: true, categorie: 'Garant' },
        { nom: 'Garant - CNI', obligatoire: true, categorie: 'Garant' },
        { nom: 'Garant - Relevés bancaires', obligatoire: true, categorie: 'Garant' },
        { nom: 'Garant - Preuve activité professionnelle', obligatoire: true, categorie: 'Garant' }
    ],
    'autre': [
        { nom: 'Garant - Prise en charge légalisée', obligatoire: true, categorie: 'Garant' },
        { nom: 'Garant - CNI', obligatoire: true, categorie: 'Garant' },
        { nom: 'Garant - Relevés bancaires', obligatoire: true, categorie: 'Garant' },
        { nom: 'Garant - Preuve activité professionnelle', obligatoire: true, categorie: 'Garant' }
    ]
};

// ==================== DOCUMENTS REQUIS PAR STATUT MATRIMONIAL - VERSION CORRIGÉE ====================

const documentsParStatutMatrimonial = {
    // ✅ Toutes les variations possibles pour Célibataire
    'Célibataire': [
        { nom: 'Certificat de concubinage', obligatoire: true, categorie: 'État civil' }
    ],
    'celibataire': [
        { nom: 'Certificat de concubinage', obligatoire: true, categorie: 'État civil' }
    ],
    'Celibataire': [
        { nom: 'Certificat de concubinage', obligatoire: true, categorie: 'État civil' }
    ],
    
    // ✅ Marié(e) - EXACTEMENT comme dans le CRM (avec parenthèses)
    'Marié(e)': [
        { nom: 'Extrait de mariage (moins de 3 mois)', obligatoire: true, categorie: 'État civil' },
        { nom: 'Carnet de mariage (ou copie certifiée)', obligatoire: true, categorie: 'État civil' },
        { nom: 'Copie intégrale acte de mariage', obligatoire: true, categorie: 'État civil' },
        { nom: 'CNI du conjoint', obligatoire: false, categorie: 'État civil' }
    ],
    'Marie(e)': [
        { nom: 'Extrait de mariage (moins de 3 mois)', obligatoire: true, categorie: 'État civil' },
        { nom: 'Carnet de mariage (ou copie certifiée)', obligatoire: true, categorie: 'État civil' },
        { nom: 'Copie intégrale acte de mariage', obligatoire: true, categorie: 'État civil' },
        { nom: 'CNI du conjoint', obligatoire: false, categorie: 'État civil' }
    ],
    'marie(e)': [
        { nom: 'Extrait de mariage (moins de 3 mois)', obligatoire: true, categorie: 'État civil' },
        { nom: 'Carnet de mariage (ou copie certifiée)', obligatoire: true, categorie: 'État civil' },
        { nom: 'Copie intégrale acte de mariage', obligatoire: true, categorie: 'État civil' },
        { nom: 'CNI du conjoint', obligatoire: false, categorie: 'État civil' }
    ],
    
    // Variations sans parenthèses
    'Marié': [
        { nom: 'Extrait de mariage (moins de 3 mois)', obligatoire: true, categorie: 'État civil' },
        { nom: 'Carnet de mariage (ou copie certifiée)', obligatoire: true, categorie: 'État civil' },
        { nom: 'Copie intégrale acte de mariage', obligatoire: true, categorie: 'État civil' },
        { nom: 'CNI du conjoint', obligatoire: false, categorie: 'État civil' }
    ],
    'marie': [
        { nom: 'Extrait de mariage (moins de 3 mois)', obligatoire: true, categorie: 'État civil' },
        { nom: 'Carnet de mariage (ou copie certifiée)', obligatoire: true, categorie: 'État civil' },
        { nom: 'Copie intégrale acte de mariage', obligatoire: true, categorie: 'État civil' },
        { nom: 'CNI du conjoint', obligatoire: false, categorie: 'État civil' }
    ],
    'Mariée': [
        { nom: 'Extrait de mariage (moins de 3 mois)', obligatoire: true, categorie: 'État civil' },
        { nom: 'Carnet de mariage (ou copie certifiée)', obligatoire: true, categorie: 'État civil' },
        { nom: 'Copie intégrale acte de mariage', obligatoire: true, categorie: 'État civil' },
        { nom: 'CNI du conjoint', obligatoire: false, categorie: 'État civil' }
    ],
    'mariee': [
        { nom: 'Extrait de mariage (moins de 3 mois)', obligatoire: true, categorie: 'État civil' },
        { nom: 'Carnet de mariage (ou copie certifiée)', obligatoire: true, categorie: 'État civil' },
        { nom: 'Copie intégrale acte de mariage', obligatoire: true, categorie: 'État civil' },
        { nom: 'CNI du conjoint', obligatoire: false, categorie: 'État civil' }
    ],
    
    // ✅ Veuf/Veuve - EXACTEMENT comme dans le CRM (avec slash)
    'Veuf/Veuve': [
        { nom: 'Extrait de décès du conjoint', obligatoire: true, categorie: 'État civil' },
        { nom: 'Acte de décès', obligatoire: true, categorie: 'État civil' },
        { nom: 'CNI du défunt', obligatoire: true, categorie: 'État civil' }
    ],
    'Veuf': [
        { nom: 'Extrait de décès du conjoint', obligatoire: true, categorie: 'État civil' },
        { nom: 'Acte de décès', obligatoire: true, categorie: 'État civil' },
        { nom: 'CNI du défunt', obligatoire: true, categorie: 'État civil' }
    ],
    'veuf': [
        { nom: 'Extrait de décès du conjoint', obligatoire: true, categorie: 'État civil' },
        { nom: 'Acte de décès', obligatoire: true, categorie: 'État civil' },
        { nom: 'CNI du défunt', obligatoire: true, categorie: 'État civil' }
    ],
    'Veuve': [
        { nom: 'Extrait de décès du conjoint', obligatoire: true, categorie: 'État civil' },
        { nom: 'Acte de décès', obligatoire: true, categorie: 'État civil' },
        { nom: 'CNI du défunt', obligatoire: true, categorie: 'État civil' }
    ],
    'veuve': [
        { nom: 'Extrait de décès du conjoint', obligatoire: true, categorie: 'État civil' },
        { nom: 'Acte de décès', obligatoire: true, categorie: 'État civil' },
        { nom: 'CNI du défunt', obligatoire: true, categorie: 'État civil' }
    ],
    
    // ✅ Divorcé (pas vu dans la capture mais devrait exister)
    'Divorcé': [
        { nom: 'Acte de divorce (ou jugement)', obligatoire: true, categorie: 'État civil' },
        { nom: 'Copie jugement définitif', obligatoire: true, categorie: 'État civil' }
    ],
    'divorce': [
        { nom: 'Acte de divorce (ou jugement)', obligatoire: true, categorie: 'État civil' },
        { nom: 'Copie jugement définitif', obligatoire: true, categorie: 'État civil' }
    ],
    'divorcé': [
        { nom: 'Acte de divorce (ou jugement)', obligatoire: true, categorie: 'État civil' },
        { nom: 'Copie jugement définitif', obligatoire: true, categorie: 'État civil' }
    ],
    'Divorcée': [
        { nom: 'Acte de divorce (ou jugement)', obligatoire: true, categorie: 'État civil' },
        { nom: 'Copie jugement définitif', obligatoire: true, categorie: 'État civil' }
    ],
    'divorcee': [
        { nom: 'Acte de divorce (ou jugement)', obligatoire: true, categorie: 'État civil' },
        { nom: 'Copie jugement définitif', obligatoire: true, categorie: 'État civil' }
    ],
};

// ==================== DOCUMENTS ENFANTS - NOUVELLE SECTION ====================
const documentsEnfants = [
    { nom: 'Copie intégrale extrait de naissance enfant 1', obligatoire: true, categorie: 'Enfants' },
    { nom: 'Copie intégrale extrait de naissance enfant 2', obligatoire: false, categorie: 'Enfants' },
    { nom: 'Copie intégrale extrait de naissance enfant 3', obligatoire: false, categorie: 'Enfants' },
    { nom: 'Livret de famille (copie certifiée)', obligatoire: true, categorie: 'Enfants' },
    { nom: 'Certificat de scolarité des enfants', obligatoire: false, categorie: 'Enfants' }
];

// ==================== FONCTION : AFFICHER CHECKLIST DOCUMENTS ENFANTS ====================
function afficherChecklistDocumentsEnfants(hasEnfants, nombreEnfants = 1, dossierUid = '') {
    if (!hasEnfants) {
        return '';
    }
    
    let documentsFiltered = documentsEnfants.filter((doc, index) => {
        if (doc.nom.includes('Livret de famille') || doc.nom.includes('scolarité')) {
            return true;
        }
        const enfantNum = parseInt(doc.nom.match(/enfant (\d+)/)?.[1] || '0');
        return enfantNum <= nombreEnfants;
    });
    
    const accordionId = `${dossierUid}_enfants`;
    
    let html = `
        <div style="margin-top: 1.5rem;">
            <div class="accordion-header" id="accordion-header-${accordionId}" onclick="toggleAccordion('${accordionId}')" style="background: linear-gradient(135deg, #e91e63 0%, #c2185b 100%);">
                <div style="display: flex; align-items: center;">
                    <span style="font-size: 1.2rem; margin-right: 0.75rem;"></span>
                    <div>
                        <div style="font-weight: bold; font-size: 1.1rem;">Documents Enfants Mineurs</div>
                        <small style="opacity: 0.9;">${nombreEnfants} enfant(s)</small>
                    </div>
                </div>
                <div style="display: flex; align-items: center;">
                    <span class="accordion-badge">${documentsFiltered.length} docs</span>
                    <span class="accordion-icon">▼</span>
                </div>
            </div>
            
            <div class="accordion-content" id="accordion-content-${accordionId}">
                <div style="padding: 1.5rem;">
                    <div style="background: #fce4ec; padding: 0.75rem; border-radius: 4px; margin-bottom: 1.5rem; border-left: 4px solid #e91e63;">
                        <small style="color: #880e4f;">
                            ℹ️ <strong>Client avec ${nombreEnfants} enfant(s)</strong> - Documents automatiquement ajoutés
                        </small>
                    </div>
                    
                    <div style="background: #f8f9fa; padding: 1rem; border-radius: 8px; border-left: 4px solid #e91e63;">
                        <div class="checklist-documents-enfants">
    `;
    
    documentsFiltered.forEach((doc, index) => {
        const uniqueId = `doc_enfants_${dossierUid}_${index}`;
        html += `
            <div class="document-item" style="display: flex; align-items: center; padding: 0.75rem; border-bottom: 1px solid #ecf0f1; transition: all 0.3s;">
                <input type="checkbox" 
                       id="${uniqueId}" 
                       class="checkbox-enfants"
                       style="margin-right: 1rem; width: 18px; height: 18px; cursor: pointer;"
                       onchange="updateDocumentProgress()">
                <label for="${uniqueId}" style="flex: 1; cursor: pointer; margin: 0; font-size: 0.95rem; color: #2c3e50;">
                    ${doc.nom}
                    ${doc.obligatoire ? '<span style="color: #e74c3c; font-size: 0.8rem;"> *</span>' : ''}
                </label>
                <span class="badge-status" style="font-size: 0.75rem; background: #f39c12; color: white; padding: 0.25rem 0.5rem;">
                    En attente
                </span>
            </div>
        `;
    });
    
    html += `
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    return html;
}


// ==================== FONCTION NORMALISÉE POUR TROUVER LES DOCUMENTS ====================
function normaliserStatutMatrimonial(statut) {
    if (!statut || 
        statut === 'Non renseigné' || 
        statut === '' ||
        statut === null) {
        return 'VIDE';
    }
    
    const statutNormalise = statut.toString().trim();
    
    console.log('🔍 Normalisation statut matrimonial:', statutNormalise);
    
    // ✅ Match exact d'abord
    if (documentsParStatutMatrimonial[statutNormalise]) {
        console.log('✅ Match exact:', statutNormalise);
        return statutNormalise;
    }
    
    // ✅ Sans accents
    const statutSansAccent = statutNormalise
        .toLowerCase()
        .normalize("NFD")
        .replace(/[\u0300-\u036f]/g, "")
        .replace(/\(|\)/g, ''); // Enlever les parenthèses
    
    if (documentsParStatutMatrimonial[statutSansAccent]) {
        console.log('✅ Match sans accent:', statutSansAccent);
        return statutSansAccent;
    }
    
    // ✅ Map de correspondances CRM
    const mapCorrespondances = {
        'marie(e)': 'Marié(e)',
        'marie': 'Marié',
        'mariee': 'Mariée',
        'celibataire': 'Célibataire',
        'veuf/veuve': 'Veuf/Veuve',
        'veuf': 'Veuf',
        'veuve': 'Veuve',
        'divorce': 'Divorcé',
        'divorcee': 'Divorcée'
    };
    
    if (mapCorrespondances[statutSansAccent]) {
        console.log('✅ Match via map:', mapCorrespondances[statutSansAccent]);
        return mapCorrespondances[statutSansAccent];
    }
    
    // ✅ Recherche par mots-clés
    if (statutSansAccent.includes('mari')) {
        return 'Marié';
    }
    if (statutSansAccent.includes('celibat')) {
        return 'Célibataire';
    }
    if (statutSansAccent.includes('veuf') || statutSansAccent.includes('veuve')) {
        return 'Veuf/Veuve';
    }
    if (statutSansAccent.includes('divorc')) {
        return 'Divorcé';
    }
    
    console.error('❌ Statut non reconnu:', statutNormalise);
    return 'NON_RECONNU';
}

function normaliserSituationProfessionnelle(situation) {
    if (!situation || 
        situation === 'Non renseigné' || 
        situation === '' ||
        situation === null) {
        return 'VIDE';
    }
    
    const situationNormalisee = situation.toString().trim();
    
    console.log('🔍 Normalisation situation pro:', situationNormalisee);
    
    // ✅ Match exact d'abord
    if (documentsParSituation[situationNormalisee]) {
        console.log('✅ Match exact:', situationNormalisee);
        return situationNormalisee;
    }
    
    // ✅ Sans accents
    const situationSansAccent = situationNormalisee
        .toLowerCase()
        .normalize("NFD")
        .replace(/[\u0300-\u036f]/g, "")
        .replace(/'/g, ' ');
    
    if (documentsParSituation[situationSansAccent]) {
        console.log('✅ Match sans accent:', situationSansAccent);
        return situationSansAccent;
    }
    
    // ✅ Map CRM
    const mapCorrespondances = {
        'etudiant/eleve': 'Étudiant/Élève',
        'etudiant': 'Étudiant/Élève',
        'eleve': 'Étudiant/Élève',
        'salarie prive': 'Salarié privé',
        'salarie': 'Salarié privé',
        'fonctionnaire': 'Fonctionnaire',
        'commercant': 'Commerçant',
        'chef d entreprise': 'Chef d\'entreprise',
        'retraite': 'Retraité',
        'sans emploi': 'Sans emploi',
        'autre/garant': 'Autre/Garant',
        'autre': 'Autre/Garant'
    };
    
    if (mapCorrespondances[situationSansAccent]) {
        console.log('✅ Match via map:', mapCorrespondances[situationSansAccent]);
        return mapCorrespondances[situationSansAccent];
    }
    
    // ✅ Mots-clés
    if (situationSansAccent.includes('etudiant') || situationSansAccent.includes('eleve')) {
        return 'Étudiant/Élève';
    }
    if (situationSansAccent.includes('salarie')) {
        return 'Salarié privé';
    }
    if (situationSansAccent.includes('fonctionnaire')) {
        return 'Fonctionnaire';
    }
    if (situationSansAccent.includes('commerc')) {
        return 'Commerçant';
    }
    if (situationSansAccent.includes('chef') || situationSansAccent.includes('entreprise')) {
        return 'Chef d\'entreprise';
    }
    if (situationSansAccent.includes('retraite')) {
        return 'Retraité';
    }
    if (situationSansAccent.includes('sans emploi')) {
        return 'Sans emploi';
    }
    if (situationSansAccent.includes('autre') || situationSansAccent.includes('garant')) {
        return 'Autre/Garant';
    }
    
    console.error('❌ Situation non reconnue:', situationNormalisee);
    return 'NON_RECONNU';
}


// ==================== FONCTION CORRIGÉE : AFFICHER CHECKLIST DOCUMENTS MATRIMONIAUX ====================
function afficherChecklistDocumentsMatrimoniaux(statutMatrimonial) {
    // Vérification stricte
    console.log('🔍 Vérification statut matrimonial:', client.statut_matrimonial);
    
    if (client.statut_matrimonial && 
        client.statut_matrimonial !== 'Non renseigné' && 
        client.statut_matrimonial !== 'Non renseigne' &&
        client.statut_matrimonial !== null &&
        client.statut_matrimonial !== '') {
        
        console.log('✅ Génération documents matrimoniaux pour:', client.statut_matrimonial);
        
        const docsMatriHtml = afficherChecklistDocumentsMatrimoniaux(client.statut_matrimonial);
        
        if (docsMatriHtml) {
            const docsMatriHtmlUnique = docsMatriHtml.replace(/doc_matri_/g, `doc_matri_${dossier.uid}_`);
            html += docsMatriHtmlUnique;
        } else {
            console.error('❌ Aucun HTML généré pour documents matrimoniaux');
        }
    } else {
        console.warn('⚠️ Statut matrimonial invalide:', client.statut_matrimonial);
        html += `
            <div class="alert alert-warning" style="margin-top: 1.5rem; padding: 1rem; background: #fff3cd; border: 1px solid #ffc107; border-radius: 8px;">
                <strong style="color: #856404;">⚠️ Statut matrimonial non défini</strong><br>
                <div style="margin-top: 0.5rem; color: #856404;">
                    Valeur actuelle: "${client.statut_matrimonial || 'vide'}"<br>
                    Veuillez compléter le statut matrimonial du client dans le CRM.
                </div>
            </div>
        `;
    }
    
    // Normaliser
    const statutNormalise = normaliserStatutMatrimonial(statutMatrimonial);
    
    // Vérifier si reconnu
    if (statutNormalise === 'VIDE' || statutNormalise === 'NON_RECONNU') {
        return `
            <div class="alert alert-danger" style="margin-top: 1.5rem; padding: 1rem; background: #fee; border: 1px solid #fcc; border-radius: 8px;">
                <strong style="color: #c00;">❌ Statut matrimonial non reconnu</strong><br>
                <div style="margin-top: 0.5rem; color: #666;">
                    <strong>Statut reçu:</strong> "<strong style="color: #c00;">${statutMatrimonial}</strong>"<br><br>
                    <strong>Statuts acceptés :</strong><br>
                    <div style="margin-left: 1rem; margin-top: 0.5rem;">
                        • <strong>Célibataire</strong> (ou celibataire)<br>
                        • <strong>Marié</strong> / Mariée (ou marie, mariee)<br>
                        • <strong>Veuf</strong> / Veuve / Veuf/veuve<br>
                        • <strong>Divorcé</strong> / Divorcée (ou divorce, divorcee)
                    </div>
                    <br>
                    <strong style="color: #e67e22;">⚠️ Action requise :</strong> Veuillez corriger le statut matrimonial dans le CRM.
                </div>
            </div>
        `;
    }
    
    // Récupérer documents
    const documents = documentsParStatutMatrimonial[statutNormalise];
    
    if (!documents || documents.length === 0) {
        return `
            <div class="alert alert-warning" style="margin-top: 1.5rem;">
                <strong>⚠️ Aucun document trouvé</strong><br>
                Statut normalisé: "${statutNormalise}"
            </div>
        `;
    }
    
    // Générer HTML
    let html = `
        <div class="card" style="background: #f8f9fa; border-left: 4px solid #9b59b6; margin-top: 1.5rem;">
            <div style="padding: 1.5rem;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                    <h4 style="color: #2c3e50; margin: 0;">
                        💍 Documents État Civil - ${statutMatrimonial}
                    </h4>
                    <span class="badge-status" style="background: #9b59b6; color: white;">
                        ${documents.length} document${documents.length > 1 ? 's' : ''}
                    </span>
                </div>
                
                <div style="background: #f3e5f5; padding: 0.75rem; border-radius: 4px; margin-bottom: 1.5rem; border-left: 4px solid #9b59b6;">
                    <small style="color: #6a1b9a;">
                        ℹ️ <strong>Liste automatique</strong> basée sur le statut matrimonial<br>
                        <span style="font-size: 0.85em;">Statut détecté: <strong>${statutNormalise}</strong></span>
                    </small>
                </div>
                
                <div style="background: white; padding: 1rem; border-radius: 8px; border-left: 4px solid #9b59b6;">
                    <h5 style="color: #9b59b6; margin-bottom: 1rem; font-size: 0.95rem; font-weight: bold;">
                        📋 ${documents[0].categorie}
                    </h5>
                    
                    <div class="checklist-documents-matri">
    `;
    
    documents.forEach((doc, index) => {
        const uniqueId = `doc_matri_${index}_${Date.now()}`;
        html += `
            <div class="document-item" style="display: flex; align-items: center; padding: 0.75rem; border-bottom: 1px solid #ecf0f1; transition: all 0.3s;">
                <input type="checkbox" 
                       id="${uniqueId}" 
                       class="checkbox-matri"
                       style="margin-right: 1rem; width: 18px; height: 18px; cursor: pointer;"
                       onchange="updateDocumentProgress()">
                <label for="${uniqueId}" style="flex: 1; cursor: pointer; margin: 0; font-size: 0.95rem; color: #2c3e50;">
                    ${doc.nom}
                    ${doc.obligatoire ? '<span style="color: #e74c3c; font-size: 0.8rem;"> *</span>' : ''}
                </label>
                <span class="badge-status" style="font-size: 0.75rem; background: #f39c12; color: white; padding: 0.25rem 0.5rem;">
                    En attente
                </span>
            </div>
        `;
    });
    
    html += `
                    </div>
                </div>
            </div>
        </div>
    `;
    
    return html;
}

// ==================== FONCTION : GÉNÉRER CHECKLIST POUR UN DOSSIER SPÉCIFIQUE ====================
function genererChecklistDossier(dossier, client, index) {
    console.log(`📋 Génération checklist pour dossier ${index + 1}:`, dossier.uid);
    
    // ✅ COMPTER LES DOCUMENTS AVEC ENFANTS
    let totalDocs = 0;
    
    // Documents professionnels
    if (client.situation_professionnelle && documentsParSituation[client.situation_professionnelle]) {
        totalDocs += documentsParSituation[client.situation_professionnelle].length;
    }
    
    // Documents matrimoniaux
    const statutNormalise = normaliserStatutMatrimonial(client.statut_matrimonial);
    if (statutNormalise && documentsParStatutMatrimonial[statutNormalise]) {
        totalDocs += documentsParStatutMatrimonial[statutNormalise].length;
    }
    
    // ✅ NOUVEAU : Documents enfants
    if (client.enfant && client.enfant > 0) {
        const nombreEnfants = parseInt(client.enfant) || 1;
        // Compter le nombre de documents enfants qui seront affichés
        const docsEnfantsCount = documentsEnfants.filter((doc, i) => {
            if (doc.nom.includes('Livret de famille') || doc.nom.includes('scolarité')) {
                return true;
            }
            const enfantNum = parseInt(doc.nom.match(/enfant (\d+)/)?.[1] || '0');
            return enfantNum <= nombreEnfants;
        }).length;
        totalDocs += docsEnfantsCount;
        
        console.log('👶 Documents enfants ajoutés:', docsEnfantsCount);
    }
    
    let html = `
        <div class="card" style="margin-top: 1.5rem; border-left: 4px solid #3498db;">
            <div style="padding: 1.5rem;">
                <!-- En-tête du dossier -->
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 2px solid #3498db;">
                    <div>
                        <h3 style="color: #2c3e50; margin: 0; font-size: 1.3rem;">
                            📂 Dossier ${index + 1} : ${dossier.uid}
                        </h3>
                        <p style="color: #7f8c8d; margin: 0.5rem 0 0 0; font-size: 0.9rem;">
                            🌍 ${dossier.pays_destination} - ${dossier.type_visa}
                        </p>
                    </div>

                    <div style="text-align: right; margin-bottom: 1rem;">
                        <button class="btn" style="background: #3498db; color: white; padding: 0.5rem 1rem; border-radius: 4px; font-size: 0.9rem;" 
                                onclick="toggleAllAccordions('${dossier.uid}', true)">
                            📂 Ouvrir tout
                        </button>
                        <button class="btn" style="background: #95a5a6; color: white; padding: 0.5rem 1rem; border-radius: 4px; font-size: 0.9rem;" 
                                onclick="toggleAllAccordions('${dossier.uid}', false)">
                            📁 Fermer tout
                        </button>
                    </div>

                    <div style="text-align: right;">
                        <span class="badge-status badge-info" style="font-size: 0.9rem; display: block; margin-bottom: 0.5rem;">
                            ${dossier.statut}
                        </span>
                        <small style="color: #7f8c8d;">
                            Créé le ${formatDate(dossier.created_at)}
                        </small>
                    </div>
                </div>
                
                <!-- Informations du voyage -->
                <div style="background: #e3f2fd; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; border-left: 4px solid #2196f3;">
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
                        <div>
                            <div style="font-size: 0.75rem; color: #1976d2; font-weight: 600; text-transform: uppercase;">📅 Date voyage</div>
                            <div style="color: #2c3e50; font-weight: 500; margin-top: 0.25rem;">${dossier.date_voyage ? formatDate(dossier.date_voyage) : 'Non défini'}</div>
                        </div>
                        <div>
                            <div style="font-size: 0.75rem; color: #1976d2; font-weight: 600; text-transform: uppercase;">⏱️ Durée</div>
                            <div style="color: #2c3e50; font-weight: 500; margin-top: 0.25rem;">${dossier.duree_sejour || 'Non défini'}</div>
                        </div>
                        <div>
                            <div style="font-size: 0.75rem; color: #1976d2; font-weight: 600; text-transform: uppercase;">🏨 Hébergement</div>
                            <div style="color: #2c3e50; font-weight: 500; margin-top: 0.25rem;">${dossier.type_hebergement || 'Non défini'}</div>
                        </div>
                        <div>
                            <div style="font-size: 0.75rem; color: #1976d2; font-weight: 600; text-transform: uppercase;">👥 Type voyage</div>
                            <div style="color: #2c3e50; font-weight: 500; margin-top: 0.25rem;">${dossier.type_voyage || 'Non défini'}</div>
                        </div>
                    </div>
                </div>
                
                <!-- Documents requis pour CE dossier -->
                <h4 style="color: #2c3e50; margin: 2rem 0 1rem 0; font-size: 1.1rem; font-weight: bold;">
                    📋 Documents Requis (${totalDocs} documents)
                </h4>
    `;
    
    // ✅ 1. DOCUMENTS PROFESSIONNELS
    if (client.situation_professionnelle && client.situation_professionnelle !== 'Non renseigné') {
    const docsProHtml = afficherChecklistDocuments(client.situation_professionnelle, 'professionnel', dossier.uid);
    if (docsProHtml) {
        html += docsProHtml;
    }
}
    
    // ✅ 2. DOCUMENTS MATRIMONIAUX
    if (client.statut_matrimonial && 
    client.statut_matrimonial !== 'Non renseigné' && 
    client.statut_matrimonial !== null &&
    client.statut_matrimonial !== '') {
    
    const docsMatriHtml = afficherChecklistDocumentsMatrimoniaux(client.statut_matrimonial, dossier.uid);
    if (docsMatriHtml) {
        html += docsMatriHtml;
    }
}
    
    // ✅ 3. NOUVEAU : DOCUMENTS ENFANTS
    if (client.enfant && client.enfant > 0) {
    const nombreEnfants = parseInt(client.enfant) || 1;
    const docsEnfantsHtml = afficherChecklistDocumentsEnfants(true, nombreEnfants, dossier.uid);
    if (docsEnfantsHtml) {
        html += docsEnfantsHtml;
    }
}
    
// ✅ 4. BARRE DE PROGRESSION MINIMALISTE
html += `
    <div style="margin-top: 2rem; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 1.25rem; border-radius: 10px; box-shadow: 0 2px 10px rgba(102, 126, 234, 0.2);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.75rem;">
            <span style="color: white; font-weight: 600; font-size: 0.95rem;">
                📊 Progression Dossier ${dossier.uid}
            </span>
            <span id="progressText_${dossier.uid}" style="color: white; font-weight: bold; font-size: 0.95rem;">
                0/${totalDocs} (0%)
            </span>
        </div>
        
        <div style="position: relative; width: 100%; height: 25px; background: rgba(255,255,255,0.2); border-radius: 15px; overflow: hidden;">
            <div id="progressBar_${dossier.uid}" 
                 style="height: 100%; 
                        width: 0%; 
                        background: linear-gradient(90deg, #27ae60, #2ecc71); 
                        transition: width 0.5s ease; 
                        border-radius: 15px; 
                        display: flex; 
                        align-items: center; 
                        justify-content: center; 
                        color: white; 
                        font-weight: 600; 
                        font-size: 0.85rem;">
            </div>
        </div>
        
        <div style="margin-top: 1rem;">
            <button class="btn" 
                    style="width: 100%; background: white; color: #667eea; border: none; padding: 0.75rem; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.3s;"
                    onclick="validerTousDocuments('${dossier.uid}')"
                    onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 12px rgba(0,0,0,0.15)'"
                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                ✅ Marquer tous comme fournis
            </button>
        </div>
    </div>
`;
    
    html += `
            </div>
        </div>
    `;
    
    return html;
}

function normaliserSituationProfessionnelle(situation) {
    if (!situation || 
        situation === 'Non renseigné' || 
        situation === 'Non renseigne' ||
        situation === '' ||
        situation === null) {
        return 'VIDE';
    }
    
    const situationNormalisee = situation.toString().trim();
    
    console.log('🔍 Normalisation situation:', situationNormalisee);
    
    // ✅ Essayer match exact d'abord
    if (documentsParSituation[situationNormalisee]) {
        console.log('✅ Match exact trouvé:', situationNormalisee);
        return situationNormalisee;
    }
    
    // ✅ Essayer sans accents
    const situationSansAccent = situationNormalisee
        .toLowerCase()
        .normalize("NFD")
        .replace(/[\u0300-\u036f]/g, "")
        .replace(/'/g, ' ');
    
    if (documentsParSituation[situationSansAccent]) {
        console.log('✅ Match sans accent:', situationSansAccent);
        return situationSansAccent;
    }
    
    // ✅ Map de correspondances exactes basées sur le CRM
    const mapCorrespondances = {
        'etudiant/eleve': 'Étudiant/Élève',
        'etudiant': 'Étudiant/Élève',
        'eleve': 'Étudiant/Élève',
        'student': 'Étudiant/Élève',
        'salarie prive': 'Salarié privé',
        'salarie': 'Salarié privé',
        'prive': 'Salarié privé',
        'fonctionnaire': 'Fonctionnaire',
        'commercant': 'Commerçant',
        'commerce': 'Commerçant',
        'chef d entreprise': 'Chef d\'entreprise',
        'chef entreprise': 'Chef d\'entreprise',
        'entrepreneur': 'Chef d\'entreprise',
        'retraite': 'Retraité',
        'pension': 'Retraité',
        'sans emploi': 'Sans emploi',
        'chomage': 'Sans emploi',
        'autre/garant': 'Autre/Garant',
        'autre': 'Autre/Garant',
        'garant': 'Autre/Garant'
    };
    
    // Chercher dans le map
    if (mapCorrespondances[situationSansAccent]) {
        console.log('✅ Match via map:', mapCorrespondances[situationSansAccent]);
        return mapCorrespondances[situationSansAccent];
    }
    
    // ✅ Recherche par mots-clés
    if (situationSansAccent.includes('etudiant') || situationSansAccent.includes('eleve')) {
        return 'Étudiant/Élève';
    }
    if (situationSansAccent.includes('salarie') || situationSansAccent.includes('prive')) {
        return 'Salarié privé';
    }
    if (situationSansAccent.includes('fonctionnaire')) {
        return 'Fonctionnaire';
    }
    if (situationSansAccent.includes('commerc')) {
        return 'Commerçant';
    }
    if (situationSansAccent.includes('chef') || situationSansAccent.includes('entreprise')) {
        return 'Chef d\'entreprise';
    }
    if (situationSansAccent.includes('retraite')) {
        return 'Retraité';
    }
    if (situationSansAccent.includes('sans emploi') || situationSansAccent.includes('chomage')) {
        return 'Sans emploi';
    }
    if (situationSansAccent.includes('autre') || situationSansAccent.includes('garant')) {
        return 'Autre/Garant';
    }
    
    console.error('❌ Situation non reconnue:', situationNormalisee);
    return 'NON_RECONNU';
}

// ==================== FONCTION : AFFICHER CHECKLIST DOCUMENTS ====================
function afficherChecklistDocuments(situationPro, typeChecklist = 'professionnel', dossierUid = '') {
    const situationNormalisee = normaliserSituationProfessionnelle(situationPro);
    
    if (situationNormalisee === 'VIDE' || situationNormalisee === 'NON_RECONNU') {
        return `
            <div class="alert alert-danger">
                <strong>❌ Situation professionnelle non reconnue</strong><br>
                Valeur reçue: "${situationPro}"
            </div>
        `;
    }
    
    const documents = documentsParSituation[situationNormalisee];
    
    if (!documents || documents.length === 0) {
        return '';
    }
    
    // Grouper par catégorie
    const parCategorie = {};
    documents.forEach(doc => {
        if (!parCategorie[doc.categorie]) {
            parCategorie[doc.categorie] = [];
        }
        parCategorie[doc.categorie].push(doc);
    });
    
    const accordionId = `${dossierUid}_pro`;
    
    let html = `
        <div style="margin-top: 1.5rem;">
            <div class="accordion-header" id="accordion-header-${accordionId}" onclick="toggleAccordion('${accordionId}')">
                <div style="display: flex; align-items: center;">
                    <span style="font-size: 1.2rem; margin-right: 0.75rem;"></span>
                    <div>
                        <div style="font-weight: bold; font-size: 1.1rem;">Documents Professionnels</div>
                        <small style="opacity: 0.9;">${situationPro}</small>
                    </div>
                </div>
                <div style="display: flex; align-items: center;">
                    <span class="accordion-badge">${documents.length} docs</span>
                    <span class="accordion-icon">▼</span>
                </div>
            </div>
            
            <div class="accordion-content" id="accordion-content-${accordionId}">
                <div style="padding: 1.5rem;">
                    <div style="background: #e3f2fd; padding: 0.75rem; border-radius: 4px; margin-bottom: 1.5rem; border-left: 4px solid #2196f3;">
                        <small style="color: #1976d2;">
                            ℹ️ <strong>Liste automatique</strong> basée sur la situation professionnelle du client
                        </small>
                    </div>
    `;
    
    // Afficher par catégorie
    Object.keys(parCategorie).forEach((categorie, catIndex) => {
        html += `
            <div style="margin-bottom: 1.5rem;">
                <div style="background: #f8f9fa; padding: 1rem; border-radius: 8px; border-left: 4px solid #27ae60;">
                    <h5 style="color: #27ae60; margin-bottom: 1rem; font-size: 0.95rem; font-weight: bold;">
                        📂 ${categorie}
                    </h5>
                    
                    <div class="checklist-documents-pro">
        `;
        
        parCategorie[categorie].forEach((doc, index) => {
            const uniqueId = `doc_pro_${dossierUid}_${catIndex}_${index}`;
            html += `
                <div class="document-item" style="display: flex; align-items: center; padding: 0.75rem; border-bottom: 1px solid #ecf0f1; transition: all 0.3s;">
                    <input type="checkbox" 
                           id="${uniqueId}" 
                           class="checkbox-pro"
                           style="margin-right: 1rem; width: 18px; height: 18px; cursor: pointer;"
                           onchange="updateDocumentProgress()">
                    <label for="${uniqueId}" style="flex: 1; cursor: pointer; margin: 0; font-size: 0.95rem; color: #2c3e50;">
                        ${doc.nom}
                        ${doc.obligatoire ? '<span style="color: #e74c3c; font-size: 0.8rem;"> *</span>' : ''}
                    </label>
                    <span class="badge-status" style="font-size: 0.75rem; background: #f39c12; color: white; padding: 0.25rem 0.5rem;">
                        En attente
                    </span>
                </div>
            `;
        });
        
        html += `
                    </div>
                </div>
            </div>
        `;
    });
    
    html += `
                </div>
            </div>
        </div>
    `;
    
    return html;
}
// ==================== FONCTION : AFFICHER CHECKLIST DOCUMENTS MATRIMONIAUX ====================
function afficherChecklistDocumentsMatrimoniaux(statutMatrimonial, dossierUid = '') {
    const statutNormalise = normaliserStatutMatrimonial(statutMatrimonial);
    
    if (statutNormalise === 'VIDE' || statutNormalise === 'NON_RECONNU') {
        return `
            <div class="alert alert-danger" style="margin-top: 1.5rem;">
                <strong>❌ Statut matrimonial non reconnu</strong><br>
                Valeur reçue: "<strong>${statutMatrimonial}</strong>"
            </div>
        `;
    }
    
    const documents = documentsParStatutMatrimonial[statutNormalise];
    
    if (!documents || documents.length === 0) {
        return '';
    }
    
    const accordionId = `${dossierUid}_matri`;
    
    let html = `
        <div style="margin-top: 1.5rem;">
            <div class="accordion-header" id="accordion-header-${accordionId}" onclick="toggleAccordion('${accordionId}')" style="background: linear-gradient(135deg, #9b59b6 0%, #8e44ad 100%);">
                <div style="display: flex; align-items: center;">
                    <span style="font-size: 1.2rem; margin-right: 0.75rem;"></span>
                    <div>
                        <div style="font-weight: bold; font-size: 1.1rem;">Documents État Civil</div>
                        <small style="opacity: 0.9;">${statutMatrimonial}</small>
                    </div>
                </div>
                <div style="display: flex; align-items: center;">
                    <span class="accordion-badge">${documents.length} docs</span>
                    <span class="accordion-icon">▼</span>
                </div>
            </div>
            
            <div class="accordion-content" id="accordion-content-${accordionId}">
                <div style="padding: 1.5rem;">
                    <div style="background: #f3e5f5; padding: 0.75rem; border-radius: 4px; margin-bottom: 1.5rem; border-left: 4px solid #9b59b6;">
                        <small style="color: #6a1b9a;">
                            ℹ️ <strong>Liste automatique</strong> basée sur le statut matrimonial du client
                        </small>
                    </div>
                    
                    <div style="background: #f8f9fa; padding: 1rem; border-radius: 8px; border-left: 4px solid #9b59b6;">
                        <div class="checklist-documents-matri">
    `;
    
    documents.forEach((doc, index) => {
        const uniqueId = `doc_matri_${dossierUid}_${index}`;
        html += `
            <div class="document-item" style="display: flex; align-items: center; padding: 0.75rem; border-bottom: 1px solid #ecf0f1; transition: all 0.3s;">
                <input type="checkbox" 
                       id="${uniqueId}" 
                       class="checkbox-matri"
                       style="margin-right: 1rem; width: 18px; height: 18px; cursor: pointer;"
                       onchange="updateDocumentProgress()">
                <label for="${uniqueId}" style="flex: 1; cursor: pointer; margin: 0; font-size: 0.95rem; color: #2c3e50;">
                    ${doc.nom}
                    ${doc.obligatoire ? '<span style="color: #e74c3c; font-size: 0.8rem;"> *</span>' : ''}
                </label>
                <span class="badge-status" style="font-size: 0.75rem; background: #f39c12; color: white; padding: 0.25rem 0.5rem;">
                    En attente
                </span>
            </div>
        `;
    });
    
    html += `
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    return html;
}

// ==================== FONCTION : RÉCAPITULATIF GLOBAL ====================
function afficherRecapitulatifGlobal(client) {
    // Compter total documents
    let totalDocs = 0;
    
    const situationNormalisee = normaliserSituationProfessionnelle(client.situation_professionnelle);
    if (situationNormalisee && documentsParSituation[situationNormalisee]) {
        totalDocs += documentsParSituation[situationNormalisee].length;
    }
    
    const statutNormalise = normaliserStatutMatrimonial(client.statut_matrimonial);
    if (statutNormalise && documentsParStatutMatrimonial[statutNormalise]) {
        totalDocs += documentsParStatutMatrimonial[statutNormalise].length;
    }
    
    if (client.enfant && client.enfant > 0) {
        const nombreEnfants = parseInt(client.enfant) || 1;
        const docsEnfantsCount = documentsEnfants.filter((doc, i) => {
            if (doc.nom.includes('Livret de famille') || doc.nom.includes('scolarité')) {
                return true;
            }
            const enfantNum = parseInt(doc.nom.match(/enfant (\d+)/)?.[1] || '0');
            return enfantNum <= nombreEnfants;
        }).length;
        totalDocs += docsEnfantsCount;
    }
    
    return `
        <div style="margin-top: 2rem; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 1.25rem; border-radius: 10px; box-shadow: 0 2px 10px rgba(102, 126, 234, 0.2);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.75rem;">
                <span style="color: white; font-weight: 600; font-size: 0.95rem;">
                    📊 Progression Globale
                </span>
                <span id="progressTextGlobal" style="color: white; font-weight: bold; font-size: 0.95rem;">
                    0/${totalDocs} (0%)
                </span>
            </div>
            
            <div style="position: relative; width: 100%; height: 25px; background: rgba(255,255,255,0.2); border-radius: 15px; overflow: hidden;">
                <div id="progressBarGlobal" 
                     style="height: 100%; 
                            width: 0%; 
                            background: linear-gradient(90deg, #27ae60, #2ecc71); 
                            transition: width 0.5s ease; 
                            border-radius: 15px; 
                            display: flex; 
                            align-items: center; 
                            justify-content: center; 
                            color: white; 
                            font-weight: 600; 
                            font-size: 0.85rem;">
                </div>
            </div>
        </div>
        
        <div style="margin-top: 1rem; padding: 0.75rem; background: #fff3cd; border-radius: 6px; border-left: 4px solid #ffc107;">
            <small style="color: #856404;">
                <strong>⚠️ Important :</strong> Les documents marqués d'un <span style="color: #e74c3c;">*</span> sont obligatoires.
            </small>
        </div>
    `;
}

// ==================== FONCTION : MISE À JOUR PROGRESSION ====================
function updateDocumentProgress() {
    console.log('🔄 Mise à jour de la progression...');
    
    // Récupérer tous les dossiers affichés
    const dossierElements = document.querySelectorAll('[id^="progressBar_DERP"]');
    
    dossierElements.forEach(progressBar => {
        const dossierUid = progressBar.id.replace('progressBar_', '');
        
        // Vérifier les documents de ce dossier
        const statusDocs = verifierDocumentsComplets(dossierUid);
        
        // Compter les documents de ce dossier spécifique
        const checkboxesDossier = document.querySelectorAll(`[id*="${dossierUid}"]`);
        let total = 0;
        let checked = 0;
        
        checkboxesDossier.forEach(checkbox => {
            if (checkbox.type === 'checkbox' && 
                (checkbox.classList.contains('checkbox-pro') || 
                 checkbox.classList.contains('checkbox-matri') || 
                 checkbox.classList.contains('checkbox-enfants'))) {
                total++;
                if (checkbox.checked) {
                    checked++;
                    // Mettre à jour le badge du document
                    const badge = checkbox.closest('.document-item')?.querySelector('.badge-status');
                    if (badge) {
                        badge.style.background = '#27ae60';
                        badge.textContent = '✓ Fourni';
                    }
                } else {
                    const badge = checkbox.closest('.document-item')?.querySelector('.badge-status');
                    if (badge) {
                        badge.style.background = '#f39c12';
                        badge.textContent = 'En attente';
                    }
                }
            }
        });
        
        if (total > 0) {
            const percentage = Math.round((checked / total) * 100);
            
            // Mettre à jour la barre de progression
            progressBar.style.width = percentage + '%';
            progressBar.textContent = percentage + '%';
            
            // Mettre à jour le texte
            const progressText = document.getElementById(`progressText_${dossierUid}`);
            if (progressText) {
                progressText.textContent = `${checked}/${total} (${percentage}%)`;
            }
            
            // ✅ Rafraîchir la timeline si la modal est ouverte
            if (dossierUid && dossierUid.startsWith('DERP')) {
                rafraichirTimelineDossier(dossierUid);
            }
            // Changer la couleur selon le pourcentage
            if (percentage === 100) {
                progressBar.style.background = 'linear-gradient(90deg, #27ae60, #2ecc71)';
                progressBar.style.boxShadow = '0 2px 8px rgba(39, 174, 96, 0.6)';
                
                // ✅ TOUS LES DOCUMENTS FOURNIS - Afficher une notification
                showToast(`🎉 Dossier ${dossierUid}: Tous les documents sont fournis !`);
                
                // ✅ Mettre à jour automatiquement le statut (si nécessaire)
                // Vous pouvez décommenter cette ligne pour mettre à jour automatiquement
                // mettreAJourStatutDossier(dossierUid, 'Documents validés');
                
            } else if (percentage >= 75) {
                progressBar.style.background = 'linear-gradient(90deg, #3498db, #2980b9)';
                progressBar.style.boxShadow = '0 2px 8px rgba(52, 152, 219, 0.6)';
            } else if (percentage >= 50) {
                progressBar.style.background = 'linear-gradient(90deg, #f39c12, #e67e22)';
                progressBar.style.boxShadow = '0 2px 8px rgba(243, 156, 18, 0.6)';
            } else {
                progressBar.style.background = 'linear-gradient(90deg, #e74c3c, #c0392b)';
                progressBar.style.boxShadow = '0 2px 8px rgba(231, 76, 60, 0.6)';
            }
            
            console.log(`✅ Dossier ${dossierUid}: ${checked}/${total} (${percentage}%)`);
        }
    });
}

// ==================== FONCTION CORRIGÉE : CHARGER DOSSIERS CLIENT ====================
async function chargerDossiersClient(clientId) {
    try {
        console.log('📋 Chargement des dossiers pour client:', clientId);
        
        // Récupérer les informations du client
        const select = document.getElementById('profilageClient');
        const option = select.options[select.selectedIndex];
        let client = null;
        
        if (option && option.dataset.client) {
            client = JSON.parse(option.dataset.client);
            
            console.log('📋 Client chargé:', {
                nom: client.nom,
                statut_matrimonial: client.statut_matrimonial,
                situation_professionnelle: client.situation_professionnelle,
                enfant: client.enfant // ✅ NOUVEAU
            });
        } else {
            console.error('❌ Impossible de charger les données du client');
            return;
        }
        
        const response = await fetch('/erp/api/dossiers', {
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });
        
        const data = await response.json();
        
        if (data.success) {
            const dossiers = data.dossiers.filter(d => d.crm_client_id == clientId);
            
            console.log('📦 Dossiers trouvés:', dossiers.length);
            
            // Afficher la section dossiers
            document.getElementById('dossiersSectionProfilage').style.display = 'block';
            
            let html = '';
            
            // ✅ VÉRIFIER SI LE CLIENT A LES INFORMATIONS NÉCESSAIRES
            const hasValidInfo = client.situation_professionnelle && 
                                 client.situation_professionnelle !== 'Non renseigné' &&
                                 client.statut_matrimonial && 
                                 client.statut_matrimonial !== 'Non renseigné';
            
            if (!hasValidInfo) {
                html = `
                    <div class="alert alert-danger">
                        <strong>❌ Informations client incomplètes</strong><br>
                        Veuillez compléter dans le CRM :
                        <ul style="margin: 0.5rem 0 0 1.5rem;">
                            ${!client.situation_professionnelle || client.situation_professionnelle === 'Non renseigné' ? '<li>Situation professionnelle</li>' : ''}
                            ${!client.statut_matrimonial || client.statut_matrimonial === 'Non renseigné' ? '<li>Statut matrimonial</li>' : ''}
                        </ul>
                    </div>
                `;
            }
            
            // ✅ GÉNÉRER UNE SECTION COMPLÈTE PAR DOSSIER
            if (dossiers.length > 0) {
                html += `
                    <div style="background: #e3f2fd; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; border-left: 4px solid #2196f3;">
                        <strong style="color: #1976d2;">📂 ${dossiers.length} dossier(s) trouvé(s) pour ce client</strong><br>
                        <small style="color: #1976d2;">Chaque dossier nécessite sa propre liste de documents</small>
                    </div>
                `;
                
                dossiers.forEach((dossier, index) => {
                    html += genererChecklistDossier(dossier, client, index);
                });
            } else {
                html += `
                    <div class="alert alert-warning" style="margin-top: 1rem;">
                        <strong>ℹ️ Aucun dossier créé</strong><br>
                        Ce client n'a pas encore de dossier. Créez-en un depuis l'onglet "Clients".
                    </div>
                `;
            }
            
            document.getElementById('dossiersClientContent').innerHTML = html;
            
            console.log('✅ Dossiers client affichés avec succès');
        }
        
    } catch (error) {
        console.error('❌ Erreur chargement dossiers client:', error);
        document.getElementById('dossiersSectionProfilage').style.display = 'none';
    }
}

// ==================== GESTION DES ACCORDÃ‰ONS ====================
function toggleAccordion(accordionId) {
    const header = document.getElementById(`accordion-header-${accordionId}`);
    const content = document.getElementById(`accordion-content-${accordionId}`);
    
    if (!header || !content) {
        console.error('Accordéon introuvable:', accordionId);
        return;
    }
    
    // Toggle active class
    const isActive = header.classList.contains('active');
    
    if (isActive) {
        // Fermer
        header.classList.remove('active');
        content.classList.remove('active');
    } else {
        // Ouvrir
        header.classList.add('active');
        content.classList.add('active');
    }
    
    console.log(`Accordéon ${accordionId} ${isActive ? 'fermé' : 'ouvert'}`);
}

// Fonction pour ouvrir/fermer tous les accordéons d'un dossier
function toggleAllAccordions(dossierUid, openAll = true) {
    const accordions = document.querySelectorAll(`[id^="accordion-header-${dossierUid}"]`);
    
    accordions.forEach(header => {
        const accordionId = header.id.replace('accordion-header-', '');
        const content = document.getElementById(`accordion-content-${accordionId}`);
        
        if (openAll) {
            header.classList.add('active');
            content.classList.add('active');
        } else {
            header.classList.remove('active');
            content.classList.remove('active');
        }
    });
    
    showToast(openAll ? '📂 Toutes les sections ouvertes' : '📁 Toutes les sections fermées');
}

// ==================== VÉRIFICATION DOCUMENTS COMPLETS ====================
function verifierDocumentsComplets(dossierUid) {
    // Compter tous les documents du dossier
    const checkboxesDossier = document.querySelectorAll(`[id*="${dossierUid}"]`);
    let total = 0;
    let checked = 0;
    
    checkboxesDossier.forEach(checkbox => {
        if (checkbox.type === 'checkbox' && 
            (checkbox.classList.contains('checkbox-pro') || 
             checkbox.classList.contains('checkbox-matri') || 
             checkbox.classList.contains('checkbox-enfants'))) {
            total++;
            if (checkbox.checked) {
                checked++;
            }
        }
    });
    
    const isComplete = total > 0 && checked === total;
    
    console.log(`📋 Dossier ${dossierUid}: ${checked}/${total} documents - ${isComplete ? 'COMPLET' : 'INCOMPLET'}`);
    
    return {
        isComplete: isComplete,
        total: total,
        checked: checked,
        percentage: total > 0 ? Math.round((checked / total) * 100) : 0
    };
}

// ==================== METTRE À JOUR LE STATUT DU DOSSIER ====================
async function mettreAJourStatutDossier(dossierUid, nouveauStatut) {
    try {
        console.log(`🔄 Mise à jour statut dossier ${dossierUid} vers: ${nouveauStatut}`);
        
        // Ici vous devrez faire un appel API pour mettre à jour le statut en base de données
        // Pour l'instant, on simule juste
        
        showToast(`✅ Statut mis à jour: ${nouveauStatut}`);
        
        // Si la modal est ouverte, la rafraîchir
        const modal = document.getElementById('dossierModal');
        if (modal && modal.classList.contains('active')) {
            // Recharger les détails du dossier
            voirDossier(dossierUid);
        }
        
        return true;
    } catch (error) {
        console.error('❌ Erreur mise à jour statut:', error);
        showToast('❌ Erreur lors de la mise à jour du statut');
        return false;
    }
}

// ==================== RAFRAÎCHIR LA TIMELINE EN TEMPS RÉEL ====================
function rafraichirTimelineDossier(dossierUid) {
    // Vérifier si la modal du dossier est ouverte
    const modal = document.getElementById('dossierModal');
    if (!modal || !modal.classList.contains('active')) {
        return;
    }
    
    // Vérifier si c'est le bon dossier
    const titre = document.getElementById('dossierTitle');
    if (!titre || !titre.textContent.includes(dossierUid)) {
        return;
    }
    
    console.log('🔄 Rafraîchissement timeline pour:', dossierUid);
    
    // Recharger le dossier
    voirDossier(dossierUid);
}

function validerTousDocuments(dossierUid) {
    if (!confirm('Êtes-vous sûr de vouloir marquer tous les documents comme fournis ?')) {
        return;
    }
    
    const checkboxesDossier = document.querySelectorAll(`[id*="${dossierUid}"]`);
    
    checkboxesDossier.forEach(checkbox => {
        if (checkbox.type === 'checkbox' && 
            (checkbox.classList.contains('checkbox-pro') || 
             checkbox.classList.contains('checkbox-matri') || 
             checkbox.classList.contains('checkbox-enfants'))) {
            checkbox.checked = true;
        }
    });
    
    // Mettre à jour la progression
    updateDocumentProgress();
    
    showToast('✅ Tous les documents ont été marqués comme fournis !');
}

// ==================== METTRE À JOUR LE STATUT DU DOSSIER ====================
async function changerStatutDossier(uid) {
    const nouveauStatut = prompt(
        '📝 Choisir le nouveau statut:\n\n' +
        '1 - Nouveau\n' +
        '2 - Documents validés\n' +
        '3 - RDV PSI planifié\n' +
        '4 - RDV Ambassade planifié\n' +
        '5 - Dossier soumis\n' +
        '6 - En cours de traitement\n' +
        '7 - Décision reçue\n' +
        '8 - Approuvé\n' +
        '9 - Refusé\n\n' +
        'Entrez le numéro:'
    );
    
    if (!nouveauStatut) return;
    
    const statuts = {
        '1': 'Nouveau',
        '2': 'Documents validés',
        '3': 'RDV PSI planifié',
        '4': 'RDV Ambassade planifié',
        '5': 'Dossier soumis',
        '6': 'En cours de traitement',
        '7': 'Décision reçue',
        '8': 'Approuvé',
        '9': 'Refusé'
    };
    
    const statutChoisi = statuts[nouveauStatut];
    
    if (!statutChoisi) {
        showToast('❌ Choix invalide');
        return;
    }
    
    if (!confirm(`Confirmer le changement de statut vers "${statutChoisi}" ?`)) {
        return;
    }
    
    showToast('⏳ Mise à jour du statut...');
    
    try {
        const response = await fetch('/erp/api/update-statut', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                uid: uid,
                statut: statutChoisi
            })
        });
        
        const data = await response.json();
        
        if (data.success) {
            showToast(`✅ ${data.message}`);
            
            // Recharger le dossier
            voirDossier(uid);
            
            // Recharger la liste des dossiers si on est sur l'onglet dossiers
            if (document.getElementById('dossiers').classList.contains('active')) {
                chargerDossiers();
            }
        } else {
            showToast('❌ ' + (data.error || 'Erreur inconnue'));
        }
    } catch (error) {
        console.error('❌ Erreur:', error);
        showToast('❌ Erreur de connexion');
    }
}

// ==================== PLANIFIER/MODIFIER UN RDV ====================
async function planifierRDV(uid, typeRdv) {
    const typeLabel = typeRdv === 'ambassade' ? 'Ambassade' : 'PSI Africa';
    
    const dateRdv = prompt(`📅 Planifier RDV ${typeLabel}\n\nFormat: YYYY-MM-DD\nExemple: 2025-10-29`);
    
    if (!dateRdv) return;
    
    // Valider le format de date
    if (!/^\d{4}-\d{2}-\d{2}$/.test(dateRdv)) {
        showToast('❌ Format de date invalide (YYYY-MM-DD)');
        return;
    }
    
    if (!confirm(`Confirmer le RDV ${typeLabel} pour le ${dateRdv} ?`)) {
        return;
    }
    
    showToast('⏳ Planification du RDV...');
    
    try {
        const response = await fetch('/erp/api/update-rdv', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                uid: uid,
                type_rdv: typeRdv,
                date_rdv: dateRdv
            })
        });
        
        const data = await response.json();
        
        if (data.success) {
            showToast(`✅ ${data.message}`);
            
            // Recharger le dossier
            voirDossier(uid);
            
            // Recharger la liste des dossiers
            if (document.getElementById('dossiers').classList.contains('active')) {
                chargerDossiers();
            }
        } else {
            showToast('❌ ' + (data.error || 'Erreur inconnue'));
        }
    } catch (error) {
        console.error('❌ Erreur:', error);
        showToast('❌ Erreur de connexion');
    }
}

// ==================== CONFIRMER UN RDV ====================
async function confirmerRDV(uid, typeRdv) {
    const typeLabel = typeRdv === 'ambassade' ? 'Ambassade' : 'PSI Africa';
    
    if (!confirm(`✅ Confirmer le RDV ${typeLabel} ?`)) {
        return;
    }
    
    showToast('⏳ Confirmation du RDV...');
    
    try {
        const response = await fetch('/erp/api/confirmer-rdv', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                uid: uid,
                type_rdv: typeRdv
            })
        });
        
        const data = await response.json();
        
        if (data.success) {
            showToast(`✅ ${data.message}`);
            
            // Recharger le dossier
            voirDossier(uid);
            
            // Recharger la liste des dossiers
            if (document.getElementById('dossiers').classList.contains('active')) {
                chargerDossiers();
            }
        } else {
            showToast('❌ ' + (data.error || 'Erreur inconnue'));
        }
    } catch (error) {
        console.error('❌ Erreur:', error);
        showToast('❌ Erreur de connexion');
    }
}

</script>
</body>
</html>