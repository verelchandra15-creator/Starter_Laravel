<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Machine extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['production_line_id', 'code', 'name', 'status', 'description'];

    public function productionLine()
    {
        return $this->belongsTo(ProductionLine::class);
    }

    public function downtimes()
    {
        return $this->hasMany(Downtime::class);
    }
}
