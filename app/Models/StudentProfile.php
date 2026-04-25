<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'filiere',
        'niveau',
        'bio',
        'phone',
        'linkedin',
        'github',
        'portfolio',
        'competences',
        'projets',
        'score',
        'avatar',
    ];

    protected $casts = [
        'competences' => 'array',
        'projets'     => 'array',
        'score'       => 'float',
    ];

    // ─── Relations ─────────────────────────────────────────────────────────────

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
