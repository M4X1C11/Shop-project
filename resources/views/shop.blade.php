@section('naslov')
    Shop 
@endsection

@extends('layout')

@section('sadrzajStranice')
    <p>Ovo je shop stranica </p>

@foreach ($products as $singleItem)

<p>{{$singleItem->name}}</p>
<p>{{$singleItem->descriptionphp}} </p>
 <a href="{{ route('products.permalink', ['product' => $singleItem->id]) }}">Detaljnije</a>
@endforeach


@endsection


