<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Proforma;
use App\Models\Paiement;
use App\Models\BonDeCommande;
use App\Models\Client;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ChartController extends Controller
{
    /**
     * CHIFFRE D'AFFAIRE - basé sur les proformas VALIDÉES
     */
    public function chiffreAffaire(Request $request)
    {
        $period = $request->get('period', 'month');
        
        $data = [];
        $labels = [];
        
        if ($period === 'week') {
            // 4 dernières semaines
            for ($i = 3; $i >= 0; $i--) {
                $startOfWeek = Carbon::now()->subWeeks($i)->startOfWeek();
                $endOfWeek = Carbon::now()->subWeeks($i)->endOfWeek();
                
                // Calculer le total des proformas validées
                $total = Proforma::where('status', 'valide')
                    ->whereBetween('date', [$startOfWeek, $endOfWeek])
                    ->with('details')
                    ->get()
                    ->sum(function($proforma) {
                        // Calculer le total depuis les détails
                        return $proforma->details->sum(function($detail) {
                            return $detail->quantite * $detail->prix_unitaire;
                        });
                    });
                
                $data[] = round($total, 2);
                $labels[] = 'S' . Carbon::now()->subWeeks($i)->weekOfYear;
            }
        } else {
            // 6 derniers mois
            for ($i = 5; $i >= 0; $i--) {
                $startOfMonth = Carbon::now()->subMonths($i)->startOfMonth();
                $endOfMonth = Carbon::now()->subMonths($i)->endOfMonth();
                
                $total = Proforma::where('status', 'valide')
                    ->whereBetween('date', [$startOfMonth, $endOfMonth])
                    ->with('details')
                    ->get()
                    ->sum(function($proforma) {
                        return $proforma->details->sum(function($detail) {
                            return $detail->quantite * $detail->prix_unitaire;
                        });
                    });
                
                $data[] = round($total, 2);
                $labels[] = Carbon::now()->subMonths($i)->locale('fr')->monthName;
            }
        }
        
        return response()->json([
            'success' => true,
            'labels' => $labels,
            'data' => $data,
            'period' => $period,
            'currency' => 'MGA'
        ]);
    }

    /**
     * STATUT DES COMMANDES (bon_de_commandes)
     */
    public function statusCommandes()
{
    $commandes = BonDeCommande::selectRaw('statut, COUNT(*) as count')
        ->groupBy('statut')
        ->get();
    
    // Traduire les statuts pour l'affichage
    $statutsTraduits = [
        'en_attente' => 'En attente',
        'en_cours' => 'En cours', 
        'livre' => 'Livré',
        'annule' => 'Annulé'
    ];
    
    $labels = [];
    $data = [];
    $colors = [];
    
    foreach ($commandes as $commande) {
        $labels[] = $statutsTraduits[$commande->statut] ?? $commande->statut;
        $data[] = $commande->count;
        
        // Couleurs personnalisées
        $colors[] = match(strtolower($commande->statut)) {
            'livre', 'livré', 'termine', 'terminé' => '#10B981', // Vert
            'en_cours', 'en cours' => '#3B82F6', // Bleu
            'en_attente', 'en attente' => '#F59E0B', // Jaune
            'annule', 'annulé', 'refuse', 'refusé' => '#EF4444', // Rouge
            default => '#6B7280' // Gris
        };
    }
    
    return response()->json([
        'success' => true,
        'labels' => $labels,
        'data' => $data,
        'colors' => $colors
    ]);
}

    /**
     * STATUT DES PROFORMAS
     */
   public function statusProformas()
{
    $proformas = Proforma::selectRaw('status, COUNT(*) as count')
        ->groupBy('status')
        ->get();
    
    // Traduire les statuts
    $statutsTraduits = [
        'valide' => 'Validé',
        'en_attente' => 'En attente',
        'refuse' => 'Refusé'
    ];
    
    $labels = [];
    $data = [];
    $colors = [];
    
    foreach ($proformas as $proforma) {
        $labels[] = $statutsTraduits[$proforma->status] ?? $proforma->status;
        $data[] = $proforma->count;
        
        // Couleurs personnalisées
        $colors[] = match(strtolower($proforma->status)) {
            'valide', 'validé' => '#10B981', // Vert
            'en_attente', 'en attente' => '#F59E0B', // Jaune
            'refuse', 'refusé', 'annule', 'annulé' => '#EF4444', // Rouge
            default => '#6B7280' // Gris
        };
    }
    
    return response()->json([
        'success' => true,
        'labels' => $labels,
        'data' => $data,
        'colors' => $colors
    ]);
}

    /**
     * STATUT DES PAIEMENTS
     */
   public function statusPaiements()
{
    $paiements = Paiement::selectRaw('statut, COUNT(*) as count')
        ->groupBy('statut')
        ->get();
    
    // Si pas de données, retourner des données par défaut
    if ($paiements->isEmpty()) {
        return response()->json([
            'success' => true,
            'labels' => ['Payé', 'En attente'],
            'data' => [0, 0],
            'colors' => ['#10B981', '#F59E0B'] // Vert, Jaune
        ]);
    }
    
    $labels = [];
    $data = [];
    $colors = [];
    
    // Couleurs personnalisées selon le statut
    foreach ($paiements as $paiement) {
        $labels[] = ucfirst($paiement->statut);
        $data[] = $paiement->count;
        
        // Assigner les couleurs selon le statut
        $colors[] = match(strtolower($paiement->statut)) {
            'paye', 'payé', 'validé', 'valide' => '#10B981', // Vert
            'en_attente', 'en attente', 'attente' => '#F59E0B', // Jaune
            'retard', 'en retard' => '#F97316', // Orange
            'annule', 'annulé', 'refuse', 'refusé' => '#EF4444', // Rouge
            default => '#6B7280' // Gris
        };
    }
    
    return response()->json([
        'success' => true,
        'labels' => $labels,
        'data' => $data,
        'colors' => $colors
    ]);
}

    /**
     * NOUVEAUX CLIENTS
     */
    public function nouveauxClients(Request $request)
    {
        $period = $request->get('period', 'month');
        
        $data = [];
        $labels = [];
        
        if ($period === 'week') {
            // 4 dernières semaines
            for ($i = 3; $i >= 0; $i--) {
                $startOfWeek = Carbon::now()->subWeeks($i)->startOfWeek();
                $endOfWeek = Carbon::now()->subWeeks($i)->endOfWeek();
                
                $count = Client::whereBetween('created_at', [$startOfWeek, $endOfWeek])
                    ->count();
                
                $data[] = $count;
                $labels[] = 'S' . Carbon::now()->subWeeks($i)->weekOfYear;
            }
        } else {
            // 6 derniers mois
            for ($i = 5; $i >= 0; $i--) {
                $startOfMonth = Carbon::now()->subMonths($i)->startOfMonth();
                $endOfMonth = Carbon::now()->subMonths($i)->endOfMonth();
                
                $count = Client::whereBetween('created_at', [$startOfMonth, $endOfMonth])
                    ->count();
                
                $data[] = $count;
                $labels[] = Carbon::now()->subMonths($i)->locale('fr')->shortMonthName;
            }
        }
        
        return response()->json([
            'success' => true,
            'labels' => $labels,
            'data' => $data,
            'period' => $period
        ]);
    }

    /**
     * TOP 5 CLIENTS (chiffre d'affaire)
     */
    public function topClients()
    {
        $topClients = Proforma::where('status', 'valide')
            ->with(['client', 'details'])
            ->get()
            ->groupBy('client_id')
            ->map(function ($proformas) {
                $total = $proformas->sum(function($proforma) {
                    return $proforma->details->sum(function($detail) {
                        return $detail->quantite * $detail->prix_unitaire;
                    });
                });
                
                return [
                    'client' => $proformas->first()->client,
                    'total' => $total
                ];
            })
            ->sortByDesc('total')
            ->take(5);
        
        $labels = [];
        $data = [];
        
        foreach ($topClients as $item) {
            $labels[] = substr($item['client']->Nom, 0, 15) . '...';
            $data[] = round($item['total'], 2);
        }
        
        return response()->json([
            'success' => true,
            'labels' => $labels,
            'data' => $data
        ]);
    }

    /**
     * ÉVOLUTION DES PROFORMAS (nombre par période)
     */
    public function evolutionProformas(Request $request)
    {
        $period = $request->get('period', 'month');
        
        $data = [];
        $labels = [];
        
        if ($period === 'week') {
            for ($i = 3; $i >= 0; $i--) {
                $start = Carbon::now()->subWeeks($i)->startOfWeek();
                $end = Carbon::now()->subWeeks($i)->endOfWeek();
                
                $count = Proforma::whereBetween('date', [$start, $end])
                    ->count();
                
                $data[] = $count;
                $labels[] = 'S' . Carbon::now()->subWeeks($i)->weekOfYear;
            }
        } else {
            for ($i = 5; $i >= 0; $i--) {
                $start = Carbon::now()->subMonths($i)->startOfMonth();
                $end = Carbon::now()->subMonths($i)->endOfMonth();
                
                $count = Proforma::whereBetween('date', [$start, $end])
                    ->count();
                
                $data[] = $count;
                $labels[] = Carbon::now()->subMonths($i)->locale('fr')->shortMonthName;
            }
        }
        
        return response()->json([
            'success' => true,
            'labels' => $labels,
            'data' => $data,
            'period' => $period
        ]);
    }

    /**
     * GÉNÉRER DES COULEURS AUTOMATIQUEMENT
     */
    private function generateColors($count)
    {
        $colors = [
            'rgba(16, 185, 129, 0.7)',   // Vert
            'rgba(59, 130, 246, 0.7)',   // Bleu
            'rgba(245, 158, 11, 0.7)',   // Orange
            'rgba(239, 68, 68, 0.7)',    // Rouge
            'rgba(139, 92, 246, 0.7)',   // Violet
            'rgba(20, 184, 166, 0.7)',   // Cyan
            'rgba(251, 191, 36, 0.7)',   // Jaune
            'rgba(107, 114, 128, 0.7)',  // Gris
        ];
        
        return array_slice($colors, 0, $count);
    }

    /**
     * STATISTIQUES GLOBALES POUR LE DASHBOARD
     */
    public function statistiquesGlobales()
    {
        // Chiffre d'affaire total (proformas validées)
        $chiffreAffaire = Proforma::where('status', 'valide')
            ->with('details')
            ->get()
            ->sum(function($proforma) {
                return $proforma->details->sum(function($detail) {
                    return $detail->quantite * $detail->prix_unitaire;
                });
            });
        
        // Nombre de proformas par statut
        $proformasCount = Proforma::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->get()
            ->pluck('count', 'status')
            ->toArray();
        
        // Nombre de commandes par statut
        $commandesCount = BonDeCommande::selectRaw('statut, COUNT(*) as count')
            ->groupBy('statut')
            ->get()
            ->pluck('count', 'statut')
            ->toArray();
        
        // Paiements par statut
        $paiementsCount = Paiement::selectRaw('statut, COUNT(*) as count')
            ->groupBy('statut')
            ->get()
            ->pluck('count', 'statut')
            ->toArray();
        
        // Nouveaux clients ce mois-ci
        $nouveauxClients = Client::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();
        
        return response()->json([
            'success' => true,
            'chiffre_affaire_total' => round($chiffreAffaire, 2),
            'proformas' => $proformasCount,
            'commandes' => $commandesCount,
            'paiements' => $paiementsCount,
            'nouveaux_clients_mois' => $nouveauxClients,
            'total_clients' => Client::count(),
            'total_proformas' => Proforma::count(),
            'total_commandes' => BonDeCommande::count(),
            'total_paiements' => Paiement::count()
        ]);
    }
}