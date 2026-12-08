<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductionLine extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['code', 'name', 'description', 'is_active'];

    public function machines()
    {
        return $this->hasMany(Machine::class);
    }

    public function productionPlans()
    {
        return $this->hasMany(ProductionPlan::class);
    }

    public function productionOutputs()
    {
        return $this->hasMany(ProductionOutput::class);
    }

    public function downtimes()
    {
        return $this->hasMany(Downtime::class);
    }
}
