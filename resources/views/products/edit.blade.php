@extends('layouts.app')

@section('content')

    <h1 class="text-3xl font-bold mb-6 text-center text-[#4a2e2a]">Edit Produk</h1>

    <div class="flex justify-center items-center min-h-screen">
        <div class="bg-white border border-[#e6d5c3] p-6 rounded-2xl shadow-xl max-w-2xl w-full">

            <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data"
                class="space-y-6">

                @csrf
                @method('PUT')

                <!-- NAMA -->
                <div>
                    <label class="font-semibold text-[#4a2e2a]">Nama Produk</label>
                    <input type="text" name="name" value="{{ $product->name }}" class="w-full p-3 rounded-xl border border-[#d6c2b3] bg-[#faf7f3]
                               focus:ring-2 focus:ring-[#c8a98f] focus:border-[#c8a98f] transition mt-1">
                </div>

                <!-- HARGA -->
                <div>
                    <label class="font-semibold text-[#4a2e2a]">Harga</label>
                    <input type="number" name="price" value="{{ $product->price }}" class="w-full p-3 rounded-xl border border-[#d6c2b3] bg-[#faf7f3]
                               focus:ring-2 focus:ring-[#c8a98f] focus:border-[#c8a98f] transition mt-1">
                </div>

                <!-- DESKRIPSI -->
                <div>
                    <label class="font-semibold text-[#4a2e2a]">Deskripsi</label>
                    <textarea name="description" rows="4"
                        class="w-full p-3 rounded-xl border border-[#d6c2b3] bg-[#faf7f3]
                               focus:ring-2 focus:ring-[#c8a98f] focus:border-[#c8a98f] transition mt-1">{{ $product->description }}</textarea>
                </div>

                <!-- GAMBAR LAMA -->
                <div>
                    <label class="font-semibold text-[#4a2e2a] block mb-2">Gambar Lama</label>

                    @if($product->image)
                        <div class="bg-[#faf7f3] border border-[#e6d5c3] p-3 rounded-xl w-fit shadow">
                            <img src="{{ asset('storage/' . $product->image) }}" class="w-40 h-40 object-cover rounded-xl">
                        </div>
                    @else
                        <p class="text-gray-500">Tidak ada gambar.</p>
                    @endif
                </div>

                <!-- UPLOAD GAMBAR BARU -->
                <div>
                    <label class="font-semibold text-[#4a2e2a]">Gambar Baru</label>
                    <input type="file" name="image" class="w-full mt-1 p-2 border border-[#d6c2b3] rounded-xl bg-white
                               file:bg-[#4a2e2a] file:text-white file:px-4 file:py-2 
                               file:rounded-lg file:border-0 cursor-pointer">
                </div>

                <!-- TOMBOL -->
                <div class="flex gap-4 pt-4">

                    <a href="{{ route('products.index') }}" class="bg-[#c8a98f] text-[#4a2e2a] px-5 py-2 rounded-xl
                              hover:bg-[#b89278] transition shadow font-semibold">
                        Kembali
                    </a>

                    <button type="submit" class="bg-[#4a2e2a] text-white px-6 py-2 rounded-xl font-semibold shadow
                               hover:bg-black transition">
                        Update Produk
                    </button>

                </div>

            </form>

        </div>
    </div>

@endsection