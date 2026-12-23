@extends('layouts.app')

@section('title', 'Stock Valuation Report')
@section('page-title', 'Stock Valuation Report')
@section('page-description', 'Total inventory value')

@section('content')
<div class="space-y-6">
    <!-- Total Value Card -->
    <div class="bg-gradient-to-r from-blue-600 to-blue-800 rounded-xl shadow-lg p-8 text-white">
        <p class="text-blue-100 text-sm font-medium mb-2">Total Stock Value</p>
        <p class="text-5xl font-bold">Rp {{ number_format($totalStockValue, 0, ',', '.') }}</p>
    </div>

    <!-- Report Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
            <h3 class="text-lg font-semibold text-gray-900">Valuation by Product</h3>
            <div class="space-x-2">
                <a href="{{ route('reports.export.excel', 'valuation') }}" class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg text-sm font-medium">Export Excel</a>
                <a href="{{ route('reports.export.pdf', 'valuation') }}" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg text-sm font-medium">Export PDF</a>
            </div>
        </div>
        
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Product Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Category</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Stock Qty</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Unit Price</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Total Value</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($products as $item)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $item['product']->name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $item['product']->category }}</td>
                        <td class="px-6 py-4 text-sm text-right text-gray-900">{{ $item['current_stock'] }} {{ $item['product']->unit_of_measure }}</td>
                        <td class="px-6 py-4 text-sm text-right text-gray-900">Rp {{ number_format($item['unit_price'], 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-sm font-semibold text-right text-blue-600">Rp {{ number_format($item['total_value'], 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-gray-50 border-t-2 border-gray-300">
                    <tr>
                        <td colspan="4" class="px-6 py-4 text-sm font-bold text-gray-900 text-right">Grand Total:</td>
                        <td class="px-6 py-4 text-sm font-bold text-right text-blue-600">Rp {{ number_format($totalStockValue, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection
