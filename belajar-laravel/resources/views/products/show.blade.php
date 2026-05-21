<x-layout>
    <div class="mb-3">
        <a href="{{ route('products') }}" class="btn btn-secondary">&larr; Kembali ke Daftar</a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-info text-white py-3">
            <h4 class="card-title mb-0">Detail Informasi Produk Game</h4>
        </div>
        <div class="card-body p-4">
            <table class="table table-bordered fs-5">
                <tr>
                    <th class="table-light" style="width: 25%;">ID Produk</th>
                    <td><strong>#{{ $product['id'] }}</strong></td>
                </tr>
                <tr>
                    <th class="table-light">Nama Item</th>
                    <td class="text-primary"><strong>{{ $product['name'] }}</strong></td>
                </tr>
                <tr>
                    <th class="table-light">Kategori</th>
                    <td><span class="badge bg-secondary fs-6">{{ $product['category'] }}</span></td>
                </tr>
                <tr>
                    <th class="table-light">Keterangan / Deskripsi</th>
                    <td>{{ $product['description'] }}</td>
                </tr>
                <tr>
                    <th class="table-light">Harga Layanan</th>
                    <td class="text-success fw-bold">Rp {{ number_format($product['price'], 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <th class="table-light">Status Stok</th>
                    <td><span class="badge bg-success fs-6">{{ $product['status'] }}</span></td>
                </tr>
            </table>
        </div>
        <div class="card-footer bg-light d-flex justify-content-end">
            <a href="{{ route('products.edit', $product['id']) }}" class="btn btn-warning text-white">Edit Data Game</a>
        </div>
    </div>
</x-layout>