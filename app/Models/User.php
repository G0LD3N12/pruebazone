<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'username',
        'email',
        'password',
        'sex',
        'level',
        'money',
        'oz_coins',
        'reputation_current',
        'reputation_max',
        'arrests',
        'phone',
        'code',
        'health',
        'armor',
        'skin_id',
        'hours_played',
        'job1_id',
        'job2_id',
        'vip_until',
        'last_login_at',
        'last_ip',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'money' => 'decimal:2',
            'level' => 'integer',
            'oz_coins' => 'integer',
            'reputation_current' => 'integer',
            'reputation_max' => 'integer',
            'arrests' => 'integer',
            'health' => 'integer',
            'armor' => 'integer',
            'skin_id' => 'integer',
            'hours_played' => 'integer',
            'vip_until' => 'datetime',
            'last_login_at' => 'datetime',
        ];
    }

    /* ---------- Relaciones ---------- */

    public function inventory(): HasOne
    {
        return $this->hasOne(Inventory::class);
    }

    public function jobSkills(): HasMany
    {
        return $this->hasMany(UserJobSkill::class)->orderBy('id');
    }

    public function vehicles(): HasMany
    {
        return $this->hasMany(Vehicle::class, 'owner_id');
    }

    public function properties(): HasMany
    {
        return $this->hasMany(Property::class, 'owner_id');
    }

    public function accessLogs(): HasMany
    {
        return $this->hasMany(AccessLog::class)->latest('logged_at');
    }

    public function job1(): BelongsTo
    {
        return $this->belongsTo(Job::class, 'job1_id');
    }

    public function job2(): BelongsTo
    {
        return $this->belongsTo(Job::class, 'job2_id');
    }

    /* ---------- Accessors ---------- */

    /**
     * Email enmascarado para mostrar en el panel (estilo FenixZone: "**********@gmail.com").
     */
    protected function maskedEmail(): Attribute
    {
        return Attribute::make(
            get: function () {
                if (!$this->email) {
                    return '';
                }
                [$user, $domain] = explode('@', $this->email, 2) + [null, null];
                if (!$domain) {
                    return $this->email;
                }
                return str_repeat('*', max(strlen($user), 8)) . '@' . $domain;
            }
        );
    }

    /**
     * Iniciales del username para avatar (e.g. "Charles_Hyckets" -> "CH").
     */
    protected function initials(): Attribute
    {
        return Attribute::make(
            get: function () {
                $parts = preg_split('/[_\s]+/', (string) $this->username) ?: [];
                $letters = array_map(fn ($p) => mb_substr($p, 0, 1), array_slice($parts, 0, 2));
                return mb_strtoupper(implode('', $letters)) ?: 'OZ';
            }
        );
    }

    /**
     * Nombre completo formateado a partir del username SAMP (Charles_Hyckets -> Charles Hyckets).
     */
    protected function displayName(): Attribute
    {
        return Attribute::make(
            get: fn () => str_replace('_', ' ', (string) $this->username)
        );
    }

    /**
     * Color de la barra de salud según porcentaje.
     */
    public function healthColor(): string
    {
        return match (true) {
            $this->health >= 70 => 'bg-oz-green-500',
            $this->health >= 35 => 'bg-oz-amber-500',
            default => 'bg-oz-red-500',
        };
    }
}
