@extends('layouts.app')

@section('title', 'Tambah Barang')

@section('content')
<div class="max-w-3xl mx-auto">
    <form method="POST" action="{{ route('items.store') }}" enctype="multipart/form-data"
        class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        @csrf

        <div class="space-y-5">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Kode Barang</label>
                <input type="text" name="code" value="{{ old('code') }}"
                    class="w-full border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 px-4 py-2"
                    required>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Barang</label>
                <input type="text" name="name" value="{{ old('name') }}"
                    class="w-full border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 px-4 py-2"
                    required>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Kategori</label>
                <input type="text" name="category" value="{{ old('category') }}"
                    class="w-full border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 px-4 py-2">
            </div>

            <div>
                <label class="block text-sm text-gray-600 mb-1">Supplier</label>
                <select name="suppliers[]" multiple
                    class="border-gray-300 rounded-lg w-full px-3 py-2 focus:ring-blue-500 focus:border-blue-500">
                    @foreach ($suppliers as $supplier)
                        <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                    @endforeach
                </select>
                <p class="text-xs text-gray-500 mt-1">Gunakan Ctrl (Windows) atau Cmd (Mac) untuk memilih lebih dari satu.</p>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Jumlah</label>
                    <input type="number" name="quantity" value="{{ old('quantity', 0) }}"
                        class="w-full border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 px-4 py-2"
                        min="0">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Harga (Rp)</label>
                    <input type="number" name="price" value="{{ old('price', 0) }}"
                        class="w-full border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 px-4 py-2"
                        min="0" step="100">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi</label>
                <textarea name="description" rows="3"
                    class="w-full border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 px-4 py-2">{{ old('description') }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Gambar</label>
                <input type="file" name="image" class="w-full text-sm text-gray-700">
            </div>
        </div>

        <div class="mt-6 flex justify-end gap-3">
            <a href="{{ route('items.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-lg">
                Batal
            </a>
            <button type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow-sm">
                Simpan Barang
            </button>
        </div>
    </form>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    new TomSelect('select[name="suppliers[]"]', {
        plugins: ['remove_button'],
        placeholder: 'Pilih supplier...',
    });
});
</script>
@endsection
