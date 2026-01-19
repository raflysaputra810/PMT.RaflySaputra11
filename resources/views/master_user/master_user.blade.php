@extends('master')
@section("title", "Manajemen User")

@section("content")
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Pengguna Sistem</h5>
        <a href="{{ route('users.create') }}" class="btn btn-primary btn-sm">
            <i class="bx bx-plus"></i> Tambah User
        </a>
    </div>
    <div class="table-responsive text-nowrap">
        <table class="table table-hover">
            <thead class="table-light">
                <tr>
                    <th>Nama Lengkap</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr>
                    <td>
                        <strong>{{ $user->nama_user }}</strong>
                    </td>
                    <td><span class="badge bg-label-primary">{{ $user->username }}</span></td>
                    <td>{{ ucfirst($user->role_user) }}</td>
                    <td>
                        <form action="{{ route('users.destroy', $user->user_id) }}" method="POST" onsubmit="return confirm('Yakin hapus user ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger"><i class="bx bx-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection