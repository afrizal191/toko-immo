@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-3">Tambah Pelanggan</h3>
    <form action="{{ route('pelanggan.store') }}" method="POST">
        @csrf
        @include('pelanggan._form')
    </form>
</div>
@endsection