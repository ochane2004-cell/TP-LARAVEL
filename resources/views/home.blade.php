@extends('layouts.app')

@section('content')
    <h2>Bienvenue sur notre catalogue</h2>
    <a href="{{ route('products.index') }}" class="btn btn-primary">Voir nos produits</a>
@endsection
