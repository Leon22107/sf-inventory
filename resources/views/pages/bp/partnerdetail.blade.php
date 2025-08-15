@extends('layout.main')

@section('content')
    <div id="inventory-page" class="page">
        <div class="page-header">
            <h1 class="page-title">Partner Details <i>{{$detail->name}}</i></h1>
        </div>

        <form action="/partner/detail/{{ $detail->id }}/update" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label for="name" class="block font-semibold">Name</label>
                <input type="text" name="name" id="name" class="form-input w-full" value="{{ old('name', $detail->name) }}" required>
            </div>
            <div>
                <label for="contact" class="block font-semibold">Contact</label>
                <input type="text" name="contact" id="contact" class="form-input w-full" value="{{ old('contact', $detail->contact) }}" required>
            </div>
            <div>
                <label for="email" class="block font-semibold">Email</label>
                <input type="email" name="email" id="email" class="form-input w-full" value="{{ old('email', $detail->email) }}" required>
            </div>
            <div>
                <label for="address" class="block font-semibold">Address</label>
                <input type="text" name="address" id="address" class="form-input w-full" min="0" value="{{ old('address', $detail->address) }}" required>
            </div>
            <div class="pt-4">
                <button type="submit" id="saveButton" class="btn btn-primary hidden mb-6" onclick="return confirmsubmit()">Simpan Perubahan</button>
            </div>
        </form>

        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Transaction ID</th>
                        <th>Type</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Unpaid</th>
                    </tr>
                </thead>
                <tbody id="inventory-table-body">
                    @forelse ($transactions as $trc)
                        <tr>
                            <td>{{ $trc->id }}</td>
                            <td>{{ $trc->type }}</td>
                            @if($trc->type === 'sale')
                            <td class="text-green-500">
                                {{ number_format($trc->credit ?? 0, 2) }}
                            </td>
                            @else
                            <td class="text-red-500">
                                {{ number_format($trc->debt ?? 0, 2) }}
                            </td>
                            @endif
                            <td>{{ $trc->status }}</td>
                            <td>
                                @if($trc->type === 'purchase')
                                    {{ number_format(max(0, $trc->debt - $trc->credit), 2) }}
                                @else
                                    {{ number_format(max(0, $trc->credit - $trc->debt), 2) }}
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3">
                                No transactions has been occured with this partner.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
@endsection