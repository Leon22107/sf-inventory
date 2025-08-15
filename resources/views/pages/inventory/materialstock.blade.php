@extends('layout.main')

@section('content')
            <div id="inventory-page" class="page">
                <div class="page-header">
                    <h1 class="page-title">Stock View</h1>
                </div>

                {{-- <button class="btn btn-primary" onclick="openModal('add-item-modal')">
                    <svg class="icon" viewBox="0 0 24 24">
                        <path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/>
                    </svg>
                    Add Item
                </button> --}}

                <div class="search-filters">
                    <input type="text" class="form-input search-input" placeholder="Search items..." id="inventory-search" style="min-width: 70%">
                    {{-- <select class="form-select" id="inventory-filter" onchange="showTab(this.value)" >
                        <option value="All">All Categories</option>
                        <option value="Material">Materials</option>
                        <option value="Product">Products</option>
                    </select> --}}
                </div>

                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Item Name</th>
                                <th>SKU</th>
                                {{-- <th>Category</th> --}}
                                <th>Start Quantity</th>
                                <th>Current Quantity</th>
                                <th>Min Stock</th>
                                <th>Price</th>
                            </tr>
                        </thead>
                        <tbody id="inventory-table-body">
                            <!-- Inventory items will be populated here -->
                            @foreach ($stock as $item)
                            {{-- material only --}}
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
                            </tr>

                            {{-- Mixed can be sorted --}}
                            {{-- @if ($item->category == 'material')
                                <tr class="inventory-row Material">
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
                                    <td>{{ $item->category}}</td>
                                    <td>{{ $item->start}} {{$item->unit}}</td>
                                    <td>{{ $item->current}} {{$item->unit}}</td>
                                    <td>{{ $item->minimal}} {{$item->unit}}</td>
                                    <td>{{ $item->price}} per {{$item->unit}}</td>
                                </tr>
                            @endif
                            @if ($item->category == 'product')
                                <tr class="inventory-row Product">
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
                                    <td>{{ $item->category}}</td>
                                    <td>{{ $item->start}} {{$item->unit}}</td>
                                    <td>{{ $item->current}} {{$item->unit}}</td>
                                    <td>{{ $item->minimal}} {{$item->unit}}</td>
                                    <td>{{ $item->price}} per {{$item->unit}}</td>
                                </tr>
                            @endif --}}
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
@endsection