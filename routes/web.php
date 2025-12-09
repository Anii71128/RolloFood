<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProductController;
use App\Models\Product;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

// Halaman default (langsung ke home)
Route::get('/', function () {
    $products = Product::all();
    return view('home', compact('products'));
});

// Halaman Home
Route::get('/home', function () {
    $products = Product::all();
    return view('home', compact('products'));
});

// Halaman Order (ambil data dari session cart)
Route::get('/order', function () {
    $cart = session('cart', []); // ambil keranjang, default kosong
    return view('order', compact('cart'));
})->name('order.index');

// Halaman Testimoni
Route::get('/testimonials', function () {
    return view('testimonials');
});

// Tambah ke keranjang
Route::post('/cart', function (Request $request) {
    $cart = session()->get('cart', []);

    // Pastikan harga satuannya 5000
    $cart[] = [
        'id' => $request->product_id,
        'name' => $request->name,
        'price' => 5000,
        'image' => $request->image,
        'qty' => $request->qty ?? 1
    ];

    session()->put('cart', $cart);

    return response()->json(['message' => 'added']);
});

// Lihat keranjang
Route::get('/cart', function () {
    $cart = session('cart', []);
    return view('cart', compact('cart'));
})->name('cart.index');

// Hapus item dari keranjang
Route::delete('/cart/remove/{index}', function ($index) {
    $cart = session()->get('cart', []);
    unset($cart[$index]);
    session()->put('cart', array_values($cart)); // reset index
    return redirect('/cart');
});

// Update jumlah item di cart
Route::post('/cart/update/{index}', function(Request $request, $index) {
    $cart = session()->get('cart', []);
    if(isset($cart[$index])) {
        $cart[$index]['qty'] = max(1, (int) $request->qty); // minimal 1
        session()->put('cart', $cart);
    }
    return redirect('/cart');
});

// Halaman form contact
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// Produk
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
Route::post('/products', [ProductController::class, 'store'])->name('products.store');
Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');
Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
Route::put('/products/{id}', [ProductController::class, 'update'])->name('products.update');
Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');

// Login & Register
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);
