@extends('layout')

@section('naslovStranice')
    Product Page
@endsection

@section('sadrzajStranice')
    <h2>{{ $product->name }}</h2>

    {{-- Prikaz dostupne količine --}}
    <p>Available: {{ $product->amount }} in stock</p>

    {{-- Prikaz svih grešaka --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('cart.add') }}">
        @csrf

        <input type="hidden" name="id" value="{{ $product->id }}">
        <input type="number" name="amount" placeholder="Enter amount" value="{{ old('amount') }}">
        <button>Add to cart</button>
    </form>
@endsection
