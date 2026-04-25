<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre',
        'entreprise',
        'logo',
        'type',
        'localisation',
        'description',
        'competences_requises',
        'filiere_ciblee',
        'niveau_cible',
        'duree',
        'remuneration',
        'date_limite',
        'statut',
        'created_by',
    ];

    protected $casts = [
        'competences_requises' => 'array',
        'date_limite'          => 'date',
    ];

    // ─── Accessors ─────────────────────────────────────────────────────────────

    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            'stage'      => 'Stage',
            'emploi'     => 'Emploi',
            'alternance' => 'Alternance',
            'freelance'  => 'Freelance',
            default      => ucfirst($this->type),
        };
    }

    public function getTypeBadgeColorAttribute(): string
    {
        return match ($this->type) {
            'stage'      => 'blue',
            'emploi'     => 'green',
            'alternance' => 'purple',
            'freelance'  => 'orange',
            default      => 'gray',
        };
    }

    // ─── Relations ─────────────────────────────────────────────────────────────

    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // ─── Business Logic ────────────────────────────────────────────────────────

    /**
     * Calculate match score (0-100) between this offer and a student profile.
     */
    public function matchScore(StudentProfile $profile): int
    {
        $score          = 0;
        $requiredSkills = $this->competences_requises ?? [];
        $studentSkills  = $profile->competences ?? [];

        // 60 pts — skills match
        if (! empty($requiredSkills)) {
            $required = array_map('strtolower', $requiredSkills);
            $student  = array_map('strtolower', $studentSkills);
            $matched  = array_intersect($required, $student);
            $score   += (count($matched) / count($required)) * 60;
        }

        // 25 pts — filière match
        if ($this->filiere_ciblee && $profile->filiere) {
            if (stripos($profile->filiere, $this->filiere_ciblee) !== false ||
                stripos($this->filiere_ciblee, $profile->filiere) !== false) {
                $score += 25;
            }
        }

        // 15 pts — niveau match
        if ($this->niveau_cible && $profile->niveau === $this->niveau_cible) {
            $score += 15;
        }

        return min(100, (int) round($score));
    }
}
