<?php
// app/Models/TypeContribution.php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class TypeContribution extends Model
{
    protected $primaryKey = 'type_id';
    protected $fillable   = ['libelle', 'description', 'concerne'];

    public function contributions()
    {
        return $this->hasMany(Contribution::class, 'type_id', 'type_id');
    }
}