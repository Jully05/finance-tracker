<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    public const ICONS = [
        'pets', 'flight', 'work', 'fitness_center', 'school', 'home',
        'directions_car', 'local_hospital', 'sports_esports', 'card_giftcard',
        'child_care', 'spa',
    ];

    protected $fillable = ['user_id', 'name', 'icon'];

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}
