@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-1">Pengguna</h3>
    <p class="text-muted">Atur peran akun yang mendaftar. Akun baru otomatis berperan kasir.</p>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <table class="table align-middle">
        <thead>
            <tr><th>Nama</th><th>Email</th><th>Pesanan</th><th width="260">Peran</th></tr>
        </thead>
        <tbody>
            @foreach ($users as $user)
                <tr>
                    <td>
                        {{ $user->name }}
                        @if ($user->id === auth()->id())
                            <span class="badge bg-secondary">Anda</span>
                        @endif
                    </td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->pesanans_count }}</td>
                    <td>
                        <form action="{{ route('pengguna.update', $user) }}" method="POST" class="d-flex gap-2">
                            @csrf
                            @method('PUT')
                            <select name="role" class="form-select form-select-sm" @disabled($user->id === auth()->id())>
                                <option value="kasir" @selected($user->role === 'kasir')>Kasir</option>
                                <option value="admin" @selected($user->role === 'admin')>Admin</option>
                            </select>
                            <button class="btn btn-sm btn-primary" @disabled($user->id === auth()->id())>Simpan</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $users->links() }}
</div>
@endsection