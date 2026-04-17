<?php
// app/Models/GrilleSalaire.php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class GrilleSalaire extends Model
{
    protected $primaryKey = 'grille_id';
    protected $fillable   = ['professeur_id','annee_id','salaire_mensuel','indemnites','observations'];
    protected $casts      = ['salaire_mensuel' => 'decimal:2', 'indemnites' => 'decimal:2'];

    public function professeur()   { return $this->belongsTo(Professeur::class, 'professeur_id', 'professeur_id'); }
    public function anneeScolaire(){ return $this->belongsTo(AnneeScolaire::class, 'annee_id', 'annee_id'); }
    public function versements()   { return $this->hasMany(VersementSalaire::class, 'grille_id', 'grille_id')->orderBy('mois'); }

    // Montant total brut attendu sur l'année (9 mois scolaires)
    public function getMontantAnnuelAttribute(): float
    {
        return ((float)$this->salaire_mensuel + (float)$this->indemnites) * 9;
    }

    // Total déjà versé
    public function getTotalVerseAttribute(): float
    {
        return (float) $this->versements->sum('montant_verse');
    }

    // Nombre de mois payés
    public function getMoisPayesAttribute(): int
    {
        return $this->versements->count();
    }
}