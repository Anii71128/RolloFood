@extends('layouts.app')

@section('title', 'Daftar Produk')

@section('content')

    <h1 class="text-3xl font-bold mb-6 text-[#4a2e2a]">Menu Produk</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

        @foreach($products as $product)
            <div class="bg-white border border-[#e6d5c3] shadow-lg rounded-2xl overflow-hidden hover:shadow-xl transition">

                <div class="w-full h-56 bg-[#faf7f3]">
                    <img src="{{ asset('storage/' . $product->image) }}" class="w-full h-full object-cover">
                </div>

                <div class="p-5">
                    <h2 class="text-xl font-bold text-[#4a2e2a]">{{ $product->name }}</h2>
                    <p class="text-[#6b4f4f] font-semibold mt-1">Rp {{ number_format($product->price) }}</p>

                    <a href="/products/{{ $product->id }}" class="block text-center bg-[#4a2e2a] text-white py-2 px-4 mt-4 rounded-lg 
                              hover:bg-black transition font-semibold shadow-md">
                        Detail
                    </a>
                </div>

            </div>
        @endforeach

    </div>

@endsection