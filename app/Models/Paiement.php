<?php
// app/Models/Paiement.php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Paiement extends Model
{
    protected $primaryKey = 'paiement_id';
    protected $fillable   = [
        'contribution_id','numero_tranche','montant',
        'date_paiement','mode_paiement','reference','caissier','observations',
    ];
    protected $casts = ['date_paiement' => 'date', 'montant' => 'decimal:2'];

    public function contribution()
    {
        return $this->belongsTo(Contribution::class, 'contribution_id', 'contribution_id')
                    ->with(['type','eleve','professeur','anneeScolaire']);
    }

    // Génère automatiquement le numéro de reçu
    protected static function booted(): void
    {
        static::creating(function (Paiement $p) {
            if (empty($p->reference)) {
                $annee    = date('Y');
                $derniere = static::where('reference', 'like', "REC-{$annee}-%")->max('reference');
                $numero   = $derniere ? (intval(substr($derniere, -5)) + 1) : 1;
                $p->reference = 'REC-' . $annee . '-' . str_pad($numero, 5, '0', STR_PAD_LEFT);
            }
        });
    }
}