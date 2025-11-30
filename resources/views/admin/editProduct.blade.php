@extends('layout')

@section('sadrzajStranice')
<div class="container mt-4">
    <h1>Izmeni proizvod</h1>

    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name" class="form-label">Naziv</label>
            <input type="text" class="form-control" id="name" name="name" value="{{ $product->name }}" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Opis</label>
            <textarea class="form-control" id="description" name="description" rows="4">{{ $product->description }}</textarea>
        </div>

        <div class="mb-3">
            <label for="amount" class="form-label">Količina</label>
            <input type="number" class="form-control" id="amount" name="amount" value="{{ $product->amount }}" required>
        </div>

        <div class="mb-3">
            <label for="price" class="form-label">Cena</label>
            <input type="number" step="0.01" class="form-control" id="price" name="price" value="{{ $product->price }}" required>
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">Slika</label>
            <input type="file" class="form-control" id="image" name="image">
            @if ($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" style="max-width: 150px; margin-top: 10px;">
            @endif
        </div>

        <button type="submit" class="btn btn-primary">Sačuvaj promene</button>
        <a href="{{ route('admin.products') }}" class="btn btn-secondary">Nazad</a>
    </form>
</div>
@endsection
