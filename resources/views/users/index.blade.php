@extends('layouts.app')

@section('title', 'Daftar Pengguna')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h2 class="text-lg font-semibold">Daftar Pengguna</h2>
    <a href="{{ route('users.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
        + Tambah User
    </a>
</div>

<table class="w-full border-collapse text-sm">
    <thead>
        <tr class="bg-gray-100 text-gray-700">
            <th class="p-3 text-left">Nama</th>
            <th class="p-3 text-left">Email</th>
            <th class="p-3 text-left">Role</th>
            <th class="p-3 text-left">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($users as $user)
            <tr class="border-b hover:bg-gray-50">
                <td class="p-3 flex items-center gap-3">
                    @if($user->photo)
                        <img src="{{ asset('storage/'.$user->photo) }}" class="w-8 h-8 rounded-full object-cover border">
                    @else
                        <div class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center text-gray-500">
                            ?
                        </div>
                    @endif
                    {{ $user->name }}
                </td>
                <td class="p-3">{{ $user->email }}</td>
                <td class="p-3 capitalize">{{ $user->role }}</td>
                <td class="p-3 flex gap-3">
                    <a href="{{ route('users.edit', $user) }}" class="text-yellow-600 hover:underline">Edit</a>
                    <form action="{{ route('users.destroy', $user) }}" method="POST">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-600 hover:underline"
                            onclick="return confirm('Hapus user ini?')">Hapus</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

<div class="mt-4">
    {{ $users->links() }}
</div>
@endsection
