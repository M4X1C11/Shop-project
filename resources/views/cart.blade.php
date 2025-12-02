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
                </tr>
            </thead>

            <tbody>
                @foreach($cart as $item)
                    <tr>
                        <td>{{ $item['name'] }}</td>
                        <td>{{ $item['amount'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>

@endsection
