@extends('layouts.dashboard')

@section('page-title', 'Tableau de bord')

@section('content')
<div class="container-fluid">
    <!-- En-tête -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Tableau de Bord</h1>
        <div class="text-muted">
            <i class="fas fa-calendar-alt me-1"></i> {{ now()->format('d/m/Y') }}
        </div>
    </div>

    <!-- Cartes statistiques (ORIGINALES) -->
    <div class="row">
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Clients</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalClients ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Proformas</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalProformas ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-file-invoice fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Commandes</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalCommandes ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-shopping-cart fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- GRAPHIQUES -->
    <div class="row mt-4">
        <!-- Chiffre d'affaire -->
<div class="col-xl-12 mb-4">
    <div class="card shadow">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Chiffre d'affaire</h6>
            <div class="btn-group btn-group-sm">
                <button class="btn btn-outline-primary active" onclick="updateChart('week')">Semaine</button>
                <button class="btn btn-outline-primary" onclick="updateChart('month')">Mois</button>
            </div>
        </div>
        <div class="card-body">
            <div class="chart-container">
                <canvas id="chiffreAffaireChart"></canvas>
            </div>
        </div>
    </div>
</div>

    <div class="row">
    <!-- Statut paiements -->
    <div class="col-md-4 mb-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary text-center">Statut des paiements</h6>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="paiementsChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Statut proformas -->
    <div class="col-md-4 mb-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary text-center">Statut proformas</h6>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="proformasChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Statut commandes -->
    <div class="col-md-4 mb-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary text-center">Statut commandes</h6>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="commandesChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

    <!-- Tableaux existants -->
    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Dernières Proformas</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>N°</th>
                                    <th>Client</th>
                                    <th>Date</th>
                                    <th>Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentProformas ?? [] as $proforma)
                                <tr>
                                    <td>{{ $proforma->id }}</td>
                                    <td>{{ $proforma->client->Nom ?? 'N/A' }}</td>
                                    <td>{{ $proforma->date }}</td>
                                    <td>
                                        <span class="badge bg-{{ $proforma->status == 'valide' ? 'success' : ($proforma->status == 'refuse' ? 'danger' : 'warning') }}">
                                            {{ $proforma->status }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Derniers Clients</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Nom</th>
                                    <th>Email</th>
                                    <th>Contact</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentClients ?? [] as $client)
                                <tr>
                                    <td>{{ $client->Nom }}</td>
                                    <td>{{ $client->Email }}</td>
                                    <td>{{ $client->Contact }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>@push('scripts')
<script>
// Attendre que TOUT soit chargé
window.onload = function() {
    console.log('✅ Page chargée - Initialisation graphiques');
    
    // Vérifier Chart.js
    if (typeof Chart === 'undefined') {
        console.error('Chart.js non chargé');
        return;
    }
    
    // Charger les graphiques avec données RÉELLES
    loadChiffreAffaire();
    loadPaiementsChart();
    loadProformasChart();
    loadCommandesChart();
    loadClientsChart();
    
    // Fonctions globales pour les boutons
    window.updateChart = function(period) {
        loadChiffreAffaire(period);
        updateActiveButtons('chiffreAffaireChart', period);
    };
    
    window.updateClientsChart = function(period) {
        loadClientsChart(period);
        updateActiveButtons('clientsChart', period);
    };
};

// Mettre à jour les boutons actifs
function updateActiveButtons(chartId, period) {
    const card = document.getElementById(chartId)?.closest('.card');
    if (card) {
        const buttons = card.querySelectorAll('.btn-group button');
        buttons.forEach(btn => {
            btn.classList.remove('active');
            // Vérifier si le texte du bouton correspond à la période
            if ((period === 'week' && btn.textContent.includes('Semaine')) ||
                (period === 'month' && btn.textContent.includes('Mois'))) {
                btn.classList.add('active');
            }
        });
    }
}

// Charger chiffre d'affaire RÉEL
async function loadChiffreAffaire(period = 'month') {
    try {
        const response = await fetch(`/api/charts/chiffre-affaire?period=${period}`);
        const data = await response.json();
        
        if (data.success) {
            const ctx = document.getElementById('chiffreAffaireChart');
            if (!ctx) return;
            
            // Détruire l'ancien graphique
            if (ctx.chart) {
                ctx.chart.destroy();
            }
            
            ctx.chart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: data.labels,
                    datasets: [{
                        label: `Chiffre d'affaire (${data.currency || 'MGA'})`,
                        data: data.data,
                        borderColor: '#4e73df',
                        backgroundColor: 'rgba(78, 115, 223, 0.1)',
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return new Intl.NumberFormat('fr-FR').format(value) + ' MGA';
                                }
                            }
                        }
                    }
                }
            });
        }
    } catch (error) {
        console.error('Erreur chargement chiffre affaire:', error);
    }
}

