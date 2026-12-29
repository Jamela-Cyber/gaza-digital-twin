<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Facility extends Model
{
    protected $fillable = [
        'name',
        'type',
        'icon',
        'cost',
        'duration_months',
        'capacity',
    ];

    public function scenarioCells()
    {
        return $this->hasMany(ScenarioCell::class);
    }
}