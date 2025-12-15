<?php

namespace App\Http\Controllers;

use App\Models\InventoryItem;
use App\Models\IssuanceLog;
use App\Models\StockLevel;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MedicalStaffController extends Controller
{
    /**
     * Get available items for requesting with stock information
     */
    public function getAvailableItems(Request $request): JsonResponse
    {
        $query = InventoryItem::where('is_active', true);

        if ($request->has('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('code', 'like', "%{$search}%");
        }

        if ($request->has('category')) {
            $query->where('category', $request->category);
        }

        $items = $query->get()->map(function ($item) {
            $totalQuantity = $item->getTotalQuantity();
            return [
                'id' => $item->id,
                'name' => $item->name,
                'code' => $item->code,
                'category' => $item->category,
                'description' => $item->description,
                'unitOfMeasure' => $item->unit_of_measure,
                'unitPrice' => $item->unit_price,
                'totalAvailable' => $totalQuantity,
                'stockStatus' => $totalQuantity === 0 ? 'Out of Stock' : ($item->isLowStock() ? 'Low Stock' : 'Available'),
                'isOutOfStock' => $item->isOutOfStock(),
                'isLowStock' => $item->isLowStock(),
                'expiryDate' => $item->expiry_date?->format('Y-m-d'),
                'isSoonToExpire' => $item->isSoonToExpire(),
            ];
        });

        $categories = InventoryItem::where('is_active', true)
            ->distinct()
            ->pluck('category');

        return response()->json([
            'items' => $items,
            'categories' => $categories,
        ]);
    }

    /**
     * Submit an item request/requisition
     */
    public function submitRequest(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'item_id' => 'required|exists:inventory_items,id',
            'quantity' => 'required|integer|min:1',
            'reason' => 'required|string',
            'department' => 'required|string',
            'urgency' => 'required|in:low,medium,high',
            'notes' => 'nullable|string',
        ]);

        // Create issuance log as a request (recipient_type = 'medical_staff_request')
        $issuanceLog = IssuanceLog::create([
            'item_id' => $validated['item_id'],
            'issued_by' => Auth::id(),
            'quantity_issued' => $validated['quantity'],
            'recipient_name' => Auth::user()->first_name . ' ' . Auth::user()->last_name,
            'recipient_type' => 'medical_staff_request',
            'recipient_department' => $validated['department'],
            'reason' => $validated['reason'],
            'notes' => $validated['notes'] ?? '',
            'source_warehouse' => 'pending_approval',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Request submitted successfully',
            'requestId' => $issuanceLog->id,
            'estimatedApprovalTime' => '24-48 hours',
        ]);
    }

    /**
     * Get medical staff's requests with status tracking
     */
    public function getMyRequests(Request $request): JsonResponse
    {
        $userId = Auth::id();
        $statuses = ['Pending', 'Approved', 'Rejected', 'Ready for Pickup', 'Completed'];

        $query = IssuanceLog::with(['item', 'issuedBy'])
            ->where('recipient_type', 'medical_staff_request')
            ->where(function ($q) use ($userId) {
                $q->where('issued_by', $userId)
                  ->orWhere('recipient_name', 'LIKE', '%' . Auth::user()->first_name . '%');
            })
            ->orderBy('created_at', 'desc');

        if ($request->has('status')) {
            $status = $request->status;
            // Filter by status based on source_warehouse field or custom logic
            $query->where('source_warehouse', 'like', "%{$status}%");
        }

        $requests = $query->get()->map(function ($log) {
            // Determine status based on source_warehouse or notes
            $status = 'Pending';
            if (strpos($log->source_warehouse, 'approved') !== false) {
                $status = 'Approved';
            } elseif (strpos($log->source_warehouse, 'rejected') !== false) {
                $status = 'Rejected';
            } elseif (strpos($log->source_warehouse, 'ready') !== false) {
                $status = 'Ready for Pickup';
            } elseif (strpos($log->source_warehouse, 'completed') !== false) {
                $status = 'Completed';
            }

            return [
                'id' => $log->id,
                'itemName' => $log->item->name,
                'itemCode' => $log->item->code,
                'quantityRequested' => $log->quantity_issued,
                'quantityReceived' => strpos($log->source_warehouse, 'completed') !== false ? $log->quantity_issued : 0,
                'unitOfMeasure' => $log->item->unit_of_measure,
                'reason' => $log->reason,
                'department' => $log->recipient_department,
                'status' => $status,
                'requestedDate' => $log->created_at->format('Y-m-d H:i'),
                'approvalDate' => $log->updated_at->format('Y-m-d H:i'),
                'staffNotes' => $log->notes,
                'isReceived' => strpos($log->source_warehouse, 'completed') !== false,
                'requesterId' => $log->issued_by,
            ];
        });

        // Summary statistics
        $pending = $requests->where('status', 'Pending')->count();
        $approved = $requests->where('status', 'Approved')->count();
        $readyForPickup = $requests->where('status', 'Ready for Pickup')->count();
        $completed = $requests->where('status', 'Completed')->count();

        return response()->json([
            'requests' => $requests,
            'summary' => [
                'total' => $requests->count(),
                'pending' => $pending,
                'approved' => $approved,
                'readyForPickup' => $readyForPickup,
                'completed' => $completed,
            ],
            'statuses' => $statuses,
        ]);
    }

    /**
     * Acknowledge receipt of requested items
     */
    public function acknowledgeReceipt(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'request_id' => 'required|exists:issuance_logs,id',
            'quantityReceived' => 'required|integer|min:1',
            'acknowledgedBy' => 'required|string',
        ]);

        $issuanceLog = IssuanceLog::findOrFail($validated['request_id']);

        // Update the issuance log to mark as completed
        $issuanceLog->update([
            'source_warehouse' => 'completed',
            'notes' => $issuanceLog->notes . "\nAcknowledged receipt by: " . $validated['acknowledgedBy'] . " on " . now()->format('Y-m-d H:i'),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Receipt acknowledged successfully',
            'completionDate' => $issuanceLog->updated_at->format('Y-m-d H:i'),
        ]);
    }

    /**
     * Get request history and analytics
     */
    public function getRequestHistory(Request $request): JsonResponse
    {
        $userId = Auth::id();
        $period = $request->get('period', 'monthly'); // 'weekly', 'monthly', 'yearly'

        $query = IssuanceLog::where('recipient_type', 'medical_staff_request')
            ->where('issued_by', $userId);

        // Apply period filter
        match ($period) {
            'weekly' => $query->where('created_at', '>=', now()->subWeek()),
            'monthly' => $query->where('created_at', '>=', now()->subMonth()),
            'yearly' => $query->where('created_at', '>=', now()->subYear()),
            default => null,
        };

        $totalRequests = $query->count();
        $totalItems = $query->sum('quantity_issued');
        $completedRequests = $query->where('source_warehouse', 'completed')->count();
        $pendingRequests = $query->where('source_warehouse', 'pending_approval')->count();

        // Top requested items
        $topItems = $query->selectRaw('item_id, item_id, SUM(quantity_issued) as total_quantity')
            ->groupBy('item_id')
            ->orderBy('total_quantity', 'desc')
            ->limit(5)
            ->get()
            ->load('item')
            ->map(function ($log) {
                return [
                    'itemName' => $log->item->name,
                    'totalRequested' => $log->total_quantity,
                ];
            });

        return response()->json([
            'statistics' => [
                'totalRequests' => $totalRequests,
                'totalItemsRequested' => $totalItems,
                'completedRequests' => $completedRequests,
                'pendingRequests' => $pendingRequests,
                'completionRate' => $totalRequests > 0 ? round(($completedRequests / $totalRequests) * 100, 1) : 0,
            ],
            'topItems' => $topItems,
            'period' => $period,
        ]);
    }

    /**
     * Get categories for filtering
     */
    public function getCategories(): JsonResponse
    {
        $categories = InventoryItem::where('is_active', true)
            ->distinct()
            ->pluck('category');

        return response()->json(['categories' => $categories]);
    }
}
