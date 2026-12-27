<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AffiliateLevel extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'commission_percentage',
        'sales_requirement',
        'icon',
        'color',
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }
}
