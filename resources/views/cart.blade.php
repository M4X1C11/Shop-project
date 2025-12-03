@extends('layout')

@section('sadrzajStranice')

<div class="container mt-4">
    <h2 class="mb-4">🛒 Shopping Cart</h2>

    @if(empty($cart))
        <div class="alert alert-info">
            Your cart is empty.
        </div>
    @else
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>Product</th>
                    <th>Amount</th>
                    <th>Price</th>
                    <th>Total</th>
                </tr>
            </thead>

            <tbody>
                @php $grandTotal = 0; @endphp

                @foreach($cart as $item)
                    @php
                        $total = $item['price'] * $item['amount'];
                        $grandTotal += $total;
                    @endphp

                    <tr>
                        <td>{{ $item['name'] }}</td>
                        <td>{{ $item['amount'] }}</td>
                        <td>{{ number_format($item['price'], 2) }}RSD</td>
                        <td>{{ number_format($total, 2) }}RSD</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="alert alert-success text-end">
            <strong>Total: {{ number_format($grandTotal, 2) }} RSD</strong>
        </div>

    @endif

    <form action="{{ route('checkout.store') }}" method="POST">
    @csrf
    <button type="submit" class="btn btn-success">
        Završi narudžbu
    </button>
</form>
</div>

@endsection
