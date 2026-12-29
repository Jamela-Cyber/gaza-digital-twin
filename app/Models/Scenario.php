<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Scenario extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'description',
        'total_cost',
        'total_duration',
        'total_beneficiaries',
        'green_percentage',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scenarioCells()
    {
        return $this->hasMany(ScenarioCell::class);
    }

    public function votes()
    {
        return $this->hasMany(Vote::class);
    }
}