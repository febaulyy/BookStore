@extends('layouts.user')

@section('content')
<div class="min-h-screen p-6 bg-gray-100">

    {{-- Header --}}
    <div class="text-center mb-12">
        <h1 class="text-4xl md:text-5xl font-extrabold text-gray-900">
            Selamat Datang, {{ Auth::user()->name }}!
        </h1>
        <p class="text-gray-700 mt-3 text-lg md:text-xl">
            Temukan buku favoritmu di toko buku kami.
        </p>
    </div>

    @php
        $kategoriIcons = [
            'novel' => '📖',
            'komik' => '🖌️',
            'biografi' => '👤',
            'ilmiah' => '🔬',
        ];
    @endphp

    <h2 class="text-3xl font-extrabold bg-gradient-to-r from-gray-600 to-white-600 bg-clip-text text-transparent mb-6">
        Kategori Buku
    </h2>

    {{-- Tombol Kategori (Tanpa Dropdown) --}}
    <div class="flex gap-4 mb-8 flex-wrap">
        @forelse($kategori as $kat)
            <a href="{{ route('user.dashboard', ['kategori' => $kat->id]) }}"
               class="flex items-center gap-2 px-4 py-2 bg-white rounded-xl shadow hover:bg-gray-100 transition
               {{ request('kategori') == $kat->id ? 'ring-2 ring-green-500' : '' }}">
                
                <span class="text-xl">{{ $kategoriIcons[strtolower($kat->nama)] ?? '📚' }}</span>
                <span class="font-semibold">{{ $kat->nama }}</span>
            </a>
        @empty
            <p class="text-gray-600">Belum ada kategori tersedia.</p>
        @endforelse
    </div>

    {{-- Produk Grid --}}
    <h2 class="text-3xl font-extrabold bg-gradient-to-r from-gray-600 to-ghite-600 bg-clip-text text-transparent mb-6 flex items-center gap-2">
    Daftar Buku
    </h2>


    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
        @forelse($produk as $item)
            @php $cartItem = $cart->where('produk_id', $item->id)->first(); @endphp

            <div class="relative group rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 bg-white border border-gray-200">


                {{-- Stock --}}
                <span class="absolute top-3 right-3 px-3 py-1 rounded-full text-xs font-bold shadow-md
                    {{ $item->stock > 0 ? 'bg-green-600 text-white' : 'bg-red-500 text-white' }}">
                    {{ $item->stock > 0 ? 'Tersedia' : 'Habis' }}
                </span>


                <img src="{{ asset('storage/' . $item->foto) }}"
                    class="w-full h-72 object-cover group-hover:scale-105 transition duration-300">


                <div class="p-4 flex flex-col justify-between">
                    <h3 class="text-lg font-bold text-gray-900 truncate">{{ $item->nama }}</h3>
                    <p class="text-sm text-gray-700 mb-2">Kategori: {{ $item->kategori->nama ?? '-' }}</p>
                    <p class="text-black-200 font-bold text-lg">Rp {{ number_format($item->harga,0,',','.') }}</p>
                    <p class="text-gray-700 text-sm mt-2 flex-grow">{{ Str::limit($item->deskripsi, 80) }}</p>

                 
                    {{-- Keranjang --}}
<div class="mt-4">
    @if($item->stock <= 0)
        <button disabled class="w-full py-2 rounded-xl bg-gray-500 text-white">
            Habis
        </button>
    @else
        <form action="{{ route('user.cart.add') }}" method="POST">
            @csrf
            <input type="hidden" name="produk_id" value="{{ $item->id }}">
            <button
                class="w-10 h-10 flex items-center justify-center rounded-full 
                bg-gradient-to-r from-green-500 to-emerald-500 
                hover:from-orange-500 hover:to-red-500 transition">
                <i class="fa-solid fa-cart-plus text-white text-lg"></i>
            </button>
        </form>
    @endif
</div>

                </div>
            </div>
        @empty
            <p class="text-gray-600 col-span-full">Tidak ada produk tersedia.</p>
        @endforelse
    </div>

</div>
@endsection
