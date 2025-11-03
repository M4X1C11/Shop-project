@section('naslov')
    Glavna stranica
@endsection

@extends('layout')

@section('sadrzajStranice')
 
@if ($sat >= 0 && $sat <=12)
    <p>Dobro jutro </p>

  @else <p>Dobar dan</p>
@endif


<p>Trenutno je {{$sat}}h </p>
    <p>Trenutno vreme je {{$trenutnoVreme}} </p>
@endsection





