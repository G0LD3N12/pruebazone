<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Property extends Model
{
    use HasFactory;

    public const TYPE_CASA = 'casa';
    public const TYPE_NEGOCIO = 'negocio';
    public const TYPE_FABRICA = 'fabrica';
    public const TYPE_GASOLINERA = 'gasolinera';
    public const TYPE_ESTACIONAMIENTO = 'estacionamiento';

    protected $fillable = ['owner_id', 'type', 'address', 'price'];

    protected $casts = [
        'price' => 'decimal:2',
    ];

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }
}
