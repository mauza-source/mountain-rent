<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // Memakai Facade DB sesuai gaya kodingan lu

class CartController extends Controller
{
    /**
     * Menampilkan Halaman List Keranjang
     */
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('cart', compact('cart'));
    }

    /**
     * Menambahkan Produk ke Session Keranjang
     */
    public function add($id)
    {
        // Ambil data produk pakai DB::table sesuai database lu
        $product = DB::table('products')->where('id', $id)->first();

        if (!$product) {
            return redirect()->back()->with('error', 'Alat camping tidak ditemukan!');
        }

        $cart = session()->get('cart', []);

        // Jika barang sudah ada, tambah jumlahnya
        if(isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            // Jika belum ada, buat data baru di session
            $cart[$id] = [
                "name" => $product->nama_alat,
                "quantity" => 1,
                "price" => $product->harga_sewa,
                "image" => $product->gambar ?? null
            ];
        }

        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Alat camp berhasil dimasukkan ke keranjang!');
    }

    /**
     * Menghapus Produk dari Session Keranjang
     */
    public function remove($id)
    {
        $cart = session()->get('cart', []);

        if(isset($cart[$id])) {
            unset($cart[$id]); // Hapus item berdasarkan ID
            session()->put('cart', $cart); // Update session
        }

        return redirect()->back()->with('success', 'Alat camping berhasil dihapus dari list!');
    }
}