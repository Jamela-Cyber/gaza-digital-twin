<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScenarioCell extends Model
{
    protected $fillable = [
        'scenario_id',
        'facility_id',
        'row_index',
        'col_index',
    ];

    public function scenario()
    {
        return $this->belongsTo(Scenario::class);
    }

    public function facility()
    {
        return $this->belongsTo(Facility::class);
    }
}