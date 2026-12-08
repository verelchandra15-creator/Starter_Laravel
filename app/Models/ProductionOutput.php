<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductionOutput extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'production_plan_id',
        'output_date',
        'production_line_id',
        'machine_id',
        'product_id',
        'shift_id',
        'actual_qty',
        'reject_qty',
        'operator_name',
        'notes',
    ];

    protected $casts = [
        'output_date' => 'date',
    ];

    public function productionPlan()
    {
        return $this->belongsTo(ProductionPlan::class);
    }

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
}
