@extends('layout.main')

@section('content')
<div id="partner-page" class="page">
    <div class="page-header">
        <h1 class="page-title">Partner View</h1>
    </div>

    <div class="search-filters">
        <input type="text" class="form-input search-input" placeholder="Search partners..." id="partner-search" style="min-width: 70%">
    </div>

    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Address</th>
                    <th>Email</th>
                    <th>Contact</th>
                    <th>Debt</th>
                    <th>Credit</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="partner-table-body">
                @foreach ($partners as $partner)
                <tr class="partner-row">
                    <td>{{ $partner->name }}</td>
                    <td>{{ $partner->address }}</td>
                    <td>{{ $partner->email ?? '-' }}</td>
                    <td>{{ $partner->contact }}</td>
                    <td class="text-red-500">{{ number_format($partner->total_debt ?? 0, 2) }}</td>
                    <td class="text-green-500">{{ number_format($partner->total_credit ?? 0, 2) }}</td>
                    <td>
                        <a class="btn btn-secondary" style="padding: 0.25rem 0.5rem;" href="/partner/detail/{{ $partner->id }}">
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
