@extends('layouts.app')

@section('content')
    <div class="min-h-screen bg-[#f5efe6] flex items-center justify-center py-16">
        <div class="w-full max-w-md bg-white rounded-3xl shadow-xl p-8">

            <h1 class="text-3xl font-bold text-center mb-6 text-[#4b3f36]">Register</h1>

            @if(session('success'))
                <div class="p-4 bg-green-100 text-green-700 rounded-xl mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="mb-4">
                    <label for="name" class="block font-semibold text-[#4b3f36]">Name</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                        class="w-full mt-2 p-3 border border-[#d7b89c] rounded-xl focus:outline-none focus:ring-2 focus:ring-[#d7b89c] @error('name') border-red-500 @enderror">
                    @error('name')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="email" class="block font-semibold text-[#4b3f36]">Email Address</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required
                        class="w-full mt-2 p-3 border border-[#d7b89c] rounded-xl focus:outline-none focus:ring-2 focus:ring-[#d7b89c] @error('email') border-red-500 @enderror">
                    @error('email')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password" class="block font-semibold text-[#4b3f36]">Password</label>
                    <input id="password" type="password" name="password" required
                        class="w-full mt-2 p-3 border border-[#d7b89c] rounded-xl focus:outline-none focus:ring-2 focus:ring-[#d7b89c] @error('password') border-red-500 @enderror">
                    @error('password')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="password-confirm" class="block font-semibold text-[#4b3f36]">Confirm Password</label>
                    <input id="password-confirm" type="password" name="password_confirmation" required
                        class="w-full mt-2 p-3 border border-[#d7b89c] rounded-xl focus:outline-none focus:ring-2 focus:ring-[#d7b89c]">
                </div>

                <button type="submit"
                    class="w-full py-3 bg-[#4b3f36] text-white font-semibold rounded-xl hover:bg-[#d7b89c] transition">
                    Register
                </button>
            </form>

            <p class="mt-6 text-center text-[#4b3f36]">
                Already have an account?
                <a href="{{ route('login') }}" class="font-semibold hover:text-[#d7b89c] transition">Sign in</a>
            </p>

        </div>
    </div>
@endsection