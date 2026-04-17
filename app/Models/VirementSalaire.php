<?php
// app/Models/VersementSalaire.php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class VersementSalaire extends Model
{
    protected $primaryKey = 'versement_id';
    protected $fillable   = [
        'grille_id','mois','montant_verse','avance','retenue',
        'date_versement','mode_paiement','reference','ordonnateur','observations',
    ];
    protected $casts = [
        'date_versement' => 'date',
        'montant_verse'  => 'decimal:2',
        'avance'         => 'decimal:2',
        'retenue'        => 'decimal:2',
    ];

    public function grille() { return $this->belongsTo(GrilleSalaire::class, 'grille_id', 'grille_id'); }

    // Net versé = montant_verse - avance - retenue
    public function getNetAttribute(): float
    {
        return max(0, (float)$this->montant_verse - (float)$this->avance - (float)$this->retenue);
    }

    // Libellé du mois lisible "Septembre 2025"
    public function getMoisLibelleAttribute(): string
    {
        $mois = ['01'=>'Janvier','02'=>'Février','03'=>'Mars','04'=>'Avril',
                 '05'=>'Mai','06'=>'Juin','07'=>'Juillet','08'=>'Août',
                 '09'=>'Septembre','10'=>'Octobre','11'=>'Novembre','12'=>'Décembre'];
        [$annee, $m] = explode('-', $this->mois);
        return ($mois[$m] ?? $m) . ' ' . $annee;
    }

    // Numéro de fiche auto-généré
    protected static function booted(): void
    {
        static::creating(function (VersementSalaire $v) {
            if (empty($v->reference)) {
                $annee    = date('Y');
                $derniere = static::where('reference', 'like', "SAL-{$annee}-%")->max('reference');
                $numero   = $derniere ? (intval(substr($derniere, -5)) + 1) : 1;
                $v->reference = 'SAL-' . $annee . '-' . str_pad($numero, 5, '0', STR_PAD_LEFT);
            }
        });
    }
}