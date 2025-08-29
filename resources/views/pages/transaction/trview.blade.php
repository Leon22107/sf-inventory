@extends('layout.main')

@section('content')
<div class="page">
    <div class="page-header">
        <h1 class="page-title">Transaction Lists</h1>
    </div>

    <!-- Table -->
    <a href="/transactions/new" class="btn btn-primary">Add Transaction</a>
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Partner</th>
                    <th>Type</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Unpaid</th>
                    <th>Date</th>
                    <th>Detail</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($transactions as $trc)
                    <tr class="inventory-row">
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
                        <td>
                            <a class="btn btn-secondary" style="padding: 0.25rem 0.5rem;" href="/transactions/detail/{{ $trc->id }}">
                                <svg class="icon" viewBox="0 0 24 24">
                                    <path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/>
                                </svg>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">No transactions found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    

    <!-- Pagination -->
    <div class="mt-3">
        {{ $transactions->links() }}
    </div>
</div>
@endsection
