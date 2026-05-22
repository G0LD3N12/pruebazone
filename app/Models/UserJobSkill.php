<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserJobSkill extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'job_id', 'level', 'skill_points'];

    protected $casts = [
        'level' => 'integer',
        'skill_points' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function job(): BelongsTo
    {
        return $this->belongsTo(Job::class);
    }

    /**
     * % de progreso 0..100 a partir de skill_points (0..50).
     */
    public function progressPercent(): int
    {
        return (int) min(100, round(($this->skill_points / 50) * 100));
    }
}
