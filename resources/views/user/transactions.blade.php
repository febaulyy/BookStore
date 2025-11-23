@extends('layouts.user')

@section('content')
<div class="min-h-screen bg-gray-100 py-10 px-4">

    <div class="max-w-5xl mx-auto">

        <h1 class="text-4xl font-extrabold text-gray-900 mb-10 text-center">
            Riwayat Transaksi
        </h1>

        @forelse($transaksi as $trx)

        <div class="bg-white rounded-2xl shadow-md mb-6 hover:shadow-xl transition duration-300 overflow-hidden">

            {{-- HEADER --}}
            <div class="px-6 py-4 bg-gray-50 border-b flex flex-col md:flex-row md:items-center md:justify-between">
                
                <div>
                    <p class="text-lg font-bold text-gray-900">Invoice #{{ $trx->id }}</p>
                    <p class="text-sm text-gray-500">{{ $trx->created_at->format('d M Y, H:i') }}</p>
                </div>

                {{-- Status Badge --}}
                <span class="px-4 py-1 text-sm rounded-full font-semibold
                    @if($trx->status === 'pending') bg-yellow-100 text-yellow-700
                    @elseif($trx->status === 'dikirim') bg-blue-100 text-blue-700
                    @elseif($trx->status === 'selesai') bg-green-100 text-green-700
                    @else bg-gray-200 text-gray-600 @endif">
                    {{ ucfirst($trx->status) }}
                </span>
            </div>

            {{-- BODY --}}
            <div class="px-6 py-6 flex flex-col md:flex-row md:justify-between gap-6">

                {{-- KIRI --}}
                <div class="flex-1">

                    <p class="text-gray-600 text-sm">Total Pembayaran</p>
                    <p class="text-3xl font-extrabold text-orange-600 mt-1">
                        Rp {{ number_format($trx->total, 0, ',', '.') }}
                    </p>

                    {{-- Info ringkas --}}
                    <div class="mt-4 p-4 rounded-xl border bg-white shadow-sm text-sm text-gray-600">
                        <p>Transaksi dilakukan pada:</p>
                        <p class="font-semibold text-gray-800 mt-1">
                            {{ $trx->created_at->format('d M Y, H:i') }}
                        </p>
                    </div>
                </div>

                {{-- KANAN TOMBOL --}}
                <div class="flex flex-col gap-3 w-full md:w-40">

                    <a href="{{ route('user.struk', $trx->id) }}"
                        class="inline-flex items-center justify-center bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-lg font-semibold transition w-full">
                        Lihat Struk
                    </a>

                    @if ($trx->status === 'dikirim')
                    <form method="POST" action="{{ route('user.transactions.selesai', $trx->id) }}">
                        @csrf
                        <button type="submit"
                            class="inline-flex items-center justify-center bg-green-600 hover:bg-green-700 text-white py-2 rounded-lg font-semibold transition w-full">
                            Konfirmasi Terima
                        </button>
                    </form>
                    @endif

                </div>

            </div>

        </div>

        @empty

        <div class="text-center py-32">
            <p class="text-gray-600 text-xl">Belum ada transaksi.</p>
        </div>

        @endforelse

    </div>
</div>
@endsection
