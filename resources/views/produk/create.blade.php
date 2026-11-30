@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-3">Tambah Produk</h3>
    <form action="{{ route('produk.store') }}" method="POST">
        @csrf
        @include('produk._form')
    </form>
</div>
@endsection