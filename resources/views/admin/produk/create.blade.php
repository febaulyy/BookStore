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
            <h2 class="text-gray-800 text-2xl font-bold">Tambah Produk</h2>
            <p class="text-gray-700/80">Tambahkan produk baru agar bisa dijual di toko dengan rapi.</p>
        </div>
    </div>

    {{-- Form --}}
    <div class="max-w-2xl mx-auto bg-white p-8 rounded-3xl shadow-lg">

        <form action="{{ route('admin.produk.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- Nama Produk --}}
            <div class="mb-4">
                <label for="nama" class="block font-semibold mb-2 text-gray-700">Nama Produk</label>
                <input type="text" name="nama" id="nama"
                       class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-green-500 focus:outline-none @error('nama') border-red-500 @enderror"
                       placeholder="Masukkan nama produk" value="{{ old('nama') }}" required>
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
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($kategori as $kategoriItem)
                        <option value="{{ $kategoriItem->id }}" {{ old('kategori_id') == $kategoriItem->id ? 'selected' : '' }}>
                            {{ $kategoriItem->nama }}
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
                       placeholder="Masukkan harga produk" value="{{ old('harga') }}" required>
                @error('harga')
                    <small class="text-red-500">{{ $message }}</small>
                @enderror
            </div>

            {{-- Stock --}}
            <div class="mb-4">
                <label for="stock" class="block font-semibold mb-2 text-gray-700">Stock</label>
                <input type="number" name="stock" id="stock"
                       class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-green-500 focus:outline-none @error('stock') border-red-500 @enderror"
                       value="{{ old('stock') }}" min="0" required>
                @error('stock')
                    <small class="text-red-500">{{ $message }}</small>
                @enderror
            </div>

            {{-- Deskripsi --}}
            <div class="mb-4">
                <label for="deskripsi" class="block font-semibold mb-2 text-gray-700">Deskripsi</label>
                <textarea name="deskripsi" id="deskripsi" rows="4"
                          class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-green-500 focus:outline-none @error('deskripsi') border-red-500 @enderror"
                          placeholder="Deskripsi produk...">{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
                    <small class="text-red-500">{{ $message }}</small>
                @enderror
            </div>

            {{-- Foto --}}
            <div class="mb-4">
                <label for="foto" class="block font-semibold mb-2 text-gray-700">Foto</label>
                <input type="file" name="foto" id="foto"
                       class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-green-500 focus:outline-none @error('foto') border-red-500 @enderror">
                @error('foto')
                    <small class="text-red-500">{{ $message }}</small>
                @enderror
            </div>

            {{-- Tombol --}}
            <div class="flex justify-between">
                <a href="{{ route('admin.produk.index') }}" 
                   class="px-6 py-2 bg-blue-500 text-white rounded-full hover:bg-blue-600 transition font-semibold">
                   ← Batal
                </a>
                <button type="submit" 
                        class="px-6 py-2 bg-green-500 text-white rounded-full hover:bg-green-600 transition font-semibold">
                        💾 Simpan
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
