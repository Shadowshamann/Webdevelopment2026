<x-layout>
    <div class="mb-3">
        <a href="{{ route('products') }}" class="btn btn-secondary">&larr; Batal dan Kembali</a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white py-3">
            <h4 class="card-title mb-0">Add New Product (Tambah Game Online Baru)</h4>
        </div>
        <div class="card-body p-4">
            
            <form action="{{ route('products.store') }}" method="POST">
                @csrf 

                <div class="mb-3">
                    <label for="name" class="form-label fw-bold">Nama Layanan / Game</label>
                    <input type="text" class="form-control" id="name" name="name" placeholder="Contoh: Mobile Legends - 500 Diamonds" required>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label fw-bold">Keterangan / Deskripsi Top Up</label>
                    <textarea class="form-control" id="description" name="description" rows="4" placeholder="Contoh: Masukkan UID dan Server. Proses 5-15 menit legal otomatis." required></textarea>
                </div>

                <div class="mb-3">
                    <label for="price" class="form-label fw-bold">Harga Jual (Rupiah)</label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="number" class="form-control" id="price" name="price" placeholder="Contoh: 150000" min="1" required>
                    </div>
                </div>

                <hr>
                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-success px-4">Submit / Simpan Produk</button>
                </div>
            </form>

        </div>
    </div>
</x-layout>