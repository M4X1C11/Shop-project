@extends('layout')

@section('naslov', 'Dodaj proizvod')

@section('sadrzajStranice')
<div class="container mt-4">
    <h1>Dodavanje novog proizvoda</h1>

    {{-- Poruke o greškama --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Uspešna poruka --}}
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
</div>
@endsection

@section('forma')
<div class="container mt-3 mb-5">
    <form action="{{ route('admin.add-product.store') }}" method="POST" enctype="multipart/form-data" class="border p-4 rounded bg-light shadow-sm">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label">Naziv proizvoda</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Opis proizvoda</label>
            <textarea name="description" id="description" rows="3" class="form-control">{{ old('description') }}</textarea>
        </div>

        <div class="mb-3">
            <label for="amount" class="form-label">Količina</label>
            <input type="number" name="amount" id="amount" value="{{ old('amount', 0) }}" min="0" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="price" class="form-label">Cena</label>
            <input type="text" name="price" id="price" value="{{ old('price', '0.00') }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">Slika proizvoda (opciono)</label>
            <input type="file" name="image" id="image" class="form-control">
        </div>

        <button type="submit" class="bg-dark text-white text-center py-3 border-top mt-5">Sačuvaj proizvod</button>
        
    </form>
</div>
@endsection
