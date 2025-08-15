@extends('layout.main')

@section('content')
<div id="inventory-page" class="page">
    @if(session('success'))
        <script>
            alert("{{ session('success') }}");
        </script>
    @endif
    <div class="page-header">
        <h1 class="page-title"><i>{{$detail->name}}</i> Composition Lists</h1>
    </div>
    <form action="{{ url('/products/compositions/'.$detail->id.'/edit') }}" method="POST" onsubmit="console.log('Form submitted');">
        @csrf

        <table class="table" id="composition-table">
            <thead>
                <tr>
                    <th>Material</th>
                    <th>Quantity</th>
                    <th>Unit</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($detail->materials as $index => $material)
                <tr>
                    <td>
                        <input type="hidden" name="compositions[{{ $index }}][id]" value="{{ $material->pivot->id }}">
                        <select name="compositions[{{ $index }}][material_id]" class="form-control form-input w-1/4 material-select">
                            @foreach($materials as $m)
                                <option value="{{ $m->id }}" {{ $m->id == $material->id ? 'selected' : '' }}>
                                    {{ $m->name }}
                                </option>
                            @endforeach
                        </select>
                    </td>
                    <td>
                        <input type="number" class="form-input w-1/4" name="compositions[{{ $index }}][quantity]" class="form-control" value="{{ $material->pivot->quantity }}">
                    </td>
                    <td>
                        <input type="text" name="compositions[{{ $index }}][unit]" class="form-control unit-field" value="{{ $material->pivot->unit }}">
                    </td>
                    <td>
                        <button type="button" class="btn btn-danger btn-sm delete-row" data-id="{{ $material->pivot->id }}">Delete</button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <button type="button" id="add-row" class="btn btn-secondary">Tambah Material</button>
        <button type="submit" class="btn btn-primary">Save All</button>
    </form>
</div>

<script>
let materialsData = @json($materials->mapWithKeys(function($item) {
    return [$item->id => ['unit' => $item->unit]];
}));

// Tambah baris baru
document.getElementById('add-row').addEventListener('click', function() {
    let table = document.querySelector('#composition-table tbody');
    let index = table.querySelectorAll('tr').length;

    let newRow = document.createElement('tr');
    newRow.innerHTML = `
        <td>
            <input type="hidden" name="compositions[${index}][id]" value="new">
            <select name="compositions[${index}][material_id]" class="form-control form-input w-1/4 material-select">
                <option value="" disabled selected>-- Choose Material --</option>
                @foreach($materials as $m)
                    <option value="{{ $m->id }}">{{ $m->name }}</option>
                @endforeach
            </select>
        </td>
        <td>
            <input type="number" class="form-input w-1/4" name="compositions[${index}][quantity]">
        </td>
        <td>
            <input type="text" name="compositions[${index}][unit]" class="form-control unit-field">
        </td>
        <td>
            <button type="button" class="btn btn-danger btn-sm delete-row" data-id="">Delete</button>
        </td>
    `;
    table.appendChild(newRow);
});

// Listener global untuk update unit otomatis
document.querySelector('#composition-table').addEventListener('change', function (e) {
    if (e.target.classList.contains('material-select')) {
        const materialId = e.target.value;
        const unitInput = e.target.closest('tr').querySelector('.unit-field');

        if (materialId && materialsData[materialId]) {
            unitInput.value = materialsData[materialId].unit;
        } else {
            unitInput.value = '';
        }
    }
});

// Hapus baris
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('delete-row')) {
        let id = e.target.dataset.id;
        if (confirm("Yakin ingin menghapus komposisi ini?")) {
            if (id) {
                fetch(`/products/compositions/${id}/del`, {
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
                }).then(res => res.json()).then(data => {
                    if (data.success) {
                        e.target.closest('tr').remove();
                    } else { 
                        alert("Gagal menghapus"); 
                    }
                });
            } else {
                e.target.closest('tr').remove();
            }
        }
    }
});

</script>
@endsection
