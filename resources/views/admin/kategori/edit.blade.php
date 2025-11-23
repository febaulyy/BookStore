@extends('layouts.admin')

@section('content')
{{-- SweetAlert2 --}}
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="relative min-h-screen py-6 px-4">

    {{-- Header --}}
    <div class="w-full py-6 px-5 border-l-8 border-gray-600 rounded-r-3xl flex items-center gap-4 bg-gray-50 mb-6">
        <div class="text-5xl">📚</div>
        <div>
            <h2 class="text-gray-800 text-2xl font-bold">Edit Kategori Buku</h2>
            <p class="text-gray-700/80">Ubah detail kategori buku yang ada. Anda bisa mengubah nama, deskripsi, atau gambar kategori.</p>
        </div>
    </div>

    {{-- Form --}}
    <div class="max-w-2xl mx-auto bg-white p-8 rounded-3xl shadow-lg">

        <form action="{{ route('admin.kategori.update', $kategori->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- Nama Kategori --}}
            <div class="mb-4">
                <label for="nama" class="block font-semibold mb-2 text-gray-700">Nama Kategori</label>
                <input type="text" name="nama" id="nama"
                       class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-green-500 focus:outline-none @error('nama') border-red-500 @enderror"
                       value="{{ old('nama', $kategori->nama) }}" required>
                @error('nama')
                    <small class="text-red-500">{{ $message }}</small>
                @enderror
            </div>

            {{-- Deskripsi --}}
            <div class="mb-4">
                <label for="deskripsi" class="block font-semibold mb-2 text-gray-700">Deskripsi</label>
                <textarea name="deskripsi" id="deskripsi" rows="4"
                          class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-green-500 focus:outline-none @error('deskripsi') border-red-500 @enderror"
                          required>{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
                @error('deskripsi')
                    <small class="text-red-500">{{ $message }}</small>
                @enderror
            </div>

            {{-- Foto Saat Ini --}}
            @if($kategori->foto)
                <div class="mb-4">
                    <label class="block font-semibold mb-2 text-gray-700">Gambar Saat Ini:</label>
                    <img src="{{ asset('storage/' . $kategori->foto) }}" 
                         class="rounded-lg shadow-sm border w-48" alt="Gambar Kategori">
                </div>
            @endif

            {{-- Tombol --}}
            <div class="flex justify-between">
                <a href="{{ route('admin.kategori.index') }}" 
                class="px-6 py-2 bg-blue-500 text-white rounded-full hover:bg-blue-600 transition font-semibold">
                ← 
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
