@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#f4eee8] py-16">
    <div class="max-w-4xl mx-auto bg-white shadow-xl rounded-3xl p-10">

        <h1 class="text-3xl font-bold mb-6 text-[#5c3d2e]">Your Cart</h1>

        @php
            $cart = session('cart', []);
            $total = 0;
        @endphp

        @if (count($cart) === 0)
            <p class="text-[#5c3d2e] text-center py-10 text-lg">Cart masih kosong.</p>
            <div class="text-center mt-6">
                <a href="/home" class="px-6 py-3 bg-[#5c3d2e] text-white rounded-lg hover:bg-black">
                    Kembali ke Home
                </a>
            </div>
        @else
            <div class="space-y-6">

                @foreach ($cart as $index => $item)
                    @php
                        $price = ($item['qty'] ?? 1) * 5000; // harga per item
                        $total += $price;
                    @endphp

                    <div class="flex items-center gap-6 bg-[#fff7ef] p-5 rounded-2xl shadow-sm">
                        <img src="{{ $item['image'] }}" class="w-24 h-24 rounded-xl object-cover">

                        <div class="flex-1">
                            <h3 class="text-xl font-semibold text-[#5c3d2e]">{{ $item['name'] }}</h3>
                            <p class="text-[#7b6a58]">Rp {{ number_format($price, 0, ',', '.') }}</p>

                            {{-- Form jumlah --}}
                            <form action="/cart/update/{{ $index }}" method="POST" class="flex items-center mt-2 gap-2">
                                @csrf
                                <input type="number" name="qty" value="{{ $item['qty'] ?? 1 }}" min="1"
                                       class="w-16 p-1 border rounded-lg text-center">
                                <button type="submit" class="px-3 py-1 bg-[#5c3d2e] text-white rounded-lg hover:bg-black">
                                    Update
                                </button>
                            </form>
                        </div>

                        {{-- Hapus Item --}}
                        <form action="/cart/remove/{{ $index }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="px-4 py-2 bg-[#5c3d2e] text-white rounded-lg hover:bg-black">
                                Hapus
                            </button>
                        </form>
                    </div>

                @endforeach
            </div>

            {{-- Total --}}
            <div class="mt-10 border-t pt-6">
                <h2 class="text-2xl font-bold text-[#5c3d2e]">
                    Total:
                    <span class="text-black">
                        Rp {{ number_format($total, 0, ',', '.') }}
                    </span>
                </h2>
            </div>

            <div class="mt-8 flex justify-between">
                <a href="/home" class="px-6 py-3 bg-[#5c3d2e] text-white rounded-lg hover:bg-black">
                    Kembali Belanja
                </a>

                <a href="/order" class="px-6 py-3 bg-black text-white rounded-lg hover:bg-[#5c3d2e]">
                    Checkout
                </a>
            </div>
        @endif

    </div>
</div>
@endsection
