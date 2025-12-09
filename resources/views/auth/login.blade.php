@extends('layouts.app')

@section('content')
    <div class="min-h-screen flex items-center justify-center bg-[#f5efe6] py-16">
        <div class="max-w-md w-full bg-white shadow-xl rounded-3xl p-10 border-2 border-[#d7b89c]">

            <h1 class="text-3xl font-bold text-center mb-6 text-black">Login</h1>

            @if(session('error'))
                <div class="p-4 bg-red-100 text-red-700 rounded-xl mb-4">
                    {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.submit') }}">
                @csrf

                <label class="block font-semibold mt-4 text-black">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                    class="w-full mt-2 p-3 border rounded-xl border-[#d7b89c] focus:ring-[#d7b89c]">

                <label class="block font-semibold mt-4 text-black">Password</label>
                <input type="password" name="password" required
                    class="w-full mt-2 p-3 border rounded-xl border-[#d7b89c] focus:ring-[#d7b89c]">

                <button type="submit"
                    class="mt-6 w-full py-3 bg-[#d7b89c] text-black rounded-xl hover:bg-[#c6a88c] font-semibold transition">
                    Sign In
                </button>
            </form>

            <p class="text-center mt-4 text-sm text-black/70">
                Belum punya akun?
                <a href="{{ route('register') }}" class="text-[#d7b89c] font-semibold hover:text-[#c6a88c]">
                    Register
                </a>
            </p>

        </div>
    </div>
@endsection