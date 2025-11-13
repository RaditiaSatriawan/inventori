@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
<div class="max-w-lg mx-auto">
    <h2 class="text-xl font-semibold mb-4">Edit Profil</h2>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-2 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PATCH')

        <div>
            <label class="block text-sm text-gray-600 mb-1">Nama</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" 
                class="w-full border-gray-300 rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500">
        </div>

        <div>
            <label class="block text-sm text-gray-600 mb-1">Foto Profil</label>
            <input type="file" name="photo" class="w-full border-gray-300 rounded-lg">
            @if($user->photo)
                <img src="{{ asset('storage/' . $user->photo) }}" class="w-24 h-24 rounded-full mt-2 object-cover">
            @endif
        </div>

        <div class="flex justify-between items-center">
            <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Simpan</button>

            <form method="POST" action="{{ route('profile.destroy') }}">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('Yakin hapus akun ini?')" 
                    class="text-red-600 hover:underline">Hapus Akun</button>
            </form>
        </div>
    </form>
</div>
@endsection
