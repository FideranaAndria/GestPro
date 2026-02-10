<div class="sidebar-inner p-4 h-100">
    <!-- Logo/Titre -->
    <div class="text-center mb-5">
        <h3 class="text-white mb-2">
            <i class="fas fa-chart-line me-2"></i>GestPro
        </h3>
        <p class="text-white-50 small">Gestion Commerciale</p>
    </div>
    
    <!-- Menu -->
    <nav class="nav flex-column">
        <a class="nav-link text-white mb-2 {{ request()->routeIs('accueil') ? 'active bg-white text-dark' : '' }}" 
           href="{{ route('accueil') }}">
            <i class="fas fa-home me-2"></i> Dashboard
        </a>
        <a class="nav-link text-white mb-2 {{ request()->routeIs('clients.*') ? 'active bg-white text-dark' : '' }}" 
           href="{{ route('clients.index') }}">
            <i class="fas fa-users me-2"></i> Clients
        </a>
        <a class="nav-link text-white mb-2 {{ request()->routeIs('proformas.*') ? 'active bg-white text-dark' : '' }}" 
           href="{{ route('proformas.index') }}">
            <i class="fas fa-file-invoice me-2"></i> Proformas
        </a>
        <a class="nav-link text-white mb-2 {{ request()->routeIs('commandes.*') ? 'active bg-white text-dark' : '' }}" 
           href="{{ route('commandes.index') }}">
            <i class="fas fa-shopping-cart me-2"></i> Commandes
        </a>
        <a class="nav-link text-white mb-2 {{ request()->routeIs('livraisons.*') ? 'active bg-white text-dark' : '' }}" 
           href="{{ route('livraisons.index') }}">
            <i class="fas fa-truck me-2"></i> Livraisons
        </a>
        <a class="nav-link text-white mb-2 {{ request()->routeIs('paiements.*') ? 'active bg-white text-dark' : '' }}" 
           href="{{ route('paiements.index') }}">
            <i class="fas fa-credit-card me-2"></i> Paiements
        </a>
    </nav>
</div>