<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'offer_id',
        'lettre_motivation',
        'statut',
        'commentaire_admin',
    ];

    // ─── Accessors ─────────────────────────────────────────────────────────────

    public function getStatutLabelAttribute(): string
    {
        return match ($this->statut) {
            'en_attente' => 'En attente',
            'vue'        => 'Vue',
            'retenue'    => 'Retenue',
            'refusee'    => 'Refusée',
            'acceptee'   => 'Acceptée',
            default      => $this->statut,
        };
    }

    public function getStatutColorAttribute(): string
    {
        return match ($this->statut) {
            'en_attente' => 'yellow',
            'vue'        => 'blue',
            'retenue'    => 'purple',
            'refusee'    => 'red',
            'acceptee'   => 'green',
            default      => 'gray',
        };
    }

    // ─── Relations ─────────────────────────────────────────────────────────────

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function offer()
    {
        return $this->belongsTo(Offer::class);
    }
}
