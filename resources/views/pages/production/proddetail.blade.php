@extends('layout.main')

@section('content')
<div class="page">
    <div class="page-header mb-4">
        <h1 class="page-title">Production Detail</h1>
    </div>

    <div class="grid grid-cols-1 gap-6 mb-8">
        <div>
            <label class="block font-semibold">Batch Number</label>
            <input type="text" class="form-input w-full" value="{{ $production->batch_number }}" readonly disabled>
        </div>
        <div>
            <label class="block font-semibold">Responsible</label>
            <input type="text" class="form-input w-full" value="{{ $production->responsible }}" readonly disabled>
        </div>
        <div>
            <label class="block font-semibold">Machine ID</label>
            <input type="text" class="form-input w-full" value="{{ $production->machine_id }}" readonly disabled>
        </div>
        <div>
            <label class="block font-semibold">Product</label>
            <input type="text" class="form-input w-full" value="{{ $production->product->name }}" readonly disabled>
        </div>
        <div>
            <label class="block font-semibold">Total Product in {{$production->product->unit}}</label>
            <input type="text" class="form-input w-full" value="{{ $production->total_product }}" readonly disabled>
        </div>
        <div>
            <label class="block font-semibold">Total Cost</label>
            <input type="text" class="form-input w-full" value="{{ $production->total_cost }}" readonly disabled>
        </div>
        <div>
            <label class="block font-semibold">Date</label>
            <input type="text" class="form-input w-full" value="{{ $production->date }}" readonly disabled>
        </div>
    </div>

    <h2 class="text-lg font-bold mb-2">Materials Used</h2>
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Material Name</th>
                    <th>Quantity</th>
                    <th>Unit</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($production->items as $material)
                    <tr>
                        <td>{{ $material->name }}</td>
                        <td>{{ $material->pivot->qty }}</td>
                        <td>{{ $material->pivot->unit }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center">No materials used for this production.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
