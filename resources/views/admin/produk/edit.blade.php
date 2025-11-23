@extends('layouts.admin')

@section('content')
{{-- SweetAlert2 --}}
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="relative min-h-screen py-6 px-4">

    {{-- Header --}}
    <div class="w-full py-6 px-5 border-l-8 border-gray-600 rounded-r-3xl flex items-center gap-4 bg-gray-50 mb-6">
        <div class="text-5xl">🛒</div>
        <div>
            <h2 class="text-gray-800 text-2xl font-bold">Edit Produk</h2>
            <p class="text-gray-700/80">Ubah detail produk yang ada. Anda bisa mengubah nama, kategori, harga, stock, deskripsi, atau foto produk.</p>
        </div>
    </div>

    {{-- Form --}}
    <div class="max-w-2xl mx-auto bg-white p-8 rounded-3xl shadow-lg">

        <form action="{{ route('admin.produk.update', $produk->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- Nama Produk --}}
            <div class="mb-4">
                <label for="nama" class="block font-semibold mb-2 text-gray-700">Nama Produk</label>
                <input type="text" name="nama" id="nama"
                       class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-green-500 focus:outline-none @error('nama') border-red-500 @enderror"
                       value="{{ old('nama', $produk->nama) }}" required>
                @error('nama')
                    <small class="text-red-500">{{ $message }}</small>
                @enderror
            </div>

            {{-- Kategori --}}
            <div class="mb-4">
                <label for="kategori_id" class="block font-semibold mb-2 text-gray-700">Kategori</label>
                <select name="kategori_id" id="kategori_id"
                        class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-green-500 focus:outline-none @error('kategori_id') border-red-500 @enderror"
                        required>
                    @foreach ($kategori as $item)
                        <option value="{{ $item->id }}" {{ old('kategori_id', $produk->kategori_id) == $item->id ? 'selected' : '' }}>
                            {{ $item->nama }}
                        </option>
                    @endforeach
                </select>
                @error('kategori_id')
                    <small class="text-red-500">{{ $message }}</small>
                @enderror
            </div>

            {{-- Harga --}}
            <div class="mb-4">
                <label for="harga" class="block font-semibold mb-2 text-gray-700">Harga</label>
                <input type="number" name="harga" id="harga"
                       class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-green-500 focus:outline-none @error('harga') border-red-500 @enderror"
                       value="{{ old('harga', $produk->harga) }}" required>
                @error('harga')
                    <small class="text-red-500">{{ $message }}</small>
                @enderror
            </div>

            {{-- Stock --}}
            <div class="mb-4">
                <label for="stock" class="block font-semibold mb-2 text-gray-700">Stock Produk</label>
                <input type="number" name="stock" id="stock"
                       class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-green-500 focus:outline-none @error('stock') border-red-500 @enderror"
                       value="{{ old('stock', $produk->stock) }}" min="0" required>
                @error('stock')
                    <small class="text-red-500">{{ $message }}</small>
                @enderror
            </div>

            {{-- Deskripsi --}}
            <div class="mb-4">
                <label for="deskripsi" class="block font-semibold mb-2 text-gray-700">Deskripsi</label>
                <textarea name="deskripsi" id="deskripsi" rows="4"
                          class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-green-500 focus:outline-none @error('deskripsi') border-red-500 @enderror"
                          placeholder="Deskripsi produk...">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
                @error('deskripsi')
                    <small class="text-red-500">{{ $message }}</small>
                @enderror
            </div>

            {{-- Foto --}}
            <div class="mb-4">
                <label for="foto" class="block font-semibold mb-2 text-gray-700">Ganti Foto (Opsional)</label>
                <input type="file" name="foto" id="foto"
                       class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-green-500 focus:outline-none @error('foto') border-red-500 @enderror"
                       accept="image/*">
                @error('foto')
                    <small class="text-red-500">{{ $message }}</small>
                @enderror
            </div>

            {{-- Foto Saat Ini --}}
            @if($produk->foto)
                <div class="mb-4">
                    <label class="block font-semibold mb-2 text-gray-700">Foto Saat Ini:</label>
                    <img src="{{ asset('storage/' . $produk->foto) }}" 
                         class="rounded-lg shadow-sm border w-48" alt="Foto Produk">
                </div>
            @endif

            {{-- Tombol --}}
            <div class="flex justify-between">
                <a href="{{ route('admin.produk.index') }}" 
                   class="px-6 py-2 bg-blue-500 text-white rounded-full hover:bg-blue-600 transition font-semibold">
                   ← Batal
                </a>
                <button type="submit" 
                        class="px-6 py-2 bg-green-500 text-white rounded-full hover:bg-green-600 transition font-semibold">
                        💾 Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

</div>

{{-- SweetAlert Notifikasi --}}
@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: '{{ session('success') }}',
        timer: 2000,
        showConfirmButton: false
    });
</script>
@endif

@if(session('error'))
<script>
    Swal.fire({
        icon: 'error',
        title: 'Gagal!',
        text: '{{ session('error') }}',
        confirmButtonColor: '#d33',
    });
</script>
@endif
@endsection
