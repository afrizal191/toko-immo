@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-3">Edit Pelanggan</h3>
    <form action="{{ route('pelanggan.update', $pelanggan) }}" method="POST">
        @csrf
        @method('PUT')
        @include('pelanggan._form')
    </form>
</div>
@endsection