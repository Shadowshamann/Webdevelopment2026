<x-layout>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Daftar Produk Toko</h2>
        <a href="{{ route('products.create') }}" class="btn btn-primary">Add new product</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th style="width: 8%">ID</th>
                        <th style="width: 25%">Nama Produk</th>
                        <th style="width: 40%">Deskripsi</th>
                        <th style="width: 15%">Harga</th>
                        <th style="width: 12%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                        <tr>
                            <td>{{ $product['id'] }}</td>
                            <td><strong>{{ $product['name'] }}</strong></td>
                            <td class="text-muted">{{ $product['description'] }}</td>
                            <td>Rp {{ number_format($product['price'], 0, ',', '.') }}</td>
                            <td>
                                <a href="{{ route('products.show', $product['id']) }}" class="btn btn-sm btn-info text-white">Detail</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-layout>