@extends('layout.main')

@section('content')
            <div id="inventory-page" class="page">
                <div class="page-header">
                    <h1 class="page-title">Stock View</h1>
                </div>

                <div class="search-filters">
                    <input type="text" class="form-input search-input" placeholder="Search items..." id="inventory-search" style="min-width: 70%">
                </div>

                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Item Name</th>
                                <th>SKU</th>
                                <th>Start Quantity</th>
                                <th>Current Quantity</th>
                                <th>Min Stock</th>
                                <th>Price</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="inventory-table-body">
                            @foreach ($stock as $item)
                            <tr class="inventory-row">
                                    <td>
                                    <div style="display: flex; align-items: center; gap: 0.5rem;">
                                        @if ($item->current <= $item->minimal)
                                            <svg class="icon text-red" viewBox="0 0 24 24">
                                                <path d="M1 21h22L12 2 1 21zm12-3h-2v-2h2v2zm0-4h-2v-4h2v4z"/>
                                            </svg>
                                        @endif
                                        <span class="font-medium">{{ $item->name}}</span>
                                    </div>
                                </td>
                                <td>{{ $item->sku}}</td>
                                <td>{{ $item->start}} {{$item->unit}}</td>
                                <td>{{ $item->current}} {{$item->unit}}</td>
                                <td>{{ $item->minimal}} {{$item->unit}}</td>
                                <td>{{ $item->price}} per {{$item->unit}}</td>
                                <td>
                                    <a class="btn btn-secondary" style="padding: 0.25rem 0.5rem;" href="/products/detail/{{ $item->id }}">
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