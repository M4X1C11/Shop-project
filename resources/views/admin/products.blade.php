@extends('layout')

@section('sadrzajStranice')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Lista proizvoda</h1>
        <a href="{{ url('/admin/add-product') }}" class="btn btn-success">Dodaj proizvod</a>
    </div>

    @if($products->isEmpty())
        <p>Nema proizvoda u bazi.</p>
    @else
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Ime</th>
                    <th>Opis</th>
                    <th>Količina</th>
                    <th>Cena</th>
                    <th>Slika</th>
                    <th class="text-center" style="width: 160px;">Akcije</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                <tr>
                    <td>{{ $product->id }}</td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->description }}</td>
                    <td>{{ $product->amount }}</td>
                    <td>{{ number_format($product->price, 2) }} RSD</td>
                    <td>
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" width="80">
                        @else
                            <span class="text-muted">Nema slike</span>
                        @endif
                    </td>
        <td class="text-center">
    <a href="{{ url('/admin/edit-product/' . $product->id) }}" class="btn btn-primary btn-sm me-1">
        ✏️ Uredi
    </a>

    <form action="{{ url('/admin/delete-product/' . $product->id) }}" method="POST" class="d-inline">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Da li ste sigurni da želite da obrišete ovaj proizvod?')">
            🗑️ Obriši
        </button>
    </form>
</td>

                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
