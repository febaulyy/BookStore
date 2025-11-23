@extends('layouts.admin')

@section('content')
<div class="max-w-7xl mx-auto py-12 px-4">

    {{-- Teks Sambutan --}}
    <div class="mb-10 text-center bg-gradient-to-r from-indigo-100 via-purple-100 to-pink-100 rounded-lg p-6 shadow-md">
        <h1 class="text-3xl font-bold text-gray-800 mb-2">Dashboard Admin</h1>
        <p class="text-gray-700">Kelola semua aspek toko dengan mudah melalui panel ini. Pilih menu di bawah untuk memulai.</p>
    </div>

    {{-- Grid Menu --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

        {{-- Manajemen Pengguna --}}
        <a href="{{ route('admin.users.index') }}"
           class="block bg-indigo-50 hover:bg-indigo-200 transition transform hover:-translate-y-1 hover:scale-105 p-6 rounded-xl shadow-lg flex flex-col items-start gap-2">
            <div class="text-indigo-500 text-3xl">
                <i class="fas fa-users"></i>
            </div>
            <h2 class="text-xl font-semibold">Manajemen Pengguna</h2>
            <p class="text-gray-700 text-sm">Kelola daftar pengguna seperti menambah, mengedit, atau menghapus akun.</p>
        </a>

        {{-- Produk --}}
        <a href="{{ route('admin.produk.index') }}"
           class="block bg-yellow-50 hover:bg-yellow-200 transition transform hover:-translate-y-1 hover:scale-105 p-6 rounded-xl shadow-lg flex flex-col items-start gap-2">
            <div class="text-yellow-500 text-3xl">
                <i class="fas fa-box-open"></i>
            </div>
            <h2 class="text-xl font-semibold">Produk</h2>
            <p class="text-gray-700 text-sm">Kelola daftar buku dan stock produk yang tersedia di toko.</p>
        </a>

        {{-- Kategori --}}
        <a href="{{ route('admin.kategori.index') }}"
           class="block bg-pink-50 hover:bg-pink-200 transition transform hover:-translate-y-1 hover:scale-105 p-6 rounded-xl shadow-lg flex flex-col items-start gap-2">
            <div class="text-pink-500 text-3xl">
                <i class="fas fa-tags"></i>
            </div>
            <h2 class="text-xl font-semibold">Kategori</h2>
            <p class="text-gray-700 text-sm">Atur kategori buku untuk kemudahan pencarian dan pengelompokan.</p>
        </a>

        {{-- Transaksi --}}
        <a href="{{ route('admin.transactions.index') }}"
           class="block bg-blue-50 hover:bg-blue-200 transition transform hover:-translate-y-1 hover:scale-105 p-6 rounded-xl shadow-lg flex flex-col items-start gap-2">
            <div class="text-blue-500 text-3xl">
                <i class="fas fa-credit-card"></i>
            </div>
            <h2 class="text-xl font-semibold">Transaksi</h2>
            <p class="text-gray-700 text-sm">Kelola pembayaran, bukti transfer, dan konfirmasi pesanan.</p>
        </a>

        {{-- Placeholder / Info Tambahan --}}
        <div class="bg-green-50 p-6 rounded-xl shadow-lg flex flex-col items-center justify-center gap-2 hover:bg-green-200 transition transform hover:-translate-y-1 hover:scale-105">
            <div class="text-green-500 text-3xl">
                <i class="fas fa-chart-line"></i>
            </div>
            <p class="text-gray-700 font-medium text-center">Pantau performa toko Anda dan lihat laporan terbaru di sini.</p>
        </div>

    </div>
</div>

{{-- SweetAlert Welcome --}}
<script>
    Swal.fire({
        title: 'Selamat datang, Admin!',
        text: 'Anda berhasil masuk ke dashboard.',
        icon: 'success',
        confirmButtonText: 'Lanjutkan'
    });
</script>
@endsection
