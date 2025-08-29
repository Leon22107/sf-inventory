@extends('layout.main')

@section('content')
<div id="inventory-page" class="page">
    @if(session('success'))
        <script>alert("{{ session('success') }}");</script>
    @endif

    <div class="page-header">
        <h1 class="page-title">Add Composition for <i>{{ $detail->name }}</i></h1>
    </div>

    {{-- Tabel daftar komposisi saat ini --}}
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

    {{-- Form tambah komposisi 1 per 1 --}}
    <form action="/products/compositions/{{ $detail->id }}/store" method="POST" class="space-y-4">
        @csrf
        @method('POST');
        <div>
            <label class="block font-semibold">Material</label>
            <select name="material_id" class="form-input w-full" required id="material-select">
                <option value="">-- Choose Material --</option>
                @foreach($materials as $m)
                    <option value="{{ $m->id }}" data-unit="{{ $m->unit }}">{{ $m->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block font-semibold">Quantity</label>
            <input type="number" name="quantity" class="form-input w-full" min="0.01" step="0.01" required>
        </div>

        <div>
            <label class="block font-semibold">Unit</label>
            <input type="text" name="unit" class="form-input w-full" id="unit-field" readonly required>
        </div>

        <div>
            <button type="submit" class="btn btn-primary">Add Composition</button>
        </div>
    </form>
</div>

<script>
    document.getElementById('material-select').addEventListener('change', function () {
        const selectedOption = this.options[this.selectedIndex];
        const unit = selectedOption.getAttribute('data-unit');
        document.getElementById('unit-field').value = unit || '';
    });
</script>
@endsection
