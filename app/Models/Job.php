<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Trabajo SAMP RP (Camionero, Mecánico, etc.). El nombre de tabla evita
 * el conflicto con la cola de jobs nativa de Laravel.
 */
class Job extends Model
{
    use HasFactory;

    protected $table = 'samp_jobs';

    protected $fillable = ['name', 'slug', 'sort'];

    public function userSkills(): HasMany
    {
        return $this->hasMany(UserJobSkill::class);
    }
}
