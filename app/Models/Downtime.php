<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Downtime extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'downtime_date',
        'production_line_id',
        'machine_id',
        'shift_id',
        'start_time',
        'end_time',
        'duration_minutes',
        'category',
        'reason',
        'notes',
    ];

    protected $casts = [
        'downtime_date' => 'date',
    ];

    public function productionLine()
    {
        return $this->belongsTo(ProductionLine::class);
    }

    public function machine()
    {
        return $this->belongsTo(Machine::class);
    }

    public function shift()
    {
        return $this->belongsTo(Shift::class);
    }
}
