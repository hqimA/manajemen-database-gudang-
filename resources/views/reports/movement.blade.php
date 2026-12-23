@extends('layouts.app')

@section('title', 'Stock Movement Report')
@section('page-title', 'Stock Movement Report')
@section('page-description', 'Stock flow analysis')

@section('content')
<div class="space-y-6">
    <!-- Date Range Filter -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <form action="{{ route('reports.movement') }}" method="GET" class="flex gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Start Date</label>
                <input type="date" name="start_date" value="{{ $startDate }}" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">End Date</label>
                <input type="date" name="end_date" value="{{ $endDate }}" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="flex items-end">
                <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium">Generate Report</button>
            </div>
        </form>
    </div>

    <!-- Report Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
            <h3 class="text-lg font-semibold text-gray-900">Movement Report: {{ date('d M Y', strtotime($startDate)) }} - {{ date('d M Y', strtotime($endDate)) }}</h3>
            <div class="space-x-2">
                <a href="{{ route('reports.export.excel', 'movement') }}?start_date={{ $startDate }}&end_date={{ $endDate }}" class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg text-sm font-medium">Export Excel</a>
                <a href="{{ route('reports.export.pdf', 'movement') }}?start_date={{ $startDate }}&end_date={{ $endDate }}" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg text-sm font-medium">Export PDF</a>
            </div>
        </div>
        
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Product</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Stok Awal</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase text-green-600">Pemasukan</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase text-red-600">Pengeluaran</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase text-blue-600">Penyesuaian</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Stok Akhir</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($reportData as $item)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="text-sm font-medium text-gray-900">{{ $item['product']->name }}</div>
                            <div class="text-xs text-gray-500">{{ $item['product']->category }}</div>
                        </td>
                        <td class="px-6 py-4 text-sm text-right text-gray-900">{{ $item['stock_awal'] }}</td>
                        <td class="px-6 py-4 text-sm font-semibold text-right text-green-600">+{{ $item['pemasukan'] }}</td>
                        <td class="px-6 py-4 text-sm font-semibold text-right text-red-600">-{{ $item['pengeluaran'] }}</td>
                        <td class="px-6 py-4 text-sm font-semibold text-right text-blue-600">{{ $item['penyesuaian'] >= 0 ? '+' : '' }}{{ $item['penyesuaian'] }}</td>
                        <td class="px-6 py-4 text-sm font-bold text-right text-gray-900">{{ $item['stock_akhir'] }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Formula Explanation -->
    <div class="bg-blue-50 border border-blue-200 rounded-xl p-6">
        <h4 class="text-sm font-semibold text-blue-900 mb-2">Formula:</h4>
        <p class="text-sm text-blue-800">Stok Akhir = Stok Awal + Pemasukan - Pengeluaran + Penyesuaian</p>
    </div>
</div>
@endsection
