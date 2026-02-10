<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - GestPro</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        /* RESET pour éviter tout conflit */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            overflow-x: hidden;
        }
        
        /* CONTAINER PRINCIPAL avec sidebar fixe */
        .app-container {
            display: flex;
            min-height: 100vh;
        }
        
        /* SIDEBAR - TOUJOURS VISIBLE */
        .sidebar {
            width: 250px;
            background: linear-gradient(180deg, #4e73df 0%, #224abe 100%);
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            z-index: 1000;
            box-shadow: 3px 0 15px rgba(0,0,0,0.1);
            transition: all 0.3s;
            overflow-y: auto;
        }
        
        .sidebar-content {
            padding: 0;
            display: flex;
            flex-direction: column;
            height: 100vh;
        }
        
        .sidebar-header {
            text-align: center;
            padding: 25px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .sidebar-header h4 {
            color: white;
            margin: 0 0 5px 0;
            font-weight: 700;
        }
        
        .sidebar-header .badge {
            background: rgba(255,255,255,0.2);
            font-weight: normal;
        }
        
        /* INFO UTILISATEUR */
        .user-info {
            padding: 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            background: rgba(0,0,0,0.1);
        }
        
        .user-avatar {
            width: 45px;
            height: 45px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            margin-right: 12px;
        }
        
        .user-details h6 {
            margin: 0;
            font-weight: 600;
            font-size: 0.95rem;
        }
        
        .user-details small {
            font-size: 0.8rem;
            opacity: 0.8;
        }
        
        /* MENU */
        .sidebar-menu {
            list-style: none;
            padding: 20px 0;
            margin: 0;
            flex-grow: 1;
        }
        
        .sidebar-menu li {
            margin-bottom: 2px;
        }
        
        .sidebar-menu a {
            display: flex;
            align-items: center;
            color: rgba(255,255,255,0.8);
            padding: 12px 20px;
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .sidebar-menu a:hover {
            background-color: rgba(255,255,255,0.1);
            color: white;
            padding-left: 25px;
        }
        
        .sidebar-menu a.active {
            background-color: rgba(255,255,255,0.15);
            color: white;
            border-left: 4px solid white;
        }
        
        .sidebar-menu i {
            width: 20px;
            margin-right: 12px;
            text-align: center;
        }
        
        /* BOUTON DÉCONNEXION */
        .logout-section {
            padding: 20px;
            border-top: 1px solid rgba(255,255,255,0.1);
            margin-top: auto;
        }
        
        .btn-logout {
            width: 100%;
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.2);
            color: white;
            padding: 10px 15px;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
        }
        
        .btn-logout:hover {
            background: rgba(255,255,255,0.2);
            transform: translateY(-2px);
        }
        
        /* CONTENU PRINCIPAL */
        .main-content {
            flex: 1;
            margin-left: 250px;
            padding: 0;
            min-height: 100vh;
            background-color: #f8f9fa;
        }
        
        /* HEADER PRINCIPAL */
        .main-header {
            background: white;
            padding: 15px 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            border-bottom: 1px solid #e3e6f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .page-title h1 {
            font-size: 1.5rem;
            margin: 0;
            color: #4e73df;
            font-weight: 600;
        }
        
        .page-title small {
            color: #6c757d;
            font-size: 0.9rem;
        }
        
        /* CONTENU */
        .content-container {
            padding: 30px;
        }
        
        /* GRAPHIQUES */
        .chart-card {
            background: white;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.1);
            border: 1px solid #e3e6f0;
            transition: transform 0.3s;
        }
        
        .chart-card:hover {
            transform: translateY(-5px);
        }
        
        .chart-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .chart-card-title {
            font-weight: 600;
            color: #4e73df;
            margin: 0;
        }
        
        .chart-container {
            position: relative;
            height: 300px;
            width: 100%;
        }
        
        /* RESPONSIVE */
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .app-container {
                flex-direction: column;
            }
            
            .content-container {
                padding: 20px;
            }
        }
    </style>
    
    @stack('styles')
