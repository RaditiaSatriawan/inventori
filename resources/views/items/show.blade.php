@extends('layouts.app')

@section('title', 'Detail Barang')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-6 rounded-xl shadow-sm border border-gray-100">
    <div class="flex gap-6">
        @if ($item->image)
            <img src="{{ asset('storage/'.$item->image) }}" class="w-48 h-48 object-cover rounded-lg border border-gray-200">
        @else
            <div class="w-48 h-48 bg-gray-100 flex items-center justify-center text-gray-500 rounded-lg">
                Tidak ada gambar
            </div>
        @endif

        <div>
            <h2 class="text-2xl font-semibold mb-2 text-gray-800">{{ $item->name }}</h2>
            <p class="text-sm text-gray-500 mb-4">Kode: {{ $item->code }}</p>
            <p class="mb-3"><span class="font-semibold">Kategori:</span> {{ $item->category ?? '-' }}</p>
            <p class="mb-3"><span class="font-semibold">Jumlah:</span> {{ $item->quantity }}</p>
            <p class="mb-3"><span class="font-semibold">Harga:</span> Rp {{ number_format($item->price, 0, ',', '.') }}</p>
            <p class="text-gray-700 mt-4">{{ $item->description ?? 'Tidak ada deskripsi.' }}</p>
        </div>
        <div class="mt-4">
            <h3 class="font-semibold text-gray-700 mb-2">Supplier:</h3>
            @if ($item->suppliers->count())
                <ul class="list-disc list-inside text-gray-600">
                    @foreach ($item->suppliers as $supplier)
                        <li>{{ $supplier->name }} — {{ $supplier->contact }}</li>
                    @endforeach
                </ul>
            @else
                <p class="text-gray-500">Belum ada supplier terkait.</p>
            @endif
        </div>
    </div>

    <div class="mt-8 flex justify-end gap-3">
        <a href="{{ route('items.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-lg">
            Kembali
        </a>
        <a href="{{ route('items.edit', $item) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg">
            Edit
        </a>
        <form method="POST" action="{{ route('items.destroy', $item) }}">
            @csrf
            @method('DELETE')
            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg"
                onclick="return confirm('Hapus barang ini?')">
                Hapus
            </button>
        </form>
    </div>
</div>
@endsection
