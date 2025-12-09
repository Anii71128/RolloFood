@extends('layouts.app')
@section('title', 'Home')
@section('content')
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- NAVBAR -->
    <nav class="fixed top-0 left-0 w-full bg-black/60 backdrop-blur-sm z-50">
        <div class="max-w-7xl mx-auto flex items-center justify-between py-4 px-6 text-white">

            <!-- Logo -->
            <h1 class="text-2xl font-bold">Rollo</h1>

            <!-- Menu -->
            <ul class="hidden md:flex gap-10 text-lg">
                <li><a href="/" class="hover:text-[#d7b89c] transition">Home</a></li>
                <li><a href="#about" class="hover:text-[#d7b89c] transition">About Us</a></li>
                <li><a href="/products" class="hover:text-[#d7b89c] transition">Products</a></li>
                <li><a href="/order" class="hover:text-[#d7b89c] transition">Order</a></li>
                <li><a href="/contact" class="hover:text-[#d7b89c] transition">Contact Us</a></li>
            </ul>

            <div class="flex items-center gap-5">

                <!-- ICON CART warna putih -->
                <a href="/cart" class="hover:opacity-70 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="white" viewBox="0 0 24 24" width="28" height="28">
                        <path
                            d="M7 4h-2l-1 2h2l3.6 7.59-1.35 2.45C7.52 17.37 8.48 19 10 19h10v-2H10l1.1-2h7.45c.75 0 1.41-.41 1.75-1.03l3.58-6.49A1 1 0 0 0 22 6H6.21l-.94-2z" />
                        <circle cx="10.5" cy="21.5" r="1.5" />
                        <circle cx="17.5" cy="21.5" r="1.5" />
                    </svg>
                </a>

                <!-- Guest: jika belum login -->
                @guest
                    <a href="{{ route('login') }}"
                        class="bg-white text-black px-4 py-2 rounded-lg font-semibold shadow hover:bg-[#d7b89c] transition">
                        Sign In
                    </a>
                @endguest

                <!-- Auth: jika sudah login -->
                @auth
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit"
                            class="bg-white text-black px-4 py-2 rounded-lg font-semibold shadow hover:bg-[#d7b89c] transition">
                            Logout
                        </button>
                    </form>
                @endauth

            </div>
        </div>
    </nav>


    <!-- HERO SECTION FIXED FULLSCREEN -->
    <section class="relative w-full min-h-screen flex items-center overflow-hidden">

        <!-- Video Background -->
        <video autoplay loop muted playsinline class="absolute inset-0 w-full h-full object-cover">
            <source src="/videos/bg.mp4" type="video/mp4">
        </video>

        <!-- Overlay gelap -->
        <div class="absolute inset-0 bg-black/50"></div>

        <!-- TEXT + IMAGE WRAPPER FULL WIDTH -->
        <div class="relative z-10 flex flex-col md:flex-row items-center justify-between w-full px-10">

            <!-- TEXT KIRI TANPA MAX-W -->
            <div class="text-white w-full md:w-1/2">

                <h1 class="text-5xl md:text-7xl font-extrabold leading-tight">
                    Roll of Love
                </h1>

                <p class="mt-6 text-xl md:text-2xl">
                    Tradisi dalam Gulungan Inovasi
                </p>

                <p class="mt-4 md:text-xl max-w-xl">
                    Perpaduan cita rasa klasik Indonesia dan sentuhan kreatif masa kini.
                    Setiap gulungan membawa cerita rasa yang tak terlupakan.
                </p>

                <a href="/products" class="inline-block mt-8 bg-[#d7b89c] text-black px-6 py-3 rounded-lg text-lg font-semibold shadow-lg 
                                       hover:bg-[#c6a88c] transition">
                    Explore Now
                </a>

            </div>

            <!-- GAMBAR KANAN -->
            <div class="hidden md:flex justify-center w-1/2">
                <img src="/images/Hero2.png" class="w-[420px] drop-shadow-2xl" alt="">
            </div>

        </div>

    </section>
    <section class="py-20 bg-white">
        <h2 class="text-4xl font-bold text-center mb-14">Why choose Rollo</h2>

        <div class="container mx-auto px-6 grid grid-cols-1 md:grid-cols-3 gap-10">

            {{-- Card 1 --}}
            <div
                class="bg-white rounded-3xl p-10 shadow-xl transition-all duration-300 hover:bg-black hover:text-white cursor-pointer">
                <div class="text-5xl text-black hover:text-white transition duration-300 mb-6 mx-auto text-center">
                    <i class="fa-solid fa-award"></i>
                </div>

                <h3 class="text-2xl font-bold text-center mb-4">Premium Quality</h3>

                <p class="text-center leading-relaxed">
                    Rollo Dadar Gulung dibuat dari bahan pilihan seperti santan berkualitas, pandan segar, dan gula
                    merah asli. Setiap gulungan diproses dengan standar tinggi untuk menjaga kelembutan kulit dan rasa
                    manis isian yang konsisten.
                </p>
            </div>

            {{-- Card 2 (Tengah) --}}
            <div
                class="bg-white rounded-3xl p-10 shadow-xl transition-all duration-300 hover:bg-black hover:text-white cursor-pointer">
                <div class="text-5xl text-black hover:text-white transition duration-300 mb-6 mx-auto text-center">
                    <i class="fa-solid fa-leaf"></i>
                </div>

                <h3 class="text-2xl font-bold text-center mb-4">100% Pure & Natural</h3>

                <p class="text-center leading-relaxed">
                    Tanpa campuran bahan pengawet maupun pewarna buatan, Rollo Dadar Gulung memakai pandan asli untuk
                    warna dan aroma. Isian kelapa dimasak dengan gula merah murni sehingga menghadirkan rasa yang alami
                    dan autentik.
                </p>
            </div>

            {{-- Card 3 --}}
            <div
                class="bg-white rounded-3xl p-10 shadow-xl transition-all duration-300 hover:bg-black hover:text-white cursor-pointer">
                <div class="text-5xl text-black hover:text-white transition duration-300 mb-6 mx-auto text-center">
                    <i class="fa-solid fa-box"></i>
                </div>

                <h3 class="text-2xl font-bold text-center mb-4">Various Flavor Variants</h3>

                <p class="text-center leading-relaxed">
                    Rollo Dadar Gulung hadir dengan berbagai sentuhan rasa khas Nusantara—mulai dari aroma pandan yang
                    harum hingga isian kelapa manis yang kaya. Setiap varian dibuat untuk memberikan pengalaman rasa
                    yang berbeda dan memanjakan penikmat jajanan tradisional.
                </p>
            </div>

        </div>
    </section>
    <section class="py-16 bg-white">
        <h2 class="text-3xl font-bold text-center">Produk Terbaru</h2>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 max-w-6xl mx-auto mt-10">
            @foreach($products as $p)
                <div class="border rounded-lg shadow p-4 hover:shadow-lg transition">
                    <img src="/images/products/{{ $p->image }}" class="w-full h-40 object-cover rounded">
                    <h3 class="font-bold mt-2">{{ $p->name }}</h3>
                    <p class="text-gray-600">Rp{{ number_format($p->price) }}</p>
                </div>
            @endforeach
        </div>
    </section>
    <section class="py-24 bg-white" id="products">
        <h2 class="text-4xl font-bold text-center mb-14">Our Products</h2>

        <div class="container mx-auto px-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10">

            {{-- Product 1 --}}
            <div
                class="bg-white rounded-3xl shadow-xl overflow-hidden hover:scale-105 transition-transform duration-300 cursor-pointer">
                <img src="/images/prod1.jpg" class="w-full h-64 object-cover" alt="">
                <div class="p-6">
                    <h3 class="text-xl font-semibold mb-2">Oreo Cream Roll</h3>
                    <p class="text-gray-600 mb-4">Dadar gulung lembut berwarna hijau dengan isian krim oreo yang manis dan creamy. Perpaduan kulit pandan dan remahan oreo memberikan sensasi gurih-manis yang unik dan modern. Cocok untuk penggemar rasa cookies & cream.</p>

                    <button onclick="addToCart(1, 'Oreo Cream Roll', 15000, '/images/prod1.jpg')"
                        class="px-5 py-2 bg-black text-white rounded-lg hover:bg-gray-800">
                        Add to Cart
                    </button>
                </div>
            </div>

            {{-- Product 2 --}}
            <div
                class="bg-white rounded-3xl shadow-xl overflow-hidden hover:scale-105 transition-transform duration-300 cursor-pointer">
                <img src="/images/prod2.jpg" class="w-full h-64 object-cover" alt="">
                <div class="p-6">
                    <h3 class="text-xl font-semibold mb-2">Original Kelapa Gula Merah</h3>
                    <p class="text-gray-600 mb-4">Varian klasik dengan isian kelapa parut yang dimasak bersama gula merah asli, menghasilkan rasa manis legit dan aroma khas Nusantara. Kulit dadar yang lembut berpadu sempurna dengan isian tradisional yang kaya cita rasa.</p>

                    <button onclick="addToCart(2, 'Original Kelapa Gula Merah', 15000, '/images/prod2.jpg')"
                        class="px-5 py-2 bg-black text-white rounded-lg hover:bg-gray-800">
                        Add to Cart
                    </button>
                </div>
            </div>

            {{-- Product 3 --}}
            <div
                class="bg-white rounded-3xl shadow-xl overflow-hidden hover:scale-105 transition-transform duration-300 cursor-pointer">
                <img src="/images/prod3.jpg" class="w-full h-64 object-cover" alt="">
                <div class="p-6">
                    <h3 class="text-xl font-semibold mb-2">Strawberry Cream Roll</h3>
                    <p class="text-gray-600 mb-4">Dadar gulung berwarna merah muda yang lembut dengan isian krim stroberi yang segar dan manis. Sentuhan saus stroberi di atasnya membuat rasa semakin menyegarkan dan cocok untuk pecinta dessert fruity.</p>

                    <button onclick="addToCart(3, 'Strawberry Cream Roll', 15000, '/images/prod3.jpg')"
                        class="px-5 py-2 bg-black text-white rounded-lg hover:bg-gray-800">
                        Add to Cart
                    </button>
                </div>
            </div>

            {{-- Product 4 --}}
            <div
                class="bg-white rounded-3xl shadow-xl overflow-hidden hover:scale-105 transition-transform duration-300 cursor-pointer">
                <img src="/images/prod4.jpg" class="w-full h-64 object-cover" alt="">
                <div class="p-6">
                    <h3 class="text-xl font-semibold mb-2">Pandan Milk Roll</h3>
                    <p class="text-gray-600 mb-4">Varian lembut dengan kulit pandan yang harum dan isian krim susu kental manis yang creamy. Kombinasi rasa pandan alami dan susu yang kaya menciptakan sensasi manis segar yang memanjakan lidah.</p>

                    <button onclick="addToCart(4, 'Pandan Milk Roll', 15000, '/images/prod4.jpg')"
                        class="px-5 py-2 bg-black text-white rounded-lg hover:bg-gray-800">
                        Add to Cart
                    </button>
                </div>
            </div>

            {{-- Product 5 --}}
            <div
                class="bg-white rounded-3xl shadow-xl overflow-hidden hover:scale-105 transition-transform duration-300 cursor-pointer">
                <img src="/images/prod5.jpg" class="w-full h-64 object-cover" alt="">
                <div class="p-6">
                    <h3 class="text-xl font-semibold mb-2">Chocolate Lava Roll</h3>
                    <p class="text-gray-600 mb-4">Varian istimewa dengan kulit dadar lembut yang membungkus isian cokelat pekat dan lumer. Rasa cokelat meleleh yang kaya dan gurih memberikan pengalaman premium di setiap gigitan.</p>

                    <button onclick="addToCart(5, 'Chocolate Lava Roll', 15000, '/images/prod5.jpg')"
                        class="px-5 py-2 bg-black text-white rounded-lg hover:bg-gray-800">
                        Add to Cart
                    </button>
                </div>
            </div>

            {{-- Product 6 --}}
            <div
                class="bg-white rounded-3xl shadow-xl overflow-hidden hover:scale-105 transition-transform duration-300 cursor-pointer">
                <img src="/images/prod6.jpg" class="w-full h-64 object-cover" alt="">
                <div class="p-6">
                    <h3 class="text-xl font-semibold mb-2">Matcha Cream Roll</h3>
                    <p class="text-gray-600 mb-4">Varian tradisional yang diperkaya dengan aroma matcha autentik dan isian krim teh hijau yang lembut. Kulit dadar yang halus berpadu dengan rasa teh hijau yang khas dan menenangkan.</p>

                    <button onclick="addToCart(6, 'Matcha Cream Roll', 15000, '/images/prod6.jpg')"
                        class="px-5 py-2 bg-black text-white rounded-lg hover:bg-gray-800">
                        Add to Cart
                    </button>
                </div>
            </div>

        </div>

        <script>
            function addToCart(id, name, price, image) {
                fetch("/cart", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "Accept": "application/json",
                        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        product_id: id,
                        name: name,
                        price: price,
                        image: image
                    })
                })
                    .then(res => res.json())
                    .then(data => {
                        window.location.href = "/cart";
                    });
            }

        </script>

    </section>
    <section id="testimonials">
        <div class="w-full bg-white py-20">

            <h2 class="text-center text-4xl font-bold mb-16">
                What People Say
            </h2>

            <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-10">

                {{-- Card 1 --}}
                <div class="bg-white rounded-3xl shadow-xl p-8">
                    <img src="/images/review1.jpg" class="w-full rounded-2xl mb-6" alt="">
                    <h3 class="text-center text-xl font-bold mb-4">James Anderson</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Rollo benar-benar jadi camilan favorit saya. Teksturnya lembut, isian manis pas,
                        dan rasanya selalu fresh. Sekali coba langsung ketagihan!
                    </p>
                </div>

                {{-- Card 2 --}}
                <div class="bg-white rounded-3xl shadow-xl p-8">
                    <img src="/images/review2.jpg" class="w-full rounded-2xl mb-6" alt="">
                    <h3 class="text-center text-xl font-bold mb-4">David Thompson</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Saya biasanya bukan penggemar camilan manis, tapi Rollo beda.
                        Rasanya ringan, nggak enek, dan cocok banget dimakan kapan saja—bahkan saat perjalanan.
                    </p>
                </div>

                {{-- Card 3 --}}
                <div class="bg-white rounded-3xl shadow-xl p-8">
                    <img src="/images/review3.jpg" class="w-full rounded-2xl mb-6" alt="">
                    <h3 class="text-center text-xl font-bold mb-4">Matthew Harris</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Pesen Rollo buat dicoba, eh malah jadi langganan! Kulitnya halus, aromanya wangi,
                        dan isiannya lembut banget. Perfect buat ngemil sore.
                    </p>
                </div>

            </div>

        </div>
    </section>
    <footer class="bg-[#3C2F2F] text-white py-10 mt-20">
        <div class="container mx-auto px-6 grid grid-cols-1 sm:grid-cols-3 gap-10">

            <!-- BRAND -->
            <div>
                <h2 class="text-2xl font-bold mb-3">ROLLOFood</h2>
                <p class="text-[#D6C7B7]">
                    Rasa autentik dengan kualitas terbaik.
                    Kue roll isi premium khas Nusantara.
                </p>
            </div>

            <!-- NAVIGATION -->
            <div>
                <h3 class="text-xl font-semibold mb-3">Menu</h3>
                <ul class="space-y-2">
                    <li><a href="/" class="hover:text-[#D6C7B7]">Home</a></li>
                    <li><a href="#products" class="hover:text-[#D6C7B7]">Products</a></li>
                    <li><a href="/order" class="hover:text-[#D6C7B7]">Order</a></li>
                    <li><a href="#testimonials" class="hover:text-[#D6C7B7]">Testimonials</a></li>
                </ul>
            </div>

            <!-- CONTACT -->
            <div>
                <h3 class="text-xl font-semibold mb-3">Contact</h3>
                <ul class="space-y-2 text-[#D6C7B7]">
                    <li>📍 Jakarta, Indonesia</li>
                    <li>📞 0812-3456-7890</li>
                    <li>📧 support@rollofood.com</li>
                </ul>
            </div>

        </div>

        <div class="border-t border-[#6F5E53] mt-10 pt-5 text-center text-sm text-[#D6C7B7]">
            © 2025 ROLLOFood — All Rights Reserved.
        </div>
    </footer>

@endsection