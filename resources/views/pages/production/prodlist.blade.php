@extends('layout.main')

@section('content')
<div id="inventory-page" class="page">
    <div class="page-header">
        <h1 class="page-title">Production List</h1>
    </div>

    <div class="search-filters">
        <input type="text" class="form-input search-input" placeholder="Search production..." id="production-search" style="min-width: 70%">
    </div>

    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Batch Number</th>
                    <th>Product</th>
                    <th>Total Product</th>
                    <th>Responsible</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="production-table-body">
                @foreach ($productions as $production)
                <tr>
                    <td>{{ $production->batch_number }}</td>
                    <td>{{ $production->product->name ?? '-' }}</td>
                    <td>{{ $production->total_product }}</td>
                    <td>{{ $production->responsible }}</td>
                    <td>{{ $production->date }}</td>
                    <td>
                        <a class="btn btn-secondary" href="/production/detail/{{ $production->id }}">
                            <svg class="icon" viewBox="0 0 24 24">
                                <path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/>
                            </svg>
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
