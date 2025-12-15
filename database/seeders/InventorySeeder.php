<?php

namespace Database\Seeders;

use App\Models\Supplier;
use App\Models\InventoryItem;
use App\Models\StockLevel;
use App\Models\ReorderSetting;
use Illuminate\Database\Seeder;

class InventorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create suppliers
        $suppliers = [
            [
                'name' => 'PharmaTech Inc.',
                'code' => 'PHARMATECH',
                'contact_person' => 'John Smith',
                'email' => 'sales@pharmatech.com',
                'phone' => '+1-800-PHARMA-1',
                'address' => '123 Medical Plaza',
                'city' => 'New York',
                'country' => 'USA',
                'average_lead_time' => 2,
            ],
            [
                'name' => 'Medical Supplies Co.',
                'code' => 'MEDSUP',
                'contact_person' => 'Maria Garcia',
                'email' => 'supplies@medco.com',
                'phone' => '+1-800-MEDSUPP-1',
                'address' => '456 Supply Street',
                'city' => 'Los Angeles',
                'country' => 'USA',
                'average_lead_time' => 4,
            ],
            [
                'name' => 'Global Pharma Solutions',
                'code' => 'GLOBALPHARMA',
                'contact_person' => 'Ahmed Hassan',
                'email' => 'orders@globalpharm.com',
                'phone' => '+1-800-GPHARM-1',
                'address' => '789 Pharma Way',
                'city' => 'Chicago',
                'country' => 'USA',
                'average_lead_time' => 5,
            ],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::create($supplier);
        }

        // Create inventory items
        $items = [
            [
                'name' => 'Surgical Gloves (Sterile)',
                'code' => 'SG-001',
                'description' => 'High-quality sterile surgical gloves',
                'category' => 'Medical Supplies',
                'unit_price' => 0.50,
                'unit_of_measure' => 'box',
                'reorder_level' => 100,
                'reorder_quantity' => 500,
                'manufacturer' => 'LatexCo',
            ],
            [
                'name' => 'Syringes (3ml)',
                'code' => 'SY-002',
                'description' => 'Disposable 3ml syringes',
                'category' => 'Medical Supplies',
                'unit_price' => 0.15,
                'unit_of_measure' => 'unit',
                'reorder_level' => 200,
                'reorder_quantity' => 350,
                'manufacturer' => 'SyringeMax',
            ],
            [
                'name' => 'Insulin Injection',
                'code' => 'IN-003',
                'description' => 'Insulin vials for diabetic patients',
                'category' => 'Medicine',
                'unit_price' => 8.50,
                'unit_of_measure' => 'unit',
                'reorder_level' => 50,
                'reorder_quantity' => 200,
                'expiry_date' => now()->addMonths(6),
                'manufacturer' => 'PharmaCorp',
            ],
            [
                'name' => 'Paracetamol 500mg',
                'code' => 'PC-004',
                'description' => 'Paracetamol tablets 500mg',
                'category' => 'Medicine',
                'unit_price' => 0.05,
                'unit_of_measure' => 'bottle',
                'reorder_level' => 100,
                'reorder_quantity' => 300,
                'manufacturer' => 'MediPharma',
            ],
            [
                'name' => 'Cotton Balls',
                'code' => 'CB-005',
                'description' => 'Sterile cotton balls for medical use',
                'category' => 'Consumables',
                'unit_price' => 0.25,
                'unit_of_measure' => 'pack',
                'reorder_level' => 80,
                'reorder_quantity' => 200,
                'manufacturer' => 'CottonMed',
            ],
            [
                'name' => 'Alcohol Swabs',
                'code' => 'AS-006',
                'description' => 'Alcohol swabs for sterilization',
                'category' => 'Consumables',
                'unit_price' => 0.02,
                'unit_of_measure' => 'piece',
                'reorder_level' => 300,
                'reorder_quantity' => 800,
                'manufacturer' => 'SterileSwab',
            ],
            [
                'name' => 'Bandages (Assorted)',
                'code' => 'BD-007',
                'description' => 'Assorted sterile bandages',
                'category' => 'Medical Supplies',
                'unit_price' => 1.25,
                'unit_of_measure' => 'pack',
                'reorder_level' => 50,
                'reorder_quantity' => 150,
                'manufacturer' => 'BandageCo',
            ],
        ];

        foreach ($items as $item) {
            InventoryItem::create($item);
        }

        // Create stock levels
        $inventoryItems = InventoryItem::all();
        foreach ($inventoryItems as $item) {
            StockLevel::create([
                'item_id' => $item->id,
                'warehouse' => 'Main',
                'department' => null,
                'quantity' => rand($item->reorder_level - 50, $item->reorder_level + 400),
                'reserved_quantity' => 0,
                'damaged_quantity' => 0,
                'last_counted' => now(),
            ]);

            StockLevel::create([
                'item_id' => $item->id,
                'warehouse' => 'Main',
                'department' => 'Emergency Room',
                'quantity' => rand(20, 150),
                'reserved_quantity' => 0,
                'damaged_quantity' => 0,
            ]);

            StockLevel::create([
                'item_id' => $item->id,
                'warehouse' => 'Main',
                'department' => 'Pharmacy Ward',
                'quantity' => rand(10, 100),
                'reserved_quantity' => 0,
                'damaged_quantity' => 0,
            ]);
        }

        // Create reorder settings
        $suppliers = Supplier::all();
        $items = InventoryItem::all();
        
        foreach ($items as $item) {
            $supplier = $suppliers->random();
            ReorderSetting::create([
                'item_id' => $item->id,
                'supplier_id' => $supplier->id,
                'reorder_level' => $item->reorder_level,
                'reorder_quantity' => $item->reorder_quantity,
                'unit_cost' => $item->unit_price * 0.7,
                'lead_time_days' => rand(2, 7),
                'supplier_code' => strtoupper($item->code) . '-' . strtoupper($supplier->code),
                'is_preferred' => true,
            ]);
        }
    }
}
