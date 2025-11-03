@section('naslov')
    Shop 
@endsection

@extends('layout')

@section('sadrzajStranice')
    <p>Ovo je shop stranica </p>

@foreach ($products as $singleItem)

@if ($singleItem == 'iPhone 15' || $singleItem == 'Samsung s22 ultra')

   <p>{{$singleItem}} SUPER SNIZENJE</p>

@else 

  <p>{{$singleItem}}</p>

    
@endif

 
@endforeach


@endsection


