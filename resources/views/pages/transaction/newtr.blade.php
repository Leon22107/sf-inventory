@extends('layout.main')

@section('content')
<div class="page">
    <div class="page-header">
        <h1 class="page-title">New Transaction</h1>
    </div>

    <form action="/transactions/add" method="POST">
        @csrf

        <div class="mb-4">
            <label class="block font-semibold">Partner</label>
            <select name="partner_id" class="form-input w-full" required>
                <option value="">-- Select Partner --</option>
                @foreach($partners as $partner)
                    <option value="{{ $partner->id }}">{{ $partner->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block font-semibold">Transaction Type</label>
            <select name="type" id="transactionType" class="form-input w-full" required onchange="filterItems()">
                <option value="">-- Select Type --</option>
                <option value="purchase">Purchase</option>
                <option value="sale">Sale</option>
            </select>
        </div>

        <div class="mb-4">
            <label class="block font-semibold">Transaction Date</label>
            <input type="date" name="date" id="transactionDate" class="form-input w-full" required>
        </div>

        <div id="items-container">
            <label class="block font-semibold">Item List</label>
            @for ($i = 0; $i < 5; $i++)
                <div class="grid grid-cols-3 gap-4 mb-2">
                    <select name="items[{{ $i }}][item_id]" class="form-input item-select">
                        <option value="">-- Select Item --</option>
                        @foreach ($items as $item)
                            <option value="{{ $item->id }}" data-type="{{ $item->type }}">{{ $item->name }}</option>
                        @endforeach
                    </select>

                    <input type="number" name="items[{{ $i }}][qty]" class="form-input" placeholder="Qty" min="1">
                    <input type="number" name="items[{{ $i }}][price]" class="form-input" placeholder="Price" min="1">
                </div>
            @endfor
        </div>

        <button type="submit" class="btn btn-primary mt-4">Save Transaction</button>
    </form>
</div>

<script>
    function filterItems() {
        const type = document.getElementById('transactionType').value;
        document.querySelectorAll('.item-select').forEach(select => {
            select.querySelectorAll('option').forEach(option => {
                if (!option.value) return;
                option.hidden = option.dataset.type !== (type === 'sale' ? 'product' : 'material');
            });
        });
    }

    document.addEventListener('DOMContentLoaded', filterItems);
</script>
@endsection