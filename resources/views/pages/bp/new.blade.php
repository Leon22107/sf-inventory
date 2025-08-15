@extends('layout.main')

@section('content')
<div id="inventory-page" class="page">
    <div class="page-header">
        <h1 class="page-title">New Partner</h1>
    </div>

    <form action="/addnewpartner" method="POST" class="space-y-4">
    @csrf
    <div>
        <label for="name" class="block font-semibold">Name</label>
        <input type="text" name="name" id="name" class="form-input w-full" value="{{ old('name') }}" required>
    </div>
    <div>
        <label for="contact" class="block font-semibold">Contact</label>
        <input type="text" name="contact" id="contact" class="form-input w-full" value="{{ old('contact') }}" required>
    </div>
    <div>
        <label for="email" class="block font-semibold">Email</label>
        <input type="email" name="email" id="email" class="form-input w-full" value="{{ old('email') }}" required>
    </div>
    <div>
        <label for="address" class="block font-semibold">Address</label>
        <input type="text" name="address" id="address" class="form-input w-full" min="0" value="{{ old('address')}}" required>
    </div>
    <div>
        <button type="submit" class="btn btn-primary">Add</button>
    </div>
</form>

</div>

@endsection
