@extends('layouts.user')

@section('content')
<div class="min-h-screen bg-gray-100 py-10 px-4">

    <div class="max-w-5xl mx-auto">

        <h1 class="text-3xl font-bold text-gray-800 mb-8">Checkout</h1>

        @if ($items->count() > 0)

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- KIRI: Produk + Form --}}
            <div class="lg:col-span-2 space-y-4">

                {{-- Daftar Produk --}}
                <div class="bg-white shadow rounded-xl p-6">
                    <h2 class="text-xl font-semibold mb-4">Produk dalam Keranjang</h2>

                    <ul class="divide-y">
                        @php $total = 0; @endphp
                        @foreach ($items as $item)
                        <li class="py-4 flex justify-between items-center">
                            <div>
                                <p class="font-medium text-gray-800">{{ $item->produk->nama }}</p>
                                <p class="text-sm text-gray-500">1 item</p>
                            </div>

                            <p class="font-bold text-gray-900">
                                Rp {{ number_format($item->produk->harga, 0, ',', '.') }}
                            </p>
                        </li>
                        @php $total += $item->produk->harga; @endphp
                        @endforeach
                    </ul>
                </div>

                {{-- FORM CHECKOUT --}}
                <form id="checkoutForm" method="POST" action="{{ route('user.checkout.process') }}"
                    class="bg-white shadow rounded-xl p-6 space-y-6">
                    @csrf

                    <h2 class="text-xl font-semibold mb-4">Informasi Pembeli</h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium mb-1">Alamat Pengiriman</label>
                            <textarea name="alamat" rows="3" required
                                class="w-full border-gray-300 rounded-lg p-3 focus:ring-orange-500 focus:border-orange-500"
                                placeholder="Masukkan alamat lengkap"></textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1">Nomor Telepon</label>
                            <input type="text" name="telepon" required pattern="[0-9]{10,15}"
                                class="w-full border-gray-300 rounded-lg p-3 focus:ring-orange-500 focus:border-orange-500"
                                placeholder="081234567890">
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1">Metode Pembayaran</label>
                            <select name="metode_pembayaran" required
                                class="w-full border-gray-300 rounded-lg p-3 focus:ring-orange-500 focus:border-orange-500">
                                <option value="">Pilih metode</option>
                                <option value="OVO">OVO</option>
                                <option value="Dana">Dana</option>
                                <option value="Gopay">Gopay</option>
                                <option value="ShopeePay">ShopeePay</option>
                            </select>
                        </div>

                    </div>

                    <div class="bg-orange-50 p-4 rounded-lg border border-orange-200">
                        <p class="text-sm font-semibold text-gray-800">Transfer ke nomor:</p>
                        <p class="text-xl font-bold text-orange-600 mt-1">0881-0243-7595-1</p>
                        <p class="text-sm text-gray-600">a.n. Admin Toko Buku</p>
                    </div>

                    {{-- Hidden submit agar tetap dalam form --}}
                    <button id="submitCheckout" type="submit" class="hidden"></button>

                </form>
            </div>

            {{-- KANAN: Ringkasan --}}
            <div class="bg-white shadow rounded-xl p-6 h-fit sticky top-24">
                <h3 class="text-xl font-semibold mb-4">Ringkasan Pembayaran</h3>

                <div class="flex justify-between mb-2">
                    <span>Total Harga Barang</span>
                    <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>

                <hr class="my-4">

                <div class="flex justify-between text-lg font-bold text-orange-600">
                    <span>Total Bayar</span>
                    <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>

                {{-- Tombol Kanan (normal tampilan, trigger JS) --}}
                <button id="btnKonfirmasiKanan"
                    class="w-full bg-orange-500 hover:bg-orange-600 text-white font-bold py-3 rounded-lg transition mt-6">
                    Konfirmasi Pesanan
                </button>
            </div>

        </div>

        {{-- JS Trigger submit form kiri --}}
        <script>
            document.getElementById('btnKonfirmasiKanan').onclick = function () {
                document.getElementById('submitCheckout').click();
            }
        </script>

        @else
        <div class="bg-red-200 text-red-800 p-4 rounded-lg text-center font-semibold">
            Keranjang masih kosong.
        </div>
        @endif

    </div>
</div>
@endsection