// Charger statut paiements RÉEL
async function loadPaiementsChart() {
    try {
        const response = await fetch('/api/charts/status-paiements');
        const data = await response.json();
        
        if (data.success) {
            const ctx = document.getElementById('paiementsChart');
            if (!ctx) return;
            
            if (ctx.chart) ctx.chart.destroy();
            
            ctx.chart = new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: data.labels,
                    datasets: [{
                        data: data.data,
                        backgroundColor: data.colors || [
                            '#10B981', // Vert pour Payé/Validé
                            '#F59E0B', // Jaune pour En attente
                            '#EF4444', // Rouge pour Refusé/Annulé
                            '#3B82F6'  // Bleu pour Autres
                        ]
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            labels: {
                                usePointStyle: true,
                                pointStyle: 'circle'
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const percentage = Math.round((context.parsed / total) * 100);
                                    return `${context.label}: ${context.parsed} (${percentage}%)`;
                                }
                            }
                        }
                    }
                }
            });
        }
    } catch (error) {
        console.error('Erreur chargement paiements:', error);
    }
}

// Charger statut proformas RÉEL
async function loadProformasChart() {
    try {
        const response = await fetch('/api/charts/status-proformas');
        const data = await response.json();
        
        if (data.success) {
            const ctx = document.getElementById('proformasChart');
            if (!ctx) return;
            
            if (ctx.chart) ctx.chart.destroy();
            
            ctx.chart = new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: data.labels,
                    datasets: [{
                        data: data.data,
                        backgroundColor: data.colors || [
                            '#10B981', // Vert pour Validé
                            '#F59E0B', // Jaune pour En attente
                            '#EF4444'  // Rouge pour Refusé
                        ]
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
        }
    } catch (error) {
        console.error('Erreur chargement proformas:', error);
    }
}

// Charger statut commandes RÉEL
async function loadCommandesChart() {
    try {
        const response = await fetch('/api/charts/status-commandes');
        const data = await response.json();
        
        if (data.success) {
            const ctx = document.getElementById('commandesChart');
            if (!ctx) return;
            
            if (ctx.chart) ctx.chart.destroy();
            
            ctx.chart = new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: data.labels,
                    datasets: [{
                        data: data.data,
                        backgroundColor: data.colors || [
                            '#10B981', // Vert pour Livré/Terminé
                            '#3B82F6', // Bleu pour En cours
                            '#F59E0B', // Jaune pour En attente
                            '#EF4444'  // Rouge pour Annulé
                        ]
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
        }
    } catch (error) {
        console.error('Erreur chargement commandes:', error);
    }
}

// Charger nouveaux clients RÉEL
async function loadClientsChart(period = 'month') {
    try {
        const response = await fetch(`/api/charts/nouveaux-clients?period=${period}`);
        const data = await response.json();
        
        if (data.success) {
            const ctx = document.getElementById('clientsChart');
            if (!ctx) return;
            
            if (ctx.chart) ctx.chart.destroy();
            
            ctx.chart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: data.labels,
                    datasets: [{
                        label: 'Nouveaux clients',
                        data: data.data,
                        backgroundColor: '#36b9cc',
                        borderColor: '#36b9cc',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1
                            }
                        }
                    }
                }
            });
        }
    } catch (error) {
        console.error('Erreur chargement clients:', error);
    }
}
</script>
@endpush
@endsection