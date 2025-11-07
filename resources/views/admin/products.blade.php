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
        <table class="table table-bordered table-striped">
            <thead class="thead-dark">
                <tr>
                    <th>ID</th>
                    <th>Ime</th>
                    <th>Opis</th>
                    <th>Količina</th>
                    <th>Cena</th>
                    <th>Slika</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                <tr>
                    <td>{{ $product->id }}</td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->description }}</td>
                    <td>{{ $product->amount }}</td>
                    <td>{{ number_format($product->price, 2) }} €</td>
                    <td>
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" width="80">
                        @else
                            Nema slike
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
