<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-box-open me-1"></i> <?= $product ? 'Edit Produk' : 'Tambah Produk Baru' ?>
            </div>
            <div class="card-body">
                <form action="<?= $product ? View::url('/products/' . $product['id']) : View::url('/products') ?>" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?= View::csrf() ?>">
                    
                    <div class="mb-3">
                        <label class="form-label">Nama Produk <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" value="<?= e($product['name'] ?? '') ?>" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kategori</label>
                            <select name="category" class="form-select">
                                <?php 
                                $categories = ['Main Course', 'Beverage', 'Snack', 'Dessert'];
                                foreach ($categories as $cat): 
                                ?>
                                <option value="<?= $cat ?>" <?= ($product['category'] ?? '') == $cat ? 'selected' : '' ?>><?= $cat ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Harga <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" name="price" class="form-control" value="<?= e($product['price'] ?? '') ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Gambar Produk</label>
                        <?php if (!empty($product['image'])): ?>
                            <div class="mb-2">
                                <img src="<?= View::asset('img/' . $product['image']) ?>" alt="Current Image" class="img-thumbnail" style="height: 100px;">
                                <p class="text-muted small">Biarkan kosong jika tidak ingin mengubah gambar</p>
                            </div>
                        <?php endif; ?>
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" name="is_active" value="1" id="isActive" <?= !isset($product) || $product['is_active'] ? 'checked' : '' ?>>
                        <label class="form-check-label" for="isActive">Produk Aktif (Tampil di POS)</label>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="<?= View::url('/products') ?>" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-primary">Simpan Produk</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
