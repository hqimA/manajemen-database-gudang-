@extends('layouts.app')

@section('title', 'Stock Report')
@section('page-title', 'Stock Report')
@section('page-description', 'Current stock levels')

@section('content')
<div class="space-y-6">
    <!-- Filters -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <form action="{{ route('reports.stock') }}" method="GET" class="flex gap-4">
            <select name="category" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                @endforeach
            </select>
            
            <label class="flex items-center px-4 py-2 border border-gray-300 rounded-lg bg-white cursor-pointer hover:bg-gray-50">
                <input type="checkbox" name="low_stock_only" value="1" {{ request('low_stock_only') ? 'checked' : '' }} class="mr-2">
                <span class="text-sm">Low Stock Only</span>
            </label>

            <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium">Filter</button>
            
            @if(request()->hasAny(['category', 'low_stock_only']))
                <a href="{{ route('reports.stock') }}" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg font-medium">Clear</a>
            @endif
        </form>
    </div>

    <!-- Report Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
            <h3 class="text-lg font-semibold text-gray-900">Stock Report</h3>
            <div class="space-x-2">
                <a href="{{ route('reports.export.excel', 'stock') }}?{{ http_build_query(request()->all()) }}" class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg text-sm font-medium">Export Excel</a>
                <a href="{{ route('reports.export.pdf', 'stock') }}?{{ http_build_query(request()->all()) }}" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg text-sm font-medium">Export PDF</a>
            </div>
        </div>
        
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Product Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Category</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Unit</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Current Stock</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Available Stock</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Min Stock</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($products as $item)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $item['product']->name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $item['product']->category }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $item['product']->unit_of_measure }}</td>
                        <td class="px-6 py-4 text-sm font-semibold text-right {{ $item['is_low_stock'] ? 'text-red-600' : 'text-gray-900' }}">{{ $item['current_stock'] }}</td>
                        <td class="px-6 py-4 text-sm text-right text-gray-900">{{ $item['available_stock'] }}</td>
                        <td class="px-6 py-4 text-sm text-right text-gray-600">{{ $item['product']->min_stock }}</td>
                        <td class="px-6 py-4 text-center">
                            @if($item['is_low_stock'])
                                <span class="px-2 py-1 text-xs font-medium bg-red-100 text-red-800 rounded-full">Low Stock</span>
                            @else
                                <span class="px-2 py-1 text-xs font-medium bg-green-100 text-green-800 rounded-full">Good</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
