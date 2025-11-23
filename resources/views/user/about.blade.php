@extends('layouts.user')

@section('content')
<style>
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .fade-in-up {
        animation: fadeInUp .8s ease-out forwards;
    }

    .product-card {
        background: white;
        border-radius: 14px;
        overflow: hidden;
        border: 1px solid #f0f0f0;
        transition: all .25s ease;
    }
    .product-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 8px 30px rgba(0,0,0,0.12);
    }

    .product-img {
        width: 100%;
        height: 250px;
        object-fit: cover;
        background: #f3f4f6;
    }

    .review-card {
        background: white;
        border-radius: 14px;
        padding: 22px;
        border: 1px solid #efefef;
        transition: all .25s ease;
    }
    .review-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 24px rgba(0,0,0,0.12);
    }
</style>

<div class="max-w-7xl mx-auto p-8 fade-in-up">

    {{-- Header --}}
    <h1 class="text-4xl md:text-5xl font-extrabold text-center mb-5 tracking-tight">
        Tentang Website Perpustakaan
    </h1>
    <p class="text-lg text-gray-700 text-center max-w-2xl mx-auto mb-14 leading-relaxed">
        Platform <strong>Perpustakaan Digital</strong> modern yang dirancang untuk memudahkan pencarian dan peminjaman buku.
        Nikmati pengalaman membaca yang lebih praktis dan efisien.
    </p>

    {{-- Buku Pilihan --}}
    <h2 class="text-3xl font-semibold text-center mb-8">📚 Buku Pilihan</h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10">
        @foreach($bukuRandom as $produk)
            <div class="product-card">
                <img src="{{ asset('storage/'.$produk->foto) }}" class="product-img">

                <div class="p-5">
                    <h3 class="text-xl font-semibold">{{ $produk->nama }}</h3>

                    <p class="text-gray-600 mt-2 line-clamp-3">
                        {{ $produk->deskripsi }}
                    </p>

                    <p class="text-xl font-bold mt-4 text-green-700">
                        Rp {{ number_format($produk->harga, 0, ',', '.') }}
                    </p>

                    <div class="flex items-center mt-3 text-yellow-500">
                        @for($i = 0; $i < 5; $i++)
                            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                 class="w-5 h-5" viewBox="0 0 24 24">
                                <path d="M12 .587l3.668 7.431 8.2 1.193-5.934 5.782 1.401 8.178L12 18.897l-7.335 3.857 
                                1.401-8.178L.132 9.211l8.2-1.193z"/>
                            </svg>
                        @endfor
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Review --}}
    <h2 class="text-3xl font-semibold text-center mt-20 mb-10">💬 Apa Kata Mereka?</h2>

    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-10">
        @php
            $reviews = [
                ["nama" => "Rina", "teks" => "Website ini sangat membantu saya mencari referensi kuliah!"],
                ["nama" => "Budi", "teks" => "Koleksinya lengkap dan mudah dipinjam, recommended 👍"],
                ["nama" => "Dewi", "teks" => "UI nya modern dan mudah digunakan!"],
            ];
        @endphp

        @foreach($reviews as $review)
            <div class="review-card">
                <div class="flex items-center mb-3">
                    <div class="w-11 h-11 rounded-full bg-gray-500 text-white flex items-center justify-center font-bold text-lg">
                        {{ substr($review['nama'], 0, 1) }}
                    </div>
                    <p class="ml-3 font-semibold text-gray-800">{{ $review['nama'] }}</p>
                </div>
                <p class="text-gray-600 leading-relaxed">
                    "{{ $review['teks'] }}"
                </p>
            </div>
        @endforeach
    </div>

    {{-- Back Button --}}
    <div class="text-center mt-16">
        <a href="{{ route('user.dashboard') }}" 
        class="inline-flex items-center gap-2 px-6 py-3 bg-white border border-gray-300 text-gray-700 font-semibold rounded-xl shadow-sm hover:bg-gray-100 hover:shadow-md transition duration-200">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M15 19l-7-7 7-7" />
            </svg>
            Kembali ke Beranda
        </a>
    </div>


</div>
@endsection
