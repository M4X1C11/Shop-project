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






<h1>Poslednjih 6 proizvoda</h1>

@if($products->isEmpty())
    <p>Nema proizvoda.</p>
@else
    <ul>
        @foreach($products as $product)
      

            <li>
                <strong>{{ $product->name }}</strong> - {{ $product->description }} - {{ $product->price }}RSD
            </li>
        @endforeach
    </ul>
@endif

<form action="/send-contact" method="POST">
@if ($errors->any())
   <p>Greska je: {{ $errors->first() }}</p>
@endif

    {{ csrf_field() }}
    <input name="email" type="email" placeholder="Unesite vašu email adresu">
    <input name="subject" type="text" placeholder="Unesite naslov poruke">
    <textarea name="description"></textarea>
    <button>Pošalji poruku</button>
</form>





@endsection