</head>
<body>
    <div class="app-container">
        <!-- SIDEBAR -->
        <aside class="sidebar" id="mainSidebar">
            <div class="sidebar-content">
                <!-- En-tête -->
                <div class="sidebar-header">
                    <h4>
                        <i class="fas fa-chart-line me-2"></i>GestPro
                    </h4>
                </div>
                
                <!-- Info utilisateur -->
                <div class="user-info">
                    <div class="d-flex align-items-center">
                        <div class="user-avatar">
                            <i class="fas fa-user-circle"></i>
                        </div>
                        <div class="user-details">
                            <h6>{{ session('user_name', 'Administrateur') }}</h6>
                            <small>{{ session('user_email', 'admin@gestpro.com') }}</small>
                        </div>
                    </div>
                </div>
                
                <!-- Menu -->
                <ul class="sidebar-menu">
                    <li>
                        <a href="{{ route('accueil') }}" class="{{ request()->routeIs('accueil') ? 'active' : '' }}">
                            <i class="fas fa-tachometer-alt"></i> Dashboard
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('clients.index') }}" class="{{ request()->routeIs('clients.*') ? 'active' : '' }}">
                            <i class="fas fa-users"></i> Clients
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('proformas.index') }}" class="{{ request()->routeIs('proformas.*') ? 'active' : '' }}">
                            <i class="fas fa-file-invoice"></i> Proformas
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('commandes.index') }}" class="{{ request()->routeIs('commandes.*') ? 'active' : '' }}">
                            <i class="fas fa-shopping-cart"></i> Commandes
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('livraisons.index') }}" class="{{ request()->routeIs('livraisons.*') ? 'active' : '' }}">
                            <i class="fas fa-truck"></i> Livraisons
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('paiements.index') }}" class="{{ request()->routeIs('paiements.*') ? 'active' : '' }}">
                            <i class="fas fa-credit-card"></i> Paiements
                        </a>
                    </li>
                </ul>
                
                <!-- Déconnexion -->
                <div class="logout-section">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn-logout">
                            <i class="fas fa-sign-out-alt me-2"></i> Déconnexion
                        </button>
                    </form>
                </div>
            </div>
        </aside>
        
        <!-- CONTENU PRINCIPAL -->
        <main class="main-content">
            <!-- En-tête principal -->
            <header class="main-header">
                <div class="page-title">
                    <h1>@yield('page-title', 'Tableau de bord')</h1>
                    <small>
                        <i class="fas fa-calendar-alt me-1"></i> 
                        {{ now()->format('d/m/Y') }} | 
                        <i class="fas fa-clock me-1 ms-2"></i>
                        {{ now()->format('H:i') }}
                    </small>
                </div>
                
                <div class="header-actions">
                    <div class="dropdown">
                        <button class="btn btn-outline-primary dropdown-toggle" type="button" 
                                data-bs-toggle="dropdown">
                            <i class="fas fa-cog me-2"></i> Options
                        </button>
                        <ul class="dropdown-menu">
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="fas fa-sign-out-alt me-2"></i> Déconnexion
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </header>
            
            <!-- Contenu de la page -->
            <div class="content-container">
                @yield('content')
            </div>
        </main>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Script de protection de la sidebar -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        console.log('✅ Dashboard chargé');
        
        const sidebar = document.getElementById('mainSidebar');
        if (sidebar) {
            // Protection basique
            sidebar.style.display = 'block';
            sidebar.style.visibility = 'visible';
            
            // Vérifier périodiquement
            setInterval(() => {
                if (sidebar.style.display === 'none' || 
                    sidebar.style.visibility === 'hidden') {
                    console.warn('Sidebar cachée - Restauration');
                    sidebar.style.display = 'block';
                    sidebar.style.visibility = 'visible';
                }
            }, 500);
        }
        
        // Animation pour les cartes
        document.querySelectorAll('.chart-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.boxShadow = '0 10px 25px rgba(58, 59, 69, 0.2)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.boxShadow = '0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.1)';
            });
        });
    });
    </script>
    
    @stack('scripts')
</body>
</html>