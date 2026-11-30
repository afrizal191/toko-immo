@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-3">Edit Produk</h3>
    <form action="{{ route('produk.update', $produk) }}" method="POST">
        @csrf
        @method('PUT')
        @include('produk._form')
    </form>
</div>
@endsection