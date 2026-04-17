<?php
// app/Models/Contribution.php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Contribution extends Model
{
    protected $primaryKey = 'contribution_id';
    protected $fillable   = [
        'type_id','annee_id','eleve_id','professeur_id',
        'montant_total','nb_tranches','observations',
    ];
    protected $casts = ['montant_total' => 'decimal:2'];

    public function type()         { return $this->belongsTo(TypeContribution::class, 'type_id', 'type_id'); }
    public function anneeScolaire(){ return $this->belongsTo(AnneeScolaire::class, 'annee_id', 'annee_id'); }
    public function eleve()        { return $this->belongsTo(Eleve::class, 'eleve_id', 'eleve_id'); }
    public function paiements()    { return $this->hasMany(Paiement::class, 'contribution_id', 'contribution_id')->orderBy('numero_tranche'); }

    public function getMontantPayeAttribute(): float      { return (float) $this->paiements->sum('montant'); }
    public function getMontantRestantAttribute(): float   { return max(0, (float)$this->montant_total - $this->montant_paye); }
    public function getEstSoldeAttribute(): bool          { return $this->montant_restant <= 0; }
    public function getPourcentagePaieAttribute(): int    { return $this->montant_total > 0 ? (int) min(100, round(($this->montant_paye / $this->montant_total) * 100)) : 100; }
    public function getNomPayeurAttribute(): string       { return $this->eleve_id ? ($this->eleve?->nom_complet ?? '—'); }
    public function getStatutAttribute(): string          { if ($this->est_solde) return 'Soldé'; if ($this->montant_paye > 0) return 'Partiel'; return 'Non payé'; }
    public function getProchaineTranche(): int            { return $this->paiements->count() + 1; }
}