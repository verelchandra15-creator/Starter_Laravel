<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductionPlan extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'plan_date',
        'production_line_id',
        'machine_id',
        'product_id',
        'shift_id',
        'target_qty',
        'notes',
    ];

    protected $casts = [
        'plan_date' => 'date',
    ];

    public function productionLine()
    {
        return $this->belongsTo(ProductionLine::class);
    }

    public function machine()
    {
        return $this->belongsTo(Machine::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function shift()
    {
        return $this->belongsTo(Shift::class);
    }

    public function outputs()
    {
        return $this->hasMany(ProductionOutput::class);
    }

    public function getTotalActualAttribute(): int
    {
        return (int) $this->outputs->sum('actual_qty');
    }

    public function getTotalRejectAttribute(): int
    {
        return (int) $this->outputs->sum('reject_qty');
    }

    public function getAchievementPercentAttribute(): float
    {
        if ($this->target_qty <= 0) {
            return 0;
        }
        return round(($this->total_actual / $this->target_qty) * 100, 1);
    }
}
