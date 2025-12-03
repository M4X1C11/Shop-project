@extends('layout')

@section('naslovStranice')
    Product Page
@endsection

@section('sadrzajStranice')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-body">
                    {{-- Naziv proizvoda --}}
                    <h2 class="card-title mb-3">{{ $product->name }}</h2>

                    {{-- Dostupna količina --}}
                    <p class="text-muted mb-4">
                        <strong>Available:</strong> {{ $product->amount }} in stock
                    </p>

                    {{-- Prikaz grešaka --}}
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Forma za dodavanje u korpu --}}
                    <form method="POST" action="{{ route('cart.add') }}">
                        @csrf

                        <input type="hidden" name="id" value="{{ $product->id }}">

                        <div class="mb-3">
                            <label for="amount" class="form-label">Quantity</label>
                            <input 
                                type="number" 
                                id="amount"
                                name="amount" 
                                class="form-control" 
                                placeholder="Enter amount" 
                                value="{{ old('amount', 1) }}" 
                                min="1" 
                                max="{{ $product->amount }}"
                            >
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            Add to Cart
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
