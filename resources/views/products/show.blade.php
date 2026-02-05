@extends('layouts.app')

@section('content')
    <a href="{{ route('products.index') }}" class="btn btn-secondary mb-3">Retour</a>
    <div class="card">
        <img src="{{ asset('images/' . $product['image']) }}" class="card-img-top" style="height:300px; object-fit:contain">
        <div class="card-body">
            <h3>{{ $product['title'] }}</h3>
            <p><strong>Processeur :</strong> {{ $product['price'] }}</p>
            <p>{{ $product['description'] }}</p>
        </div>
    </div>
@endsection
