<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class BonDeLivraisonCree extends Mailable
{
    use Queueable, SerializesModels;

    public $livraison;
    public $bonDeLivraison;

    public function __construct($livraison, $bonDeLivraison)
    {
        $this->livraison = $livraison;
        $this->bonDeLivraison = $bonDeLivraison;
    }

    public function build()
    {
        return $this->subject('Votre Bon de Livraison #' . $this->bonDeLivraison->numero_bl)
            ->view('emails.bon_de_livraison_cree')
            ->attachData($this->bonDeLivraison->generatePDF()->output(), 
                'bon-de-livraison-' . $this->bonDeLivraison->numero_bl . '.pdf');
    }
}