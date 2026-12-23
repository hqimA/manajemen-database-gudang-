<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    /**
     * Display a listing of products
     */
    public function index(Request $request)
    {
        $query = Product::query();

        // Search
        if ($request->has('search') && $request->search) {
            $query->search($request->search);
        }

        // Filter by category
        if ($request->has('category') && $request->category) {
            $query->category($request->category);
        }

        // Filter low stock
        if ($request->has('low_stock') && $request->low_stock) {
            $query->lowStock();
        }

        $products = $query->latest()->paginate(15);
        $categories = Product::select('category')->distinct()->pluck('category');

        return view('products.index', compact('products', 'categories'));
    }

    /**
     * Show the form for creating a new product
     */
    public function create()
    {
        return view('products.create');
    }

    /**
     * Store a newly created product
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:products,name',
            'category' => 'required|string|max:255',
            'unit_of_measure' => 'required|string|max:50',
            'price_per_unit' => 'required|numeric|min:0',
            'min_stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $product = Product::create($request->all());

        // Log audit trail
        $this->logAudit('create', $product);

        return redirect()->route('products.index')
            ->with('success', 'Product created successfully');
    }

    /**
     * Display the specified product
     */
    public function show(Product $product)
    {
        $product->load('inventories', 'transactions');
        $currentStock = $product->getCurrentStock();
        $stockValue = $product->getStockValue();

        return view('products.show', compact('product', 'currentStock', 'stockValue'));
    }

    /**
     * Show the form for editing the specified product
     */
    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    /**
     * Update the specified product
     */
    public function update(Request $request, Product $product)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:products,name,' . $product->id,
            'category' => 'required|string|max:255',
            'unit_of_measure' => 'required|string|max:50',
            'price_per_unit' => 'required|numeric|min:0',
            'min_stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $oldValues = $product->toArray();
        $product->update($request->all());

        // Log audit trail
        $this->logAudit('update', $product, $oldValues);

        return redirect()->route('products.index')
            ->with('success', 'Product updated successfully');
    }

    /**
     * Remove the specified product
     */
    public function destroy(Product $product)
    {
        // Check if user has permission
        if (!auth()->user()->canDelete()) {
            abort(403, 'You do not have permission to delete products');
        }

        // Check if product has inventory
        if ($product->inventories()->exists()) {
            return redirect()->back()
                ->with('error', 'Cannot delete product with existing inventory records');
        }

        $oldValues = $product->toArray();
        $product->delete();

        // Log audit trail
        $this->logAudit('delete', $product, $oldValues);

        return redirect()->route('products.index')
            ->with('success', 'Product deleted successfully');
    }

    /**
     * Log audit trail
     */
    private function logAudit($action, $product, $oldValues = null)
    {
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'model_type' => Product::class,
            'model_id' => $product->id,
            'old_values' => $oldValues,
            'new_values' => $product->toArray(),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'created_at' => now(),
        ]);
    }
}
