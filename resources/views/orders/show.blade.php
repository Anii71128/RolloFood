@extends('layouts.app')

@section('content')
    <div class="py-16 bg-[#f5efe6]">
        <div class="max-w-3xl mx-auto bg-white shadow-xl rounded-3xl p-10">

            <h1 class="text-3xl font-bold mb-6 text-center">Rincian Pembayaran</h1>

            <p class="mb-2"><strong>Nama:</strong> {{ $order->name }}</p>
            <p class="mb-2"><strong>Alamat:</strong> {{ $order->address }}</p>
            <p class="mb-2"><strong>Metode Pembayaran:</strong> {{ ucfirst($order->payment_method) }}</p>
            <p class="mb-2"><strong>Total:</strong> Rp {{ number_format($order->total, 0, ',', '.') }}</p>

            <h2 class="text-xl font-semibold mt-6 mb-2">Daftar Pesanan:</h2>
            <ul class="space-y-2">
                @foreach(json_decode($order->items, true) as $item)
                    <li class="flex justify-between bg-[#f3e8de] p-3 rounded-xl shadow-sm">
                        <span>{{ $item['name'] }} x {{ $item['qty'] ?? 1 }}</span>
                        <span>Rp {{ number_format($item['price'] * ($item['qty'] ?? 1), 0, ',', '.') }}</span>
                    </li>
                @endforeach
            </ul>

            <div class="text-center mt-6">
                <a href="/" class="px-6 py-3 bg-black text-white rounded-lg hover:bg-[#d7b89c] transition">
                    Kembali ke Home
                </a>
            </div>
        </div>
    </div>
@endsection