@extends('layout') 

@section('sadrzajStranice')
<div class="container">
    <h2>Izmena kontakta</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ url('/admin/update-contact/' . $contact->id) }}" method="POST">
        @csrf
        @method('PUT') 
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $contact->email) }}" required>
        </div>

        <div class="form-group">
            <label for="subject">Naslov</label>
            <input type="text" name="subject" id="subject" class="form-control" value="{{ old('subject', $contact->subject) }}" required>
        </div>

        <div class="form-group">
            <label for="description">Opis</label>
            <textarea name="description" id="description" class="form-control" rows="4" required>{{ old('description', $contact->message) }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary mt-3">Sačuvaj izmene</button>
        <a href="{{ url('/admin/all-contacts') }}" class="btn btn-secondary mt-3">Nazad</a>
    </form>
</div>
@endsection
