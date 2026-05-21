<x-layout>
    <div class="mb-3">
        <a href="{{ route('products.show', $product['id']) }}" class="btn btn-secondary">&larr; Batal</a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-warning text-white py-3">
            <h4 class="card-title mb-0">Edit Data Game (ID: #{{ $product['id'] }})</h4>
        </div>
        <div class="card-body p-4">
            
            <form action="{{ route('products.update', $product['id']) }}" method="POST">
                @csrf 

                <div class="mb-3">
                    <label for="name" class="form-label fw-bold">Nama Layanan / Game</label>
                    <input type="text" class="form-control" id="name" name="name" value="{{ $product['name'] }}" required>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label fw-bold">Keterangan / Deskripsi Top Up</label>
                    <textarea class="form-control" id="description" name="description" rows="4" required>{{ $product['description'] }}</textarea>
                </div>

                <div class="mb-3">
                    <label for="price" class="form-label fw-bold">Harga Jual (Rupiah)</label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="number" class="form-control" id="price" name="price" value="{{ $product['price'] }}" min="1" required>
                    </div>
                </div>

                <hr>
                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-warning text-white px-4">Simpan Perubahan</button>
                </div>
            </form>

        </div>
    </div>
</x-layout>