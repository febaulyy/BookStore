@extends('layouts.user')

@section('content')
<div class="bg-gray-100 min-h-screen py-12 px-4">
    <div class="max-w-5xl mx-auto">

        {{-- Header --}}
        <div class="text-center mb-10">
            <h1 class="text-4xl font-extrabold text-gray-800 tracking-tight">
                Keranjang Belanja
            </h1>
            <p class="text-gray-600 mt-2 text-lg">
                Cek kembali barang yang ingin kamu beli.
            </p>
        </div>

        {{-- Notifikasi --}}
        @if (session('success'))
            <script>
                Swal.fire({
                    title: 'Berhasil!',
                    text: "{{ session('success') }}",
                    icon: 'success',
                    timer: 1500,
                    showConfirmButton: false
                });
            </script>
        @endif

        @if ($items->count())

        {{-- Card Wrapper --}}
        <div class="bg-white/90 backdrop-blur-xl p-6 rounded-2xl shadow-xl border border-gray-200 overflow-x-auto">

            <table class="min-w-full table-fixed">
                <thead>
                    <tr class="text-sm text-gray-700 border-b font-semibold uppercase">
                        <th class="py-3 w-64">Judul Buku</th>
                        <th class="py-3 w-32 text-center">Harga</th>
                        <th class="py-3 w-32 text-center">Jumlah</th>
                        <th class="py-3 w-36 text-center">Subtotal</th>
                        <th class="py-3 w-20 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="text-gray-800">

                    @php $total = 0; @endphp

                    @foreach ($items as $item)
                        @php 
                            $subtotal = $item->produk->harga * $item->jumlah;
                            $total += $subtotal;
                        @endphp

                        <tr class="border-b hover:bg-green-50 transition">

                            {{-- Produk + Foto --}}
                            <td class="py-4 flex items-center gap-4">
                                <img src="{{ asset('storage/' . $item->produk->foto) }}"
                                     class="w-16 h-20 object-cover rounded-xl shadow-sm border">
                                <div>
                                    <h3 class="font-bold text-lg text-gray-900">{{ $item->produk->nama }}</h3>
                                    <p class="text-sm text-gray-500">{{ $item->produk->kategori->nama ?? '-' }}</p>
                                </div>
                            </td>

                            {{-- Harga --}}
                            <td class="py-4 text-center">
                                <span class="font-semibold">
                                    Rp {{ number_format($item->produk->harga, 0, ',', '.') }}
                                </span>
                            </td>

                            {{-- Jumlah --}}
                            <td class="py-4 text-center">
                                <div class="flex justify-center items-center gap-3">

                                    {{-- Kurang --}}
                                    <form action="{{ route('user.cart.update', $item->id) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="action" value="decrease">
                                        <button class="w-8 h-8 flex items-center justify-center bg-gray-200 hover:bg-gray-300 rounded-full">−</button>
                                    </form>

                                    <span class="font-bold text-lg">{{ $item->jumlah }}</span>

                                    {{-- Tambah --}}
                                    <form action="{{ route('user.cart.update', $item->id) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="action" value="increase">
                                        <button class="w-8 h-8 flex items-center justify-center bg-gray-200 hover:bg-gray-300 rounded-full">+</button>
                                    </form>

                                </div>
                            </td>

                            {{-- Subtotal --}}
                            <td class="py-4 text-center font-semibold text-gray-900">
                                Rp {{ number_format($subtotal, 0, ',', '.') }}
                            </td>

                            {{-- Aksi --}}
                            <td class="py-4 text-center">
                                <form method="POST" action="{{ route('user.cart.remove', $item->id) }}" class="inline-block delete-form">
                                    @csrf @method('DELETE')
                                    <button type="button" class="text-red-500 hover:text-red-700 text-xl delete-btn">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </td>

                        </tr>

                    @endforeach

                </tbody>
            </table>

            {{-- Total --}}
            <div class="mt-6 flex justify-between items-center">
                <h2 class="text-2xl font-extrabold text-gray-800">
                    Total: Rp {{ number_format($total, 0, ',', '.') }}
                </h2>

                <a href="{{ route('user.checkout.form') }}"
                   class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-full font-bold shadow-lg transition">
                    Checkout Sekarang
                </a>
            </div>

        </div>

        @else
            <div class="text-center mt-16">
                <p class="text-gray-600 text-lg">Keranjang masih kosong.</p>
                <a href="{{ route('user.dashboard') }}"
                   class="mt-4 inline-block bg-green-600 text-white px-6 py-3 rounded-full font-semibold hover:bg-green-700 shadow">
                    Cari Buku
                </a>
            </div>
        @endif

    </div>
</div>

{{-- SweetAlert Hapus --}}
<script>
document.querySelectorAll('.delete-btn').forEach(btn => {
    btn.addEventListener('click', function () {
        const form = this.closest('form');
        Swal.fire({
            title: 'Hapus Produk?',
            text: "Produk akan dihapus dari keranjang.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonText: 'Batal',
            confirmButtonText: 'Hapus'
        }).then(result => { if (result.isConfirmed) form.submit(); });
    });
});
</script>

@endsection
