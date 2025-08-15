@extends('layout.main')

@section('content')
<div class="container">
    <h2 class="mb-4">Transactions List</h2>

    <!-- Filter -->
    <form method="GET" action="{{ url('/transactions') }}" class="mb-3">
        <div class="row g-2">
            <div class="col-md-3">
                <select name="type" class="form-select">
                    <option value="">-- All Types --</option>
                    <option value="sale" {{ request('type') == 'sale' ? 'selected' : '' }}>Sale</option>
                    <option value="purchase" {{ request('type') == 'purchase' ? 'selected' : '' }}>Purchase</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="partner_id" class="form-select">
                    <option value="">-- All Partners --</option>
                    @foreach ($partners as $partner)
                        <option value="{{ $partner->id }}" {{ request('partner_id') == $partner->id ? 'selected' : '' }}>
                            {{ $partner->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Filter</button>
            </div>
            <div class="col-md-2">
                <a href="/transactions" class="btn btn-secondary w-100">Reset</a>
            </div>
        </div>
    </form>

    <!-- Table -->
    <table class="table table-bordered table-hover">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Partner</th>
                <th>Type</th>
                <th>Total</th>
                <th>Status</th>
                <th>Unpaid</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transactions as $trc)
                <tr>
                    <td>{{ $trc->id }}</td>
                    <td>{{ $trc->partner->name ?? '-' }}</td>
                    <td>{{ ucfirst($trc->type) }}</td>
                    <td>{{ number_format($trc->credit, 2) }}</td>
                    <td>
                        @if ($trc->status == 'paid')
                            <span class="badge bg-success">Paid</span>
                        @elseif ($trc->status == 'partial')
                            <span class="badge bg-warning">Partial</span>
                        @else
                            <span class="badge bg-danger">Unpaid</span>
                        @endif
                    </td>
                    <td>{{ number_format($trc->debt, 2) }}</td>
                    <td>{{ $trc->date }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center text-muted">No transactions found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Pagination -->
    <div class="mt-3">
        {{ $transactions->links() }}
    </div>
</div>
@endsection
