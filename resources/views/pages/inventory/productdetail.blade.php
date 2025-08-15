@extends('layout.main')

@section('content')
    <div id="inventory-page" class="page">
        <div class="page-header">
            <h1 class="page-title">Item Details for <i>{{$detail->name}}</i></h1>
        </div>

        <form action="/products/detail/{{ $detail->id }}/update" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label for="name" class="block font-semibold">Item Name</label>
                <input type="text" name="name" id="name" class="form-input w-full" value="{{ old('name', $detail->name) }}" required>
            </div>
            <div>
                <label for="type" class="block font-semibold">Type</label>
                <input type="text" name="type" id="type" class="form-input w-full" value="{{ old('type', $detail->type) }}" readonly disabled>
            </div>
            <div>
                <label for="sku" class="block font-semibold">SKU</label>
                <input type="text" name="sku" id="sku" class="form-input w-full" value="{{ old('sku', $detail->sku) }}" required>
            </div>
            <div>
                <label for="unit" class="block font-semibold">Unit(s)</label>
                <input type="text" name="unit" id="unit" class="form-input w-full" value="{{ old('unit', $detail->unit) }}" required>
            </div>
            <div>
                <label for="minimal" class="block font-semibold">Min. Stock</label>
                <input type="number" name="minimal" id="minimal" class="form-input w-full" min="0" value="{{ old('minimal', $detail->minimal) }}" required>
            </div>
            <div>
                <label for="current" class="block font-semibold">Current Stock</label>
                <input type="number" name="current" id="current" class="form-input w-full" min="0" value="{{ old('current', $detail->current) }}" required>
            </div>
            <div>
                <label for="price" class="block font-semibold">Price</label>
                <input type="number" name="price" id="price" class="form-input w-full" min="0" value="{{ old('price', $detail->price) }}" required>
            </div>
            <div class="pt-4">
                <button type="submit" id="saveButton" class="btn btn-primary hidden mb-6" onclick="return confirmsubmit()">Simpan Perubahan</button>
            </div>
        </form>


        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Item Name</th>
                        <th>Quantity</th>
                        <th>Unit(s)</th>
                    </tr>
                </thead>
                <tbody id="inventory-table-body">
                    @forelse ($composition as $material)
                        <tr>
                            <td>{{ $material->name }}</td>
                            <td>{{ $material->pivot->quantity }}</td>
                            <td>{{ $material->pivot->unit }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3">
                                No ingredients has been added.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <a href="/products/compositions/{{ $detail->id }}" class="btn btn-primary mt-4">Edit Compositions</a>


    </div>
@endsection