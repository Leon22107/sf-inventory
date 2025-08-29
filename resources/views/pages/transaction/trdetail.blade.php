@extends('layout.main')

@section('content')
    <div id="transaction-detail-page" class="page">
        <div class="page-header">
            <h1 class="page-title">Transaction Detail for <i>{{ $transaction->id }}</i></h1>
        </div>

        <!-- Informasi Transaksi -->
        <form action="/transactions/{{ $transaction->id }}/update" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block font-semibold">Transaction ID</label>
                <input type="text" class="form-input w-full" value="{{ $transaction->id }}" readonly disabled>
            </div>

            <div>
                <label class="block font-semibold">Partner</label>
                <input type="text" class="form-input w-full" value="{{ $transaction->partner->name ?? '-' }}" readonly disabled>
            </div>

            <div>
                <label class="block font-semibold">Type</label>
                <input type="text" class="form-input w-full" value="{{ ucfirst($transaction->type) }}" readonly disabled>
            </div>

            <div>
                <label class="block font-semibold">Status</label>
                <input type="text" class="form-input w-full" value="{{ ucfirst($transaction->status) }}" readonly disabled>
            </div>

            <div>
                <label class="block font-semibold">Total</label>
                <input type="text" class="form-input w-full" 
                    value="{{ number_format($transaction->type === 'sale' ? $transaction->credit : $transaction->debt, 2) }}" readonly disabled>
            </div>

            <div>
                <label class="block font-semibold">Paid</label>
                <input type="text" class="form-input w-full" 
                    value="{{ number_format($transaction->type === 'sale' ? $transaction->debt : $transaction->credit, 2) }}" readonly disabled>
            </div>

            <div>
                <label class="block font-semibold">Date</label>
                <input type="text" class="form-input w-full" value="{{ $transaction->date }}" readonly disabled>
            </div>
        </form>

        <div class="table-container mt-6">
            <table class="table">
                <thead>
                    <tr>
                        <th>Item Name</th>
                        <th>Quantity</th>
                        <th>Unit Price</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @php $grandTotal = 0; @endphp
                    @forelse ($transaction->items as $item)
                        @php
                            $subtotal = $item->pivot->qty * $item->pivot->price;
                            $grandTotal += $subtotal;
                        @endphp
                        <tr>
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->pivot->qty }}</td>
                            <td>{{ number_format($item->pivot->price, 2) }}</td>
                            <td>{{ number_format($subtotal, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-muted text-center">No item in this transaction.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
