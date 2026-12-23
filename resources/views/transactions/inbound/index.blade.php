@extends('layouts.app')

@section('title', 'Inbound Transactions')
@section('page-title', 'Inbound Transactions')
@section('page-description', 'Stock incoming records')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <div></div>
        @if(auth()->user()->hasPermission('create_inbound_transaction'))
        <a href="{{ route('transactions.inbound.create') }}" class="px-6 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg font-medium flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            New Inbound
        </a>
        @endif
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Product</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Supplier</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Quantity</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Unit Price</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Created By</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($transactions as $transaction)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $transaction->transaction_date->format('d M Y') }}</td>
                        <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $transaction->product->name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $transaction->supplier->name ?? '-' }}</td>
                        <td class="px-6 py-4 text-sm font-semibold text-green-600">+{{ $transaction->quantity }} {{ $transaction->product->unit_of_measure }}</td>
                        <td class="px-6 py-4 text-sm text-gray-900">Rp {{ number_format($transaction->unit_price, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-sm font-medium text-gray-900">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $transaction->creator->name }}</td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('transactions.inbound.show', $transaction) }}" class="text-blue-600 hover:text-blue-900">View</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-6 py-12 text-center text-gray-500">No inbound transactions found</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($transactions->hasPages())
        <div class="px-6 py-4 border-t">{{ $transactions->links() }}</div>
        @endif
    </div>
</div>
@endsection
