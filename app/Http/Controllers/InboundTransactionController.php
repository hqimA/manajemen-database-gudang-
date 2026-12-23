<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\Inventory;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class InboundTransactionController extends Controller
{
    /**
     * Display a listing of inbound transactions
     */
    public function index(Request $request)
    {
        $query = Transaction::with(['product', 'supplier', 'creator'])
            ->inbound();

        // Filter by date range
        if ($request->has('start_date') && $request->has('end_date')) {
            $query->dateRange($request->start_date, $request->end_date);
        }

        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->status($request->status);
        }

        $transactions = $query->latest('transaction_date')->paginate(20);

        return view('transactions.inbound.index', compact('transactions'));
    }

    /**
     * Show the form for creating a new inbound transaction
     */
    public function create()
    {
        $products = Product::orderBy('name')->get();
        $suppliers = Supplier::orderBy('name')->get();

        return view('transactions.inbound.create', compact('products', 'suppliers'));
    }

    /**
     * Store a newly created inbound transaction
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'transaction_date' => 'required|date|before_or_equal:today',
            'product_id' => 'required|exists:products,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'quantity' => 'required|integer|min:1',
            'unit_price' => 'required|numeric|min:0',
            'warehouse_location' => 'required|string|max:255',
            'expiration_date' => 'nullable|date|after:today',
            'batch_number' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Validate expiration date is not in the past
        if ($request->expiration_date && Carbon::parse($request->expiration_date)->isPast()) {
            return redirect()->back()
                ->with('error', 'Expiration date cannot be in the past')
                ->withInput();
        }

        DB::beginTransaction();

        try {
            // Calculate total price
            $totalPrice = $request->quantity * $request->unit_price;

            // Create transaction record
            $transaction = Transaction::create([
                'transaction_date' => $request->transaction_date,
                'transaction_type' => Transaction::TYPE_INBOUND,
                'status' => Transaction::STATUS_APPROVED, // Auto-approve inbound
                'product_id' => $request->product_id,
                'supplier_id' => $request->supplier_id,
                'quantity' => $request->quantity,
                'unit_price' => $request->unit_price,
                'total_price' => $totalPrice,
                'notes' => $request->notes,
                'created_by' => auth()->id(),
                'approved_by' => auth()->id(),
                'approved_at' => now(),
            ]);

            // Create or update inventory record
            $inventory = Inventory::create([
                'product_id' => $request->product_id,
                'quantity' => $request->quantity,
                'reserved_quantity' => 0,
                'warehouse_location' => $request->warehouse_location,
                'entry_date' => $request->transaction_date,
                'expiration_date' => $request->expiration_date,
                'batch_number' => $request->batch_number ?? 'BATCH-' . time(),
            ]);

            // Log audit trail
            $this->logAudit('create', $transaction);

            DB::commit();

            return redirect()->route('transactions.inbound.index')
                ->with('success', 'Inbound transaction created successfully. Stock has been updated.');

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()
                ->with('error', 'Failed to create transaction: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified inbound transaction
     */
    public function show(Transaction $transaction)
    {
        if (!$transaction->isInbound()) {
            abort(404, 'Transaction not found');
        }

        $transaction->load(['product', 'supplier', 'creator', 'approver']);

        return view('transactions.inbound.show', compact('transaction'));
    }

    /**
     * Log audit trail
     */
    private function logAudit($action, $transaction, $oldValues = null)
    {
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'model_type' => Transaction::class,
            'model_id' => $transaction->id,
            'old_values' => $oldValues,
            'new_values' => $transaction->toArray(),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'created_at' => now(),
        ]);
    }
}
