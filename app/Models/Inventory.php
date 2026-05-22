<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Inventory extends Model
{
    use HasFactory;

    protected $primaryKey = 'user_id';
    public $incrementing = false;
    protected $keyType = 'int';

    protected $fillable = [
        'user_id',
        'drugs_crack', 'meds', 'marihuana',
        'phone_book', 'gun_parts', 'repair_kits', 'radio',
        'totems', 'oz_coins_inv',
        'gun_pistol', 'gun_shotgun', 'gun_smg', 'gun_assault', 'gun_rifle',
        'melee', 'grenades', 'gifts', 'camera',
        'lockpick', 'bandages', 'water_bottles', 'food_kits', 'mask',
    ];

    protected $casts = [
        'phone_book' => 'boolean',
        'radio' => 'boolean',
        'melee' => 'boolean',
        'camera' => 'boolean',
        'mask' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
