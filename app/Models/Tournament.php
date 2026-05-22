<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tournament extends Model
{
    use HasFactory;

    protected $fillable = ['slug', 'name', 'city', 'starts_at', 'sort'];

    protected $casts = [
        'starts_at' => 'datetime',
        'sort' => 'integer',
    ];

    public function scores(): HasMany
    {
        return $this->hasMany(TournamentScore::class)->orderBy('position');
    }
}
