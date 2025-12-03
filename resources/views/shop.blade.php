@extends('layout')

@section('naslov')
    Shop
@endsection

@section('sadrzajStranice')
<h1 class="mb-5 text-center" style="color:#a83232;">🎄 Shop 🎄</h1>

<div class="row">
    @foreach ($products as $singleItem)
        <div class="col-sm-6 col-md-4 col-lg-3 mb-4">
            <div class="card h-100 shadow-sm">
                @if(isset($singleItem->image))
                    <img src="{{ $singleItem->image }}" class="card-img-top" alt="{{ $singleItem->name }}">
                @endif
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">{{ $singleItem->name }}</h5>
                    <p class="card-text text-truncate" style="max-height: 3em;">
                        {{ $singleItem->descriptionphp }}
                    </p>
                    <div class="mt-auto d-flex justify-content-between align-items-center">
                        <p class="fw-bold mb-0" style="color:#a83232;">${{ $singleItem->price ?? '0.00' }}</p>
                        <a href="{{ route('products.permalink', ['product' => $singleItem->id]) }}" 
                           class="btn btn-primary btn-sm">
                            <i class="bi bi-eye-fill me-1"></i>Detaljnije
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
