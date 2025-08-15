@extends('layout.main')

@section('content')
<div id="inventory-page" class="page">
    <div class="page-header">
        <h1 class="page-title">New Stock</h1>
    </div>

    <form action="/addnewitem" method="POST" class="space-y-4">
    @csrf
    <div>
        <label for="type" class="block font-semibold">Item Type</label>
        <select name="type" id="type" class="form-select w-full" required>
            <option value="" disabled>Choose</option>
            <option value="material">Material</option>
            <option value="product">Product</option>
        </select>
    </div>

    <div>
        <label for="name" class="block font-semibold">Item Name</label>
        <input type="text" name="name" id="name" class="form-input w-full" required>
    </div>

    <div>
        <label for="sku" class="block font-semibold">SKU</label>
        <input type="text" name="sku" id="sku" class="form-input w-full" required>
    </div>

    {{-- Satuan --}}
    <div>
        <label for="unit" class="block font-semibold">Unit(s)</label>
        <input type="text" name="unit" id="unit" class="form-input w-full" required>
    </div>

    {{-- Stock Minimal --}}
    <div>
        <label for="minimal" class="block font-semibold">Min. Stock</label>
        <input type="number" name="minimal" id="minimal" class="form-input w-full" min="0" required>
    </div>

    {{-- Harga --}}
    <div>
        <label for="price" class="block font-semibold">Price</label>
        <input type="number" name="price" id="price" class="form-input w-full" min="0" required>
    </div>

    {{-- Tombol Submit --}}
    <div>
        <button type="submit" class="btn btn-primary">Add</button>
    </div>
</form>

</div>
                {{-- <button class="btn btn-primary" onclick="openModal('add-item-modal')">
                    <svg class="icon" viewBox="0 0 24 24">
                        <path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/>
                    </svg>
                    Add Item
                </button> --}}

@endsection
