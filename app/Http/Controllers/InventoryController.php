<?php

namespace App\Http\Controllers;

use App\Models\InventoryItem;
use App\Models\StockLevel;
use App\Models\IssuanceLog;
use App\Models\StockAdjustment;
use App\Models\ReorderSetting;
use App\Models\Supplier;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class InventoryController extends Controller
{
    /**
     * Get dashboard overview data
     */
    public function getOverview(): JsonResponse
    {
        $totalItems = InventoryItem::where('is_active', true)->count();
        
        $lowStockItems = InventoryItem::where('is_active', true)
            ->get()
            ->filter(fn($item) => $item->isLowStock())
            ->count();
        
        $outOfStockItems = InventoryItem::where('is_active', true)
            ->get()
            ->filter(fn($item) => $item->isOutOfStock())
            ->count();
        
        $soonToExpire = InventoryItem::where('is_active', true)
            ->where('expiry_date', '<=', now()->addDays(30))
            ->where('expiry_date', '>', now())
            ->count();
        
        $recentlyAdded = InventoryItem::where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get()
            ->map(fn($item) => [
                'id' => $item->id,
                'name' => $item->name,
                'code' => $item->code,
                'category' => $item->category,
                'quantity' => $item->getTotalQuantity(),
                'created_at' => $item->created_at->format('Y-m-d H:i'),
            ]);

        return response()->json([
            'totalItems' => $totalItems,
            'lowStockItems' => $lowStockItems,
            'outOfStockItems' => $outOfStockItems,
            'soonToExpireItems' => $soonToExpire,
            'recentlyAdded' => $recentlyAdded,
        ]);
    }

    /**
     * Get stock levels with filters
     */
    public function getStockLevels(Request $request): JsonResponse
    {
        $query = StockLevel::with('item');

        if ($request->has('category')) {
            $query->whereHas('item', fn($q) => $q->where('category', $request->category));
        }

        if ($request->has('warehouse')) {
            $query->where('warehouse', $request->warehouse);
        }

        if ($request->has('department')) {
            $query->where('department', $request->department);
        }

        $stockLevels = $query->get()->map(function ($stock) {
            $item = $stock->item;
            return [
                'id' => $stock->id,
                'itemId' => $item->id,
                'itemName' => $item->name,
                'category' => $item->category,
                'quantity' => $stock->quantity,
                'reservedQuantity' => $stock->reserved_quantity,
                'damagedQuantity' => $stock->damaged_quantity,
                'availableQuantity' => $stock->getAvailableQuantity(),
                'reorderLevel' => $item->reorder_level,
                'warehouse' => $stock->warehouse,
                'department' => $stock->department,
                'status' => $stock->quantity === 0 ? 'Out of Stock' : ($stock->quantity <= $item->reorder_level ? 'Low Stock' : 'In Stock'),
                'lastCounted' => $stock->last_counted?->format('Y-m-d H:i'),
            ];
        });

        $categories = InventoryItem::where('is_active', true)
            ->distinct()
            ->pluck('category');

        $warehouses = StockLevel::distinct()
            ->pluck('warehouse');

        return response()->json([
            'stockLevels' => $stockLevels,
            'categories' => $categories,
            'warehouses' => $warehouses,
        ]);
    }

    /**
     * Get issuance logs and summary
     */
    public function getIssuanceLogs(Request $request): JsonResponse
    {
        $query = IssuanceLog::with(['item', 'issuedBy'])
            ->orderBy('created_at', 'desc');

        if ($request->has('period')) {
            $period = $request->period; // 'today', 'weekly', 'monthly'
            match ($period) {
                'today' => $query->whereDate('created_at', today()),
                'weekly' => $query->where('created_at', '>=', now()->subWeek()),
                'monthly' => $query->where('created_at', '>=', now()->subMonth()),
                default => null,
            };
        }

        $issuanceLogs = $query->get()->map(function ($log) {
            return [
                'id' => $log->id,
                'itemName' => $log->item->name,
                'itemCode' => $log->item->code,
                'quantityIssued' => $log->quantity_issued,
                'recipientName' => $log->recipient_name,
                'recipientType' => $log->recipient_type,
                'recipientDepartment' => $log->recipient_department,
                'reason' => $log->reason,
                'notes' => $log->notes,
                'issuedBy' => $log->issuedBy->first_name . ' ' . $log->issuedBy->last_name,
                'sourceWarehouse' => $log->source_warehouse,
                'createdAt' => $log->created_at->format('Y-m-d H:i'),
            ];
        });

        // Top issued items
        $topIssuedItems = IssuanceLog::with('item')
            ->selectRaw('item_id, SUM(quantity_issued) as total_issued')
            ->where('created_at', '>=', now()->subMonth())
            ->groupBy('item_id')
            ->orderBy('total_issued', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($log) {
                return [
                    'itemName' => $log->item->name,
                    'totalIssued' => $log->total_issued,
                ];
            });

        // Summary by period
        $issuanceToday = IssuanceLog::whereDate('created_at', today())->sum('quantity_issued');
        $issuanceWeekly = IssuanceLog::where('created_at', '>=', now()->subWeek())->sum('quantity_issued');
        $issuanceMonthly = IssuanceLog::where('created_at', '>=', now()->subMonth())->sum('quantity_issued');

        return response()->json([
            'logs' => $issuanceLogs,
            'topIssuedItems' => $topIssuedItems,
            'summary' => [
                'today' => $issuanceToday,
                'weekly' => $issuanceWeekly,
                'monthly' => $issuanceMonthly,
            ],
        ]);
    }

    /**
     * Get stock adjustment logs
     */
    public function getAdjustmentLogs(Request $request): JsonResponse
    {
        $query = StockAdjustment::with(['item', 'adjustedBy'])
            ->orderBy('created_at', 'desc');

        if ($request->has('type')) {
            $query->where('adjustment_type', $request->type);
        }

        $adjustments = $query->get()->map(function ($adj) {
            return [
                'id' => $adj->id,
                'itemName' => $adj->item->name,
                'quantityAdjustment' => $adj->quantity_adjustment,
                'adjustmentType' => $adj->adjustment_type,
                'reason' => $adj->reason,
                'warehouse' => $adj->warehouse,
                'adjustedBy' => $adj->adjustedBy->first_name . ' ' . $adj->adjustedBy->last_name,
                'createdAt' => $adj->created_at->format('Y-m-d H:i'),
            ];
        });

        $adjustmentTypes = ['damaged', 'expired', 'correction', 'loss', 'return', 'received'];

        return response()->json([
            'adjustments' => $adjustments,
            'types' => $adjustmentTypes,
        ]);
    }

    /**
     * Get reorder monitoring data
     */
    public function getReorderMonitoring(Request $request): JsonResponse
    {
        // Items approaching reorder point
        $approachingReorder = InventoryItem::where('is_active', true)
            ->get()
            ->filter(function ($item) {
                $quantity = $item->getTotalQuantity();
                return $quantity > 0 && $quantity <= $item->reorder_level;
            })
            ->map(function ($item) {
                $reorderSettings = ReorderSetting::where('item_id', $item->id)
                    ->with('supplier')
                    ->get();

                return [
                    'id' => $item->id,
                    'name' => $item->name,
                    'code' => $item->code,
                    'currentQuantity' => $item->getTotalQuantity(),
                    'reorderLevel' => $item->reorder_level,
                    'reorderQuantity' => $item->reorder_quantity,
                    'category' => $item->category,
                    'suppliers' => $reorderSettings->map(fn($rs) => [
                        'id' => $rs->supplier->id,
                        'name' => $rs->supplier->name,
                        'code' => $rs->supplier_code,
                        'leadTimeDays' => $rs->lead_time_days,
                        'unitCost' => $rs->unit_cost,
                        'isPreferred' => $rs->is_preferred,
                        'email' => $rs->supplier->email,
                        'phone' => $rs->supplier->phone,
                    ]),
                ];
            })
            ->values();

        // Usage trends (last 30 days)
        $usageTrends = IssuanceLog::where('created_at', '>=', now()->subDays(30))
            ->with('item')
            ->selectRaw('item_id, SUM(quantity_issued) as usage_count')
            ->groupBy('item_id')
            ->orderBy('usage_count', 'desc')
            ->limit(10)
            ->get()
            ->map(function ($trend) {
                $item = $trend->item;
                return [
                    'itemId' => $item->id,
                    'itemName' => $item->name,
                    'usageCount' => $trend->usage_count,
                    'currentQuantity' => $item->getTotalQuantity(),
                    'reorderLevel' => $item->reorder_level,
                ];
            });

        return response()->json([
            'approachingReorder' => $approachingReorder,
            'usageTrends' => $usageTrends,
        ]);
    }

    /**
     * Create a new inventory item
     */
    public function storeItem(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:inventory_items',
            'description' => 'nullable|string',
            'category' => 'required|in:Medical Supplies,Medicine,Equipment,Consumables,Other',
            'unit_price' => 'required|numeric|min:0',
            'unit_of_measure' => 'required|string',
            'reorder_level' => 'required|integer|min:1',
            'reorder_quantity' => 'required|integer|min:1',
            'expiry_date' => 'nullable|date',
            'manufacturer' => 'nullable|string',
            'warehouse_location' => 'nullable|string',
        ]);

        $item = InventoryItem::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Item created successfully',
            'item' => $item,
        ], 201);
    }

    /**
     * Update inventory item
     */
    public function updateItem(Request $request, InventoryItem $item): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:inventory_items,code,' . $item->id,
            'description' => 'nullable|string',
            'category' => 'required|in:Medical Supplies,Medicine,Equipment,Consumables,Other',
            'unit_price' => 'required|numeric|min:0',
            'unit_of_measure' => 'required|string',
            'reorder_level' => 'required|integer|min:1',
            'reorder_quantity' => 'required|integer|min:1',
            'expiry_date' => 'nullable|date',
            'manufacturer' => 'nullable|string',
            'warehouse_location' => 'nullable|string',
        ]);

        $item->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Item updated successfully',
            'item' => $item,
        ]);
    }

    /**
     * Log item issuance
     */
    public function logIssuance(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'item_id' => 'required|exists:inventory_items,id',
            'quantity_issued' => 'required|integer|min:1',
            'recipient_name' => 'required|string',
            'recipient_type' => 'required|in:Patient,Staff,Department,Other',
            'recipient_department' => 'nullable|string',
            'reason' => 'required|string',
            'notes' => 'nullable|string',
            'source_warehouse' => 'required|string',
        ]);

        $log = IssuanceLog::create([
            ...$validated,
            'issued_by' => Auth::id(),
        ]);

        // Update stock level
        $stock = StockLevel::where('item_id', $validated['item_id'])
            ->where('warehouse', $validated['source_warehouse'])
            ->first();

        if ($stock) {
            $stock->quantity -= $validated['quantity_issued'];
            $stock->save();
        }

        return response()->json([
            'success' => true,
            'message' => 'Issuance logged successfully',
            'log' => $log,
        ], 201);
    }

    /**
     * Adjust stock quantity
     */
    public function adjustStock(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'item_id' => 'required|exists:inventory_items,id',
            'quantity_adjustment' => 'required|integer',
            'adjustment_type' => 'required|in:damaged,expired,correction,loss,return,received',
            'reason' => 'required|string',
            'warehouse' => 'required|string',
        ]);

        $adjustment = StockAdjustment::create([
            ...$validated,
            'adjusted_by' => Auth::id(),
        ]);

        // Update stock level
        $stock = StockLevel::where('item_id', $validated['item_id'])
            ->where('warehouse', $validated['warehouse'])
            ->first();

        if ($stock) {
            $stock->quantity += $validated['quantity_adjustment'];
            $stock->save();
        }

        return response()->json([
            'success' => true,
            'message' => 'Stock adjusted successfully',
            'adjustment' => $adjustment,
        ], 201);
    }

    /**
     * Get all suppliers
     */
    public function getSuppliers(): JsonResponse
    {
        $suppliers = Supplier::where('is_active', true)
            ->get()
            ->map(function ($supplier) {
                return [
                    'id' => $supplier->id,
                    'name' => $supplier->name,
                    'code' => $supplier->code,
                    'contactPerson' => $supplier->contact_person,
                    'email' => $supplier->email,
                    'phone' => $supplier->phone,
                    'address' => $supplier->address,
                    'city' => $supplier->city,
                    'country' => $supplier->country,
                    'averageLeadTime' => $supplier->average_lead_time,
                ];
            });

        return response()->json($suppliers);
    }
}
