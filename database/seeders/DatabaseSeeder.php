<?php

namespace Database\Seeders;

use App\Models\Downtime;
use App\Models\Machine;
use App\Models\Product;
use App\Models\ProductionLine;
use App\Models\ProductionOutput;
use App\Models\ProductionPlan;
use App\Models\Shift;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@makl.co.id'],
            ['name' => 'Admin Produksi MAKL', 'password' => Hash::make('password')]
        );

        $lineA = ProductionLine::create(['code' => 'LINE-A', 'name' => 'Lini Fabrikasi & Las', 'description' => 'Proses pemotongan dan pengelasan rangka bed']);
        $lineB = ProductionLine::create(['code' => 'LINE-B', 'name' => 'Lini Perakitan Bed', 'description' => 'Perakitan akhir tempat tidur rumah sakit']);
        $lineC = ProductionLine::create(['code' => 'LINE-C', 'name' => 'Lini Plastik & Castor', 'description' => 'Blow molding dan perakitan roda medis']);

        $m1 = Machine::create(['production_line_id' => $lineA->id, 'code' => 'MC-LAS-01', 'name' => 'Robot Welding 01', 'status' => 'running']);
        $m2 = Machine::create(['production_line_id' => $lineA->id, 'code' => 'MC-CNC-02', 'name' => 'Laser Cutting CNC 02', 'status' => 'running']);
        $m3 = Machine::create(['production_line_id' => $lineB->id, 'code' => 'MC-ASM-01', 'name' => 'Assembly Jig Bed 01', 'status' => 'running']);
        $m4 = Machine::create(['production_line_id' => $lineC->id, 'code' => 'MC-INJ-01', 'name' => 'Blow Molding 01', 'status' => 'maintenance']);

        $p1 = Product::create(['code' => 'BED-EL-01', 'name' => 'Hospital Bed Elektrik 3 Crank', 'category' => 'Hospital Bed', 'unit' => 'Unit']);
        $p2 = Product::create(['code' => 'BED-MN-02', 'name' => 'Hospital Bed Manual 2 Crank', 'category' => 'Hospital Bed', 'unit' => 'Unit']);
        $p3 = Product::create(['code' => 'STR-01', 'name' => 'Emergency Stretcher', 'category' => 'Stretcher', 'unit' => 'Unit']);
        $p4 = Product::create(['code' => 'TRL-01', 'name' => 'Troli Instrumen Medis', 'category' => 'Troli', 'unit' => 'Unit']);

        $s1 = Shift::create(['name' => 'Shift 1 (Pagi)', 'start_time' => '07:00', 'end_time' => '15:00']);
        $s2 = Shift::create(['name' => 'Shift 2 (Sore)', 'start_time' => '15:00', 'end_time' => '23:00']);
        $s3 = Shift::create(['name' => 'Shift 3 (Malam)', 'start_time' => '23:00', 'end_time' => '07:00']);

        $today = now()->toDateString();

        $plan1 = ProductionPlan::create([
            'plan_date' => $today,
            'production_line_id' => $lineA->id,
            'machine_id' => $m1->id,
            'product_id' => $p1->id,
            'shift_id' => $s1->id,
            'target_qty' => 50,
            'notes' => 'Target reguler pagi',
        ]);

        $plan2 = ProductionPlan::create([
            'plan_date' => $today,
            'production_line_id' => $lineB->id,
            'machine_id' => $m3->id,
            'product_id' => $p2->id,
            'shift_id' => $s1->id,
            'target_qty' => 40,
        ]);

        $plan3 = ProductionPlan::create([
            'plan_date' => $today,
            'production_line_id' => $lineB->id,
            'machine_id' => $m3->id,
            'product_id' => $p3->id,
            'shift_id' => $s2->id,
            'target_qty' => 30,
        ]);

        ProductionOutput::create([
            'production_plan_id' => $plan1->id,
            'output_date' => $today,
            'production_line_id' => $lineA->id,
            'machine_id' => $m1->id,
            'product_id' => $p1->id,
            'shift_id' => $s1->id,
            'actual_qty' => 48,
            'reject_qty' => 2,
            'operator_name' => 'Budi Santoso',
            'notes' => '2 unit las kurang rapi',
        ]);

        ProductionOutput::create([
            'production_plan_id' => $plan2->id,
            'output_date' => $today,
            'production_line_id' => $lineB->id,
            'machine_id' => $m3->id,
            'product_id' => $p2->id,
            'shift_id' => $s1->id,
            'actual_qty' => 42,
            'reject_qty' => 0,
            'operator_name' => 'Andi Wijaya',
            'notes' => 'Melebihi target',
        ]);

        ProductionOutput::create([
            'production_plan_id' => $plan3->id,
            'output_date' => $today,
            'production_line_id' => $lineB->id,
            'machine_id' => $m3->id,
            'product_id' => $p3->id,
            'shift_id' => $s2->id,
            'actual_qty' => 22,
            'reject_qty' => 1,
            'operator_name' => 'Rudi Hartono',
            'notes' => 'Sempat terkendala material roda',
        ]);

        Downtime::create([
            'downtime_date' => $today,
            'production_line_id' => $lineA->id,
            'machine_id' => $m1->id,
            'shift_id' => $s1->id,
            'start_time' => '09:30',
            'end_time' => '10:00',
            'duration_minutes' => 30,
            'category' => 'Mekanik',
            'reason' => 'Penggantian tip nozzle las',
        ]);

        Downtime::create([
            'downtime_date' => $today,
            'production_line_id' => $lineC->id,
            'machine_id' => $m4->id,
            'shift_id' => $s2->id,
            'start_time' => '16:00',
            'end_time' => '16:45',
            'duration_minutes' => 45,
            'category' => 'Elektrik',
            'reason' => 'Sensor suhu pemanas error',
        ]);
    }
}
