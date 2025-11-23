@extends('layouts.admin')

@section('content')
{{-- SweetAlert2 --}}
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="relative min-h-screen py-6 px-4">

    {{-- Logo/ikon kecil di pojok kiri atas --}}
    <div class="mb-4" style="margin-top: 1rem;">
        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center px-3 py-2 bg-gray-100 rounded-lg shadow hover:bg-gray-200 transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-gray-800" fill="none"
                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            Dashboard
        </a>
    </div>

    {{-- Header Card dengan Tombol Tambah --}}
    <div class="w-full py-6 px-5 border-l-8 border-gray-600 rounded-r-3xl flex justify-between items-center bg-gray-50 mb-6">
        <div class="flex items-center gap-4">
            <div class="text-5xl">📚</div>
            <div>
                <h2 class="text-gray-800 text-2xl font-bold">Daftar Kategori Buku</h2>
                <p class="text-gray-700/80">Kelola kategori buku yang tersedia. Tambah, edit, atau hapus kategori dengan mudah.</p>
            </div>
        </div>
        
        {{-- Tombol Tambah Kategori --}}
        <a href="{{ route('admin.kategori.create') }}"
           class="inline-flex items-center justify-center w-10 h-10 bg-green-700 hover:bg-green-300 text-white rounded-full transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                 viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M12 4v16m8-8H4"/>
            </svg>
        </a>
    </div>

    {{-- Notifikasi --}}
    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Sukses!',
                text: '{{ session('success') }}',
                showConfirmButton: false,
                timer: 2000
            });
        </script>
    @endif
    @if (session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: '{{ session('error') }}',
                confirmButtonColor: '#d33',
            });
        </script>
    @endif

    {{-- Tabel Kategori --}}
    <div class="bg-white rounded-3xl shadow-lg overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="text-white" style="background-color: #14532d;">
                    <tr>
                        <th style="width:5%;">No</th>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th style="width:20%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kategoris as $index => $category)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td class="fw-semibold">{{ $category->nama }}</td>
                            <td>{{ $category->deskripsi ?? '-' }}</td>
                            <td>
                                <div class="d-flex flex-column gap-2">
                                    <!-- Edit Button -->
                                    <a href="{{ route('admin.kategori.edit', $category->id) }}" 
                                       class="inline-flex items-center justify-center gap-1 px-3 py-1 bg-blue-400 hover:bg-blue-300 text-white text-sm rounded-full transition">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536M9 11l6-6 3 3-6 6H9v-3z"/>
                                        </svg>
                                        Edit
                                    </a>

                                    <!-- Delete Form -->
                                    <form id="delete-form-{{ $category->id }}" action="{{ route('admin.kategori.destroy', $category->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" 
                                                class="inline-flex items-center justify-center gap-1 px-3 py-1 bg-red-400 hover:bg-red-300 text-white text-sm rounded-full transition w-full"
                                                onclick="confirmDelete({{ $category->id }})">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                            </svg>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-8 text-muted fst-italic">
                                <i class="bi bi-book" style="font-size: 1.5rem;"></i><br>
                                Belum ada kategori ditambahkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

{{-- Konfirmasi Hapus --}}
<script>
function confirmDelete(id) {
    Swal.fire({
        title: 'Yakin ingin menghapus?',
        text: "Data kategori akan dihapus permanen!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('delete-form-' + id).submit();
        }
    });
}
</script>
@endsection
