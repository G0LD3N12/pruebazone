<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Server extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug', 'label', 'ip', 'port', 'max_players', 'is_private', 'sort',
    ];

    protected $casts = [
        'is_private' => 'boolean',
        'port' => 'integer',
        'max_players' => 'integer',
        'sort' => 'integer',
    ];

    public function stats(): HasMany
    {
        return $this->hasMany(ServerStat::class);
    }

    /**
     * Última lectura cacheada de jugadores online.
     */
    public function latestStat(): HasOne
    {
        return $this->hasOne(ServerStat::class)->latestOfMany('updated_at');
    }

    /**
     * Dirección samp:// para que el cliente abra el server.
     */
    public function sampUrl(): string
    {
        return 'samp://' . $this->ip . ':' . $this->port;
    }
}
