<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    // 1. Menampilkan daftar 20 produk Game Online (Metode GET)
    public function index()
    {
        // Kita buat array berisi 20 data riil produk penjualan game online
        $products = [
            ['id' => 1, 'name' => 'Mobile Legends - 86 Diamonds', 'description' => 'Top up instan via ID & Zone. Legal dan resmi.', 'price' => 22000],
            ['id' => 2, 'name' => 'Mobile Legends - 172 Diamonds', 'description' => 'Top up aman untuk beli skin favoritmu. Proses 1 menit.', 'price' => 43000],
            ['id' => 3, 'name' => 'Mobile Legends - Weekly Diamond Pass', 'description' => 'Paket hemat mingguan, total dapat 210 Diamond.', 'price' => 28000],
            ['id' => 4, 'name' => 'Free Fire - 140 Diamonds', 'description' => 'Top up FF termurah via Player ID langsung masuk.', 'price' => 19000],
            ['id' => 5, 'name' => 'Free Fire - 355 Diamonds', 'description' => 'Paket Diamond Free Fire promo terbatas minggu ini.', 'price' => 47000],
            ['id' => 6, 'name' => 'Genshin Impact - 60 Genesis Crystals', 'description' => 'Top up via UID & Server untuk gacha karakter impian.', 'price' => 16500],
            ['id' => 7, 'name' => 'Genshin Impact - Blessing of the Welkin Moon', 'description' => 'Langganan bulanan Genshin Impact harian total 3000 primogems.', 'price' => 79000],
            ['id' => 8, 'name' => 'Steam Wallet Code Rp 45.000', 'description' => 'Voucher saldo Steam Wallet untuk beli game original PC.', 'price' => 49500],
            ['id' => 9, 'name' => 'Steam Wallet Code Rp 90.000', 'description' => 'Kode voucher Steam region Indonesia instan redeem.', 'price' => 98000],
            ['id' => 10, 'name' => 'VALORANT - 375 Points', 'description' => 'Top up Riot Points Valorant via Riot ID terpercaya.', 'price' => 35000],
            ['id' => 11, 'name' => 'VALORANT - 750 Points', 'description' => 'Beli Valorant Points untuk unlock skin senjata premium.', 'price' => 70000],
            ['id' => 12, 'name' => 'PUBG Mobile - 60 Unknown Cash', 'description' => 'Top up UC PUBG Mobile legal via Player ID.', 'price' => 15000],
            ['id' => 13, 'name' => 'PUBG Mobile - 325 Unknown Cash', 'description' => 'Paket UC ekonomis untuk beli Royale Pass terbaru.', 'price' => 72000],
            ['id' => 14, 'name' => 'Roblox - 400 Robux Gift Card', 'description' => 'Voucher digital untuk tambah saldo Robux akun Roblox anak.', 'price' => 79000],
            ['id' => 15, 'name' => 'PlayStation Network Card Rp 100.000', 'description' => 'Voucher isi saldo PSN Store Indonesia (PS4/PS5).', 'price' => 105000],
            ['id' => 16, 'name' => 'Nintendo eShop Card $10 (US)', 'description' => 'Voucher digital Nintendo Switch khusus region United States.', 'price' => 155000],
            ['id' => 17, 'name' => 'EFootball 2026 - 130 Coins', 'description' => 'Top up koin eFootball instan via Konami ID.', 'price' => 16000],
            ['id' => 18, 'name' => 'EA Sports FC Mobile - 520 FC Points', 'description' => 'Meningkatkan skuad impianmu di FC Mobile dengan poin resmi.', 'price' => 69000],
            ['id' => 19, 'name' => 'Minecraft Java & Bedrock Edition PC', 'description' => 'Redeem code original game Minecraft untuk komputer/laptop.', 'price' => 420000],
            ['id' => 20, 'name' => 'Discord Nitro - 1 Bulan (Classic)', 'description' => 'Langganan Discord Nitro khusus untuk klaim emoji dan profil custom.', 'price' => 49000],
        ];

        // Kirim data game riil ini ke halaman list.blade.php
        return view('products.list', compact('products'));
    }

   // 2. Menampilkan formulir tambah produk (Metode GET)
    public function create()
    {
        // Kita suruh Laravel membuka file form.blade.php
        return view('products.form');
    }

    // 3. Memproses penyimpanan produk baru (Metode POST)
    public function store(Request $request)
    {
        // Sesuai permintaan dosen, ketika form disubmit, akan lari ke sini.
        // Kita bikin efek sukses tiruan dulu untuk mendemonstrasikan form berhasil dikirim
        return "<h3>Sukses! Data Game Baru Berhasil Dikirim ke Route products.store (POST)</h3>
                <p>Nama: " . $request->input('name') . "</p>
                <p>Deskripsi: " . $request->input('description') . "</p>
                <p>Harga: Rp " . number_format($request->input('price'), 0, ',', '.') . "</p>
                <br><a href='" . route('products') . "'>&larr; Kembali ke Toko</a>";
    }

    // 4. Menampilkan detail satu produk berdasarkan ID (Metode GET)
    public function show($id)
    {
        // Menyediakan data yang sama agar bisa dicari berdasarkan ID
        $products = [
            1 => ['name' => 'Mobile Legends - 86 Diamonds', 'description' => 'Top up instan via ID & Zone. Legal dan resmi.', 'price' => 22000, 'category' => 'Mobile Game', 'status' => 'Tersedia'],
            2 => ['name' => 'Mobile Legends - 172 Diamonds', 'description' => 'Top up aman untuk beli skin favoritmu. Proses 1 menit.', 'price' => 43000, 'category' => 'Mobile Game', 'status' => 'Tersedia'],
            3 => ['name' => 'Mobile Legends - Weekly Diamond Pass', 'description' => 'Paket hemat mingguan, total dapat 210 Diamond.', 'price' => 28000, 'category' => 'Mobile Game', 'status' => 'Tersedia'],
            4 => ['name' => 'Free Fire - 140 Diamonds', 'description' => 'Top up FF termurah via Player ID langsung masuk.', 'price' => 19000, 'category' => 'Mobile Game', 'status' => 'Tersedia'],
            5 => ['name' => 'Free Fire - 355 Diamonds', 'description' => 'Paket Diamond Free Fire promo terbatas minggu ini.', 'price' => 47000, 'category' => 'Mobile Game', 'status' => 'Tersedia'],
            6 => ['name' => 'Genshin Impact - 60 Genesis Crystals', 'description' => 'Top up via UID & Server untuk gacha karakter impian.', 'price' => 16500, 'category' => 'PC/Mobile Game', 'status' => 'Tersedia'],
            7 => ['name' => 'Genshin Impact - Blessing of the Welkin Moon', 'description' => 'Langganan bulanan Genshin Impact harian total 3000 primogems.', 'price' => 79000, 'category' => 'PC/Mobile Game', 'status' => 'Tersedia'],
            8 => ['name' => 'Steam Wallet Code Rp 45.000', 'description' => 'Voucher saldo Steam Wallet untuk beli game original PC.', 'price' => 49500, 'category' => 'PC Game Voucher', 'status' => 'Tersedia'],
            9 => ['name' => 'Steam Wallet Code Rp 90.000', 'description' => 'Kode voucher Steam region Indonesia instan redeem.', 'price' => 98000, 'category' => 'PC Game Voucher', 'status' => 'Tersedia'],
            10 => ['name' => 'VALORANT - 375 Points', 'description' => 'Top up Riot Points Valorant via Riot ID terpercaya.', 'price' => 35000, 'category' => 'PC Game', 'status' => 'Tersedia'],
            11 => ['name' => 'VALORANT - 750 Points', 'description' => 'Beli Valorant Points untuk unlock skin senjata premium.', 'price' => 70000, 'category' => 'PC Game', 'status' => 'Tersedia'],
            12 => ['name' => 'PUBG Mobile - 60 Unknown Cash', 'description' => 'Top up UC PUBG Mobile legal via Player ID.', 'price' => 15000, 'category' => 'Mobile Game', 'status' => 'Tersedia'],
            13 => ['name' => 'PUBG Mobile - 325 Unknown Cash', 'description' => 'Paket UC ekonomis untuk beli Royale Pass terbaru.', 'price' => 72000, 'category' => 'Mobile Game', 'status' => 'Tersedia'],
            14 => ['name' => 'Roblox - 400 Robux Gift Card', 'description' => 'Voucher digital untuk tambah saldo Robux akun Roblox anak.', 'price' => 79000, 'category' => 'Multiplatform', 'status' => 'Tersedia'],
            15 => ['name' => 'PlayStation Network Card Rp 100.000', 'description' => 'Voucher isi saldo PSN Store Indonesia (PS4/PS5).', 'price' => 105000, 'category' => 'Console Voucher', 'status' => 'Tersedia'],
            16 => ['name' => 'Nintendo eShop Card $10 (US)', 'description' => 'Voucher digital Nintendo Switch khusus region United States.', 'price' => 155000, 'category' => 'Console Voucher', 'status' => 'Tersedia'],
            17 => ['name' => 'EFootball 2026 - 130 Coins', 'description' => 'Top up koin eFootball instan via Konami ID.', 'price' => 16000, 'category' => 'Multiplatform', 'status' => 'Tersedia'],
            18 => ['name' => 'EA Sports FC Mobile - 520 FC Points', 'description' => 'Meningkatkan skuad impianmu di FC Mobile dengan poin resmi.', 'price' => 69000, 'category' => 'Mobile Game', 'status' => 'Tersedia'],
            19 => ['name' => 'Minecraft Java & Bedrock Edition PC', 'description' => 'Redeem code original game Minecraft untuk komputer/laptop.', 'price' => 420000, 'category' => 'PC Game', 'status' => 'Tersedia'],
            20 => ['name' => 'Discord Nitro - 1 Bulan (Classic)', 'description' => 'Langganan Discord Nitro khusus untuk klaim emoji dan profil custom.', 'price' => 49000, 'category' => 'Aplikasi', 'status' => 'Tersedia'],
        ];

        // Cari produk berdasarkan ID yang diklik. Jika tidak ketemu, pasang data kosong.
        $product = isset($products[$id]) ? $products[$id] : null;

        if (!$product) {
            return "Maaf Pak, Produk dengan ID " . $id . " tidak ditemukan.";
        }

        // Tambahkan info ID ke dalam array agar gampang ditampilkan
        $product['id'] = $id;

        // Kirim data produk spesifik ini ke halaman detail
        return view('products.show', compact('product'));
    }

    // 5. Menampilkan formulir edit produk berdasarkan ID (Metode GET)
    public function edit($id)
    {
        // Sediakan data game yang sama untuk dicari
        $products = [
            1 => ['name' => 'Mobile Legends - 86 Diamonds', 'description' => 'Top up instan via ID & Zone. Legal dan resmi.', 'price' => 22000],
            2 => ['name' => 'Mobile Legends - 172 Diamonds', 'description' => 'Top up aman untuk beli skin favoritmu. Proses 1 menit.', 'price' => 43000],
            3 => ['name' => 'Mobile Legends - Weekly Diamond Pass', 'description' => 'Paket hemat mingguan, total dapat 210 Diamond.', 'price' => 28000],
            4 => ['name' => 'Free Fire - 140 Diamonds', 'description' => 'Top up FF termurah via Player ID langsung masuk.', 'price' => 19000],
            5 => ['name' => 'Free Fire - 355 Diamonds', 'description' => 'Paket Diamond Free Fire promo terbatas minggu ini.', 'price' => 47000],
            6 => ['name' => 'Genshin Impact - 60 Genesis Crystals', 'description' => 'Top up via UID & Server untuk gacha karakter impian.', 'price' => 16500],
            7 => ['name' => 'Genshin Impact - Blessing of the Welkin Moon', 'description' => 'Langganan bulanan Genshin Impact harian total 3000 primogems.', 'price' => 79000],
            8 => ['name' => 'Steam Wallet Code Rp 45.000', 'description' => 'Voucher saldo Steam Wallet untuk beli game original PC.', 'price' => 49500],
            9 => ['name' => 'Steam Wallet Code Rp 90.000', 'description' => 'Kode voucher Steam region Indonesia instan redeem.', 'price' => 98000],
            10 => ['name' => 'VALORANT - 375 Points', 'description' => 'Top up Riot Points Valorant via Riot ID terpercaya.', 'price' => 35000],
            11 => ['name' => 'VALORANT - 750 Points', 'description' => 'Beli Valorant Points untuk unlock skin senjata premium.', 'price' => 70000],
            12 => ['name' => 'PUBG Mobile - 60 Unknown Cash', 'description' => 'Top up UC PUBG Mobile legal via Player ID.', 'price' => 15000],
            13 => ['name' => 'PUBG Mobile - 325 Unknown Cash', 'description' => 'Paket UC ekonomis untuk beli Royale Pass terbaru.', 'price' => 72000],
            14 => ['name' => 'Roblox - 400 Robux Gift Card', 'description' => 'Voucher digital untuk tambah saldo Robux akun Roblox anak.', 'price' => 79000],
            15 => ['name' => 'PlayStation Network Card Rp 100.000', 'description' => 'Voucher isi saldo PSN Store Indonesia (PS4/PS5).', 'price' => 105000],
            16 => ['name' => 'Nintendo eShop Card $10 (US)', 'description' => 'Voucher digital Nintendo Switch khusus region United States.', 'price' => 155000],
            17 => ['name' => 'EFootball 2026 - 130 Coins', 'description' => 'Top up koin eFootball instan via Konami ID.', 'price' => 16000],
            18 => ['name' => 'EA Sports FC Mobile - 520 FC Points', 'description' => 'Meningkatkan skuad impianmu di FC Mobile dengan poin resmi.', 'price' => 69000],
            19 => ['name' => 'Minecraft Java & Bedrock Edition PC', 'description' => 'Redeem code original game Minecraft untuk komputer/laptop.', 'price' => 420000],
            20 => ['name' => 'Discord Nitro - 1 Bulan (Classic)', 'description' => 'Langganan Discord Nitro khusus untuk klaim emoji dan profil custom.', 'price' => 49000],
        ];

        $product = isset($products[$id]) ? $products[$id] : null;

        if (!$product) {
            return "Produk tidak ditemukan.";
        }

        $product['id'] = $id;

        // Buka file edit.blade.php sambil melempar data produk yang mau diedit
        return view('products.edit', compact('product'));
    }

    // 6. Memproses perubahan data produk (Metode POST)
    public function update(Request $request, $id)
    {
        // Efek sukses tiruan ketika tombol Simpan Perubahan diklik
        return "<h3>Sukses! Perubahan Data Game ID #" . $id . " Berhasil Dikirim ke Route products.update (POST)</h3>
                <p>Nama Baru: " . $request->input('name') . "</p>
                <p>Deskripsi Baru: " . $request->input('description') . "</p>
                <p>Harga Baru: Rp " . number_format($request->input('price'), 0, ',', '.') . "</p>
                <br><a href='" . route('products') . "'>&larr; Kembali ke Toko</a>";
    }
}