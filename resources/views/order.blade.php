@extends('layouts.app')

@section('content')
    {{-- HERO --}}
    <section class="relative h-[40vh] flex items-center justify-center text-white">
        <img src="/images/banner1.jpg" class="absolute inset-0 w-full h-full object-cover opacity-60">
        <div class="relative bg-black/50 px-10 py-8 rounded-2xl text-center max-w-3xl">
            <h1 class="text-4xl font-bold mb-4">Keranjang / Pesanan</h1>
            <p class="text-lg leading-relaxed">
                Cek kembali pesananmu sebelum melanjutkan.
            </p>
        </div>
    </section>

    <section class="py-16 bg-[#f5efe6]">
        <div class="max-w-3xl mx-auto bg-white shadow-xl rounded-3xl p-10">
            <h2 class="text-3xl font-bold mb-6 text-center">Ringkasan Pesanan</h2>

            @php
                $cart = session('cart', []); // ambil dari session
                $total = 0;
                foreach($cart as &$item){
                    $item['price'] = 5000; // harga per item
                    $item['qty'] = $item['qty'] ?? 1; // pastikan qty ada
                    $total += $item['price'] * $item['qty'];
                }
            @endphp

            @if(count($cart) === 0)
                <p class="text-gray-600 text-center py-10 text-lg">Keranjangmu masih kosong.</p>
                <div class="text-center mt-6">
                    <a href="/" class="px-6 py-3 bg-black text-white rounded-lg hover:bg-[#d7b89c] transition">
                        Kembali ke Home
                    </a>
                </div>
            @else
                <div class="space-y-4 mb-6">
                    @foreach($cart as $item)
                        <div class="flex items-center gap-4 bg-[#f3e8de] p-4 rounded-2xl shadow-sm">
                            <img src="{{ $item['image'] }}" class="w-20 h-20 rounded-xl object-cover">
                            <div class="flex-1">
                                <h3 class="text-xl font-semibold">{{ $item['name'] }}</h3>
                                <p class="text-gray-700">Jumlah: {{ $item['qty'] }}</p>
                                <p class="font-bold">Rp {{ number_format($item['price'] * $item['qty'], 0, ',', '.') }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <h3 class="text-2xl font-bold mb-6 text-right">Total: Rp {{ number_format($total, 0, ',', '.') }}</h3>
            @endif
        </div>
    </section>
@endsection
