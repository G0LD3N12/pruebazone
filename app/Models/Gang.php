<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gang extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'tag', 'points', 'territories_count', 'members_count'];

    protected $casts = [
        'points' => 'integer',
        'territories_count' => 'integer',
        'members_count' => 'integer',
    ];
}
