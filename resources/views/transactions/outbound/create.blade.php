@extends('layouts.app')

@section('title', 'Create Outbound Transaction')
@section('page-title', 'New Outbound Transaction')
@section('page-description', 'Record stock outgoing')

@section('content')
<div class="max-w-3xl">
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8">
        <form action="{{ route('transactions.outbound.store') }}" method="POST" class="space-y-6">
            @csrf

            <div class="grid grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Transaction Date *</label>
                    <input type="date" name="transaction_date" value="{{ old('transaction_date', date('Y-m-d')) }}" required max="{{ date('Y-m-d') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Destination *</label>
                    <input type="text" name="destination" value="{{ old('destination') }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="e.g., Production Dept, Customer XYZ">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Product *</label>
                <select name="product_id" id="product_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option value="">Select Product</option>
                    @foreach($productsWithStock as $product)
                        <option value="{{ $product->id }}" data-stock="{{ $product->available_stock }}" data-unit="{{ $product->unit_of_measure }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                            {{ $product->name }} - Available: {{ $product->available_stock }} {{ $product->unit_of_measure }}
                        </option>
                    @endforeach
                </select>
                <p id="stock-info" class="mt-2 text-sm text-gray-600"></p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Quantity *</label>
                <input type="number" name="quantity" id="quantity" value="{{ old('quantity') }}" required min="1" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                <p id="quantity-warning" class="mt-1 text-sm text-red-600 hidden">Quantity exceeds available stock!</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Notes</label>
                <textarea name="notes" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">{{ old('notes') }}</textarea>
            </div>

            <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-200">
                <a href="{{ route('transactions.outbound.index') }}" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-medium">Cancel</a>
                <button type="submit" id="submit-btn" class="px-6 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg font-medium">Create Outbound Transaction</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    const productSelect = document.getElementById('product_id');
    const quantityInput = document.getElementById('quantity');
    const stockInfo = document.getElementById('stock-info');
    const quantityWarning = document.getElementById('quantity-warning');
    const submitBtn = document.getElementById('submit-btn');

    function updateStockInfo() {
        const selectedOption = productSelect.options[productSelect.selectedIndex];
        if (selectedOption.value) {
            const stock = selectedOption.dataset.stock;
            const unit = selectedOption.dataset.unit;
            stockInfo.textContent = `Available stock: ${stock} ${unit}`;
            stockInfo.classList.remove('hidden');
        } else {
            stockInfo.classList.add('hidden');
        }
        checkQuantity();
    }

    function checkQuantity() {
        const selectedOption = productSelect.options[productSelect.selectedIndex];
        if (selectedOption.value && quantityInput.value) {
            const stock = parseInt(selectedOption.dataset.stock);
            const quantity = parseInt(quantityInput.value);
            
            if (quantity > stock) {
                quantityWarning.classList.remove('hidden');
                submitBtn.disabled = true;
                submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
            } else {
                quantityWarning.classList.add('hidden');
                submitBtn.disabled = false;
                submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
            }
        }
    }

    productSelect.addEventListener('change', updateStockInfo);
    quantityInput.addEventListener('input', checkQuantity);
</script>
@endpush
@endsection
