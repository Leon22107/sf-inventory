@extends('layout.main');

@section('content')
    <div id="inventory-page" class="page">
        <div class="page-header">
            <h1 class="page-title">Add Compositions for <i>{{$detail->name}}</i></h1>
        </div>
        <form action="/products/compositions/{{ $detail->id }}/add" method="POST" class="mt-8">
            @method('POST')
            @csrf
            <div>
                <table class="table" id="composition-rows">
                    <thead>
                        <tr>
                            <th>Item Name</th>
                            <th>Quantity</th>
                            <th>Unit(s)</th>
                            <th>Delete</th>
                        </tr>
                    </thead>
                    <tbody id="inventory-table-body">
                        @foreach($composition as $comp)
                        <tr class="composition-row">
                            <td>
                                <select id="material_select" name="material_id[]" class="form-input w-1/3" required>
                                    <option value="">-- Pilih Material --</option>
                                    @foreach($materials as $material)
                                        <option data-unit="{{ $material->unit }}" value="{{ $material->id }}" {{ $material->id == $comp->pivot->material_id ? 'selected' : '' }}>
                                            {{ $material->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <input type="number" name="quantity[]" class="form-input w-1/4" placeholder="Qty" required step="0.01" min="0.01" value="{{ $comp->pivot->quantity }}">
                            </td>
                            <td>
                                <input id="material_unit" type="text" name="unit[]" class="form-input w-1/4" placeholder="Unit" required value="{{ $comp->pivot->unit }}">
                            </td>
                            <td>
                                <button type="button" onclick="removeRow(this)" class="bg-red-500 text-white px-2 rounded">✕</button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <br>
            <button type="submit" class="btn btn-primary">Simpan Komposisi</button>
        </form>

        <script>
            function updateUnit(selectElement) {
                const selectedOption = selectElement.options[selectElement.selectedIndex];
                const unit = selectedOption.getAttribute('data-unit');

                const row = selectElement.closest('.composition-row');
                const unitInput = row.querySelector('input[name="unit[]"]');

                console.log('Selected unit:', unit);

                if (unit && unitInput) {
                    unitInput.value = unit;
                }
            }

            document.addEventListener('DOMContentLoaded', function () {
                const selects = document.querySelectorAll('select[name="material_id[]"]');
                selects.forEach(select => {
                    select.addEventListener('change', function () {
                        updateUnit(this);
                    });

                        // Auto-set unit untuk yang sudah terpilih saat load
                    if (select.value) {
                        updateUnit(select);
                    }
                });
            });
        </script>
    </div>
@endsection