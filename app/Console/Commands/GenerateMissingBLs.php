<?php

namespace App\Console\Commands;

use App\Models\Livraison;
use App\Models\BonDeLivraison;
use Illuminate\Console\Command;

class GenerateMissingBLs extends Command
{
    protected $signature = 'bl:generate-missing';
    protected $description = 'Générer les BL manquants pour les livraisons au statut livré';

    // Dans GenerateMissingBLs.php
public function handle()
{
    $livraisons = Livraison::where('statut', 'livre')
        ->whereNull('bon_de_livraison_id')
        ->get();
    
    $this->info("{$livraisons->count()} livraisons sans BL trouvées");
    
    foreach ($livraisons as $livraison) {
        try {
            $lastBL = BonDeLivraison::orderBy('id', 'desc')->first();
            $nextNumber = $lastBL ? intval(substr($lastBL->numero_bl, 3)) + 1 : 1;
            $numeroBL = 'BL-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
            
            $bonDeLivraison = BonDeLivraison::create([
                'client_id' => $livraison->client_id,
                'livraison_id' => $livraison->id,
                'date_bl' => now(),
                'numero_bl' => $numeroBL,
                'adresse_livraison' => $livraison->adresse_livraison,
                'notes' => 'Généré rétroactivement',
                'montant_total' => 0,
                'statut' => 'attente', // ← Valeur plus courte
                'updated_at' => now(),
                'created_at' => now(),
            ]);
            
            $livraison->update(['bon_de_livraison_id' => $bonDeLivraison->id]);
            
            $this->line("✓ BL généré: {$numeroBL} pour livraison #{$livraison->id}");
            
        } catch (\Exception $e) {
            $this->error("✗ Erreur pour livraison #{$livraison->id}: " . $e->getMessage());
        }
    }
    
    $this->info('Terminé!');
    return 0;
}
}