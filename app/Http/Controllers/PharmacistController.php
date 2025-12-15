<?php

namespace App\Http\Controllers;

use App\Models\Prescription;
use App\Models\PrescriptionMedicine;
use App\Models\DispensingRecord;
use App\Models\InventoryItem;
use App\Models\StockLevel;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PharmacistController extends Controller
{
    /**
     * Get approved prescriptions awaiting dispensing
     */
    public function getApprovedPrescriptions(Request $request): JsonResponse
    {
        $query = Prescription::with(['medicines', 'issuedBy'])
            ->where('status', 'approved')
            ->orderBy('prescription_date', 'desc');

        if ($request->has('search')) {
            $search = $request->search;
            $query->where('prescription_number', 'like', "%{$search}%")
                ->orWhere('patient_name', 'like', "%{$search}%");
        }

        $prescriptions = $query->get()->map(function ($prescription) {
            $medicines = $prescription->medicines->map(function ($medicine) {
                $availableQty = $medicine->item ? $medicine->item->getTotalQuantity() : 0;
                return [
                    'id' => $medicine->id,
                    'medicineName' => $medicine->medicine_name,
                    'quantityPrescribed' => $medicine->quantity_prescribed,
                    'unitOfMeasure' => $medicine->unit_of_measure,
                    'dosage' => $medicine->dosage,
                    'frequency' => $medicine->frequency,
                    'duration' => $medicine->duration,
                    'notes' => $medicine->notes,
                    'availableQuantity' => $availableQty,
                    'canDispense' => $availableQty >= $medicine->quantity_prescribed,
                ];
            });

            $canDispenseAll = $medicines->every(fn($m) => $m['canDispense']);

            return [
                'id' => $prescription->id,
                'prescriptionNumber' => $prescription->prescription_number,
                'patientName' => $prescription->patient_name,
                'patientId' => $prescription->patient_id,
                'prescriptionDate' => $prescription->prescription_date->format('Y-m-d'),
                'issuedBy' => $prescription->issuedBy->first_name . ' ' . $prescription->issuedBy->last_name,
                'status' => $prescription->status,
                'medicines' => $medicines,
                'canDispenseAll' => $canDispenseAll,
                'medicineCount' => $medicines->count(),
                'notes' => $prescription->notes,
            ];
        });

        return response()->json([
            'prescriptions' => $prescriptions,
            'count' => $prescriptions->count(),
        ]);
    }

    /**
     * Get prescription details
     */
    public function getPrescriptionDetail($prescriptionId): JsonResponse
    {
        $prescription = Prescription::with(['medicines', 'issuedBy', 'dispensingRecords'])
            ->find($prescriptionId);

        if (!$prescription) {
            return response()->json(['error' => 'Prescription not found'], 404);
        }

        return response()->json([
            'prescription' => $prescription,
        ]);
    }

    /**
     * Dispense medicines for a prescription
     */
    public function dispenseMedicines(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'prescription_id' => 'required|exists:prescriptions,id',
            'medicines' => 'required|array',
            'medicines.*.prescription_medicine_id' => 'required',
            'medicines.*.batch_number' => 'required|string',
            'medicines.*.expiry_date' => 'required|date',
            'medicines.*.quantity_dispensed' => 'required|integer|min:1',
            'medicines.*.unit_price' => 'nullable|numeric',
            'medicines.*.notes' => 'nullable|string',
        ]);

        try {
            $dispensingRecords = [];

            foreach ($validated['medicines'] as $medicine) {
                $prescriptionMedicine = PrescriptionMedicine::find($medicine['prescription_medicine_id']);

                $record = DispensingRecord::create([
                    'prescription_id' => $validated['prescription_id'],
                    'prescription_medicine_id' => $medicine['prescription_medicine_id'],
                    'item_id' => $prescriptionMedicine->item_id,
                    'medicine_name' => $prescriptionMedicine->medicine_name,
                    'quantity_dispensed' => $medicine['quantity_dispensed'],
                    'batch_number' => $medicine['batch_number'],
                    'expiry_date' => $medicine['expiry_date'],
                    'unit_price' => $medicine['unit_price'] ?? 0,
                    'dispensed_by' => Auth::id(),
                    'dispensed_date' => now(),
                    'notes' => $medicine['notes'] ?? '',
                ]);

                $dispensingRecords[] = $record;
            }

            // Update prescription status to dispensed
            $prescription = Prescription::find($validated['prescription_id']);
            $prescription->update(['status' => 'dispensed']);

            return response()->json([
                'success' => true,
                'message' => 'Medicines dispensed successfully',
                'dispensingRecordCount' => count($dispensingRecords),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error dispensing medicines: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Record medicine return
     */
    public function recordReturn(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'dispensing_record_id' => 'required|exists:dispensing_records,id',
            'return_reason' => 'required|string',
            'quantity_returned' => 'required|integer|min:1',
        ]);

        $record = DispensingRecord::findOrFail($validated['dispensing_record_id']);

        $record->update([
            'is_returned' => true,
            'return_date' => now(),
            'return_reason' => $validated['return_reason'],
            'quantity_dispensed' => $record->quantity_dispensed - $validated['quantity_returned'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Medicine return recorded successfully',
        ]);
    }

    /**
     * Get dispensing dashboard overview
     */
    public function getDispensingOverview(): JsonResponse
    {
        $totalPending = Prescription::where('status', 'approved')->count();
        $totalDispensed = DispensingRecord::count();
        $totalReturns = DispensingRecord::where('is_returned', true)->count();
        $todaysDispensed = DispensingRecord::whereDate('dispensed_date', today())->count();

        return response()->json([
            'totalPending' => $totalPending,
            'totalDispensed' => $totalDispensed,
            'totalReturns' => $totalReturns,
            'todaysDispensed' => $todaysDispensed,
        ]);
    }

    /**
     * Get medicine batch information
     */
    public function getMedicineBatches(Request $request): JsonResponse
    {
        $query = DispensingRecord::with(['item', 'prescription', 'dispensedBy'])
            ->selectRaw('batch_number, medicine_name, item_id, expiry_date, COUNT(*) as quantity, SUM(quantity_dispensed) as total_quantity')
            ->groupBy('batch_number', 'medicine_name', 'item_id', 'expiry_date');

        if ($request->has('medicine')) {
            $query->where('medicine_name', 'like', '%' . $request->medicine . '%');
        }

        $batches = $query->get()->map(function ($batch) {
            $isExpired = $batch->expiry_date && $batch->expiry_date->isPast();
            $isExpiringSoon = !$isExpired && $batch->expiry_date && $batch->expiry_date->diffInDays(now()) <= 30;

            return [
                'batchNumber' => $batch->batch_number,
                'medicineName' => $batch->medicine_name,
                'itemId' => $batch->item_id,
                'expiryDate' => $batch->expiry_date->format('Y-m-d'),
                'totalQuantity' => $batch->total_quantity ?? 0,
                'recordCount' => $batch->quantity,
                'isExpired' => $isExpired,
                'isExpiringSoon' => $isExpiringSoon,
                'daysUntilExpiry' => $batch->expiry_date ? $batch->expiry_date->diffInDays(now()) : null,
            ];
        });

        // Filter expired
        $expiredBatches = $batches->filter(fn($b) => $b['isExpired']);
        $expiringSoonBatches = $batches->filter(fn($b) => $b['isExpiringSoon']);
        $validBatches = $batches->filter(fn($b) => !$b['isExpired'] && !$b['isExpiringSoon']);

        return response()->json([
            'allBatches' => $batches,
            'expiredBatches' => $expiredBatches,
            'expiringSoonBatches' => $expiringSoonBatches,
            'validBatches' => $validBatches,
        ]);
    }

    /**
     * Get expiry alerts
     */
    public function getExpiryAlerts(): JsonResponse
    {
        $expiringSoon = DispensingRecord::where('expiry_date', '<=', now()->addDays(30))
            ->where('expiry_date', '>', now())
            ->where('is_returned', false)
            ->with(['item', 'prescription'])
            ->orderBy('expiry_date', 'asc')
            ->get();

        $expired = DispensingRecord::where('expiry_date', '<', now())
            ->where('is_returned', false)
            ->with(['item', 'prescription'])
            ->orderBy('expiry_date', 'desc')
            ->get();

        $expiringSoonData = $expiringSoon->map(function ($record) {
            return [
                'id' => $record->id,
                'medicineName' => $record->medicine_name,
                'batchNumber' => $record->batch_number,
                'expiryDate' => $record->expiry_date->format('Y-m-d'),
                'daysUntilExpiry' => $record->expiry_date->diffInDays(now()),
                'quantityInStock' => $record->quantity_dispensed,
                'severity' => $record->expiry_date->diffInDays(now()) <= 7 ? 'critical' : 'warning',
            ];
        });

        $expiredData = $expired->map(function ($record) {
            return [
                'id' => $record->id,
                'medicineName' => $record->medicine_name,
                'batchNumber' => $record->batch_number,
                'expiryDate' => $record->expiry_date->format('Y-m-d'),
                'daysExpired' => now()->diffInDays($record->expiry_date),
                'quantityInStock' => $record->quantity_dispensed,
                'severity' => 'critical',
            ];
        });

        return response()->json([
            'expiringSoon' => $expiringSoonData,
            'expired' => $expiredData,
            'totalCritical' => $expired->count() + $expiringSoon->filter(fn($r) => $r['severity'] === 'critical')->count(),
            'totalWarning' => $expiringSoon->filter(fn($r) => $r['severity'] === 'warning')->count(),
        ]);
    }

    /**
     * Get returned and restocked medicines
     */
    public function getReturnedAndRestocked(Request $request): JsonResponse
    {
        $returns = DispensingRecord::where('is_returned', true)
            ->with(['prescription', 'dispensedBy'])
            ->orderBy('return_date', 'desc')
            ->get()
            ->map(function ($record) {
                return [
                    'id' => $record->id,
                    'medicineName' => $record->medicine_name,
                    'batchNumber' => $record->batch_number,
                    'quantityReturned' => $record->quantity_dispensed,
                    'returnDate' => $record->return_date->format('Y-m-d H:i'),
                    'returnReason' => $record->return_reason,
                    'prescriptionNumber' => $record->prescription->prescription_number,
                ];
            });

        // Group by medicine for restock tracking
        $restockSummary = $returns->groupBy('medicineName')
            ->map(function ($items) {
                return [
                    'medicineName' => $items[0]['medicineName'],
                    'totalReturned' => $items->sum('quantityReturned'),
                    'returnCount' => $items->count(),
                ];
            })
            ->values();

        return response()->json([
            'returns' => $returns,
            'restockSummary' => $restockSummary,
            'totalReturns' => $returns->count(),
        ]);
    }
}
