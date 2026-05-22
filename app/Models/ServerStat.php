<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServerStat extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = ['server_id', 'players_online', 'is_online', 'updated_at'];

    protected $casts = [
        'players_online' => 'integer',
        'is_online' => 'boolean',
        'updated_at' => 'datetime',
    ];

    public function server(): BelongsTo
    {
        return $this->belongsTo(Server::class);
    }
}
