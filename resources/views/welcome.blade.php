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

<form action="/send-contact" method="POST" class="p-4 border rounded shadow-sm" style="max-width: 450px; margin: 30px auto;">
    @if ($errors->any())
        <p class="alert alert-danger mb-3">Greška: {{ $errors->first() }}</p>
    @endif

    {{ csrf_field() }}

    <input 
        name="email" 
        type="email" 
        class="form-control mb-3" 
        placeholder="Unesite vašu email adresu"
    >

    <input 
        name="subject" 
        type="text" 
        class="form-control mb-3" 
        placeholder="Unesite naslov poruke"
    >

    <textarea 
        name="description" 
        class="form-control mb-3" 
        rows="4" 
        placeholder="Unesite poruku..."
    ></textarea>

    <button class="btn btn-primary w-100">Pošalji poruku</button>
</form>





@endsection