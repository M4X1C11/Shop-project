@extends('layout')

@section('sadrzajStranice')
<div class="container mt-4">
    <h1>Izmeni kontakt</h1>

    <form action="{{ route('admin.updateContact', $contact->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" value="{{ $contact->email }}" required>
        </div>

        <div class="mb-3">
            <label for="subject" class="form-label">Naslov</label>
            <input type="text" class="form-control" id="subject" name="subject" value="{{ $contact->subject }}" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Opis</label>
            <textarea class="form-control" id="description" name="description" rows="4" required>{{ $contact->message }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Sačuvaj promene</button>
        <a href="{{ route('admin.contacts') }}" class="btn btn-secondary">Nazad</a>
    </form>
</div>
@endsection
