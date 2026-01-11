<div class="card mb-4 border-0 shadow-sm rounded-4">
    <div class="card-header bg-gradient text-white py-3 d-flex justify-content-between align-items-center border-0" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
        <div>
            <h5 class="mb-0 fw-bold"><i class="fas fa-box me-2"></i>Daftar Produk</h5>
        </div>
        <button type="button" class="btn btn-light fw-semibold" onclick="openModal()">
            <i class="fas fa-plus me-1"></i> Tambah Produk
        </button>
    </div>
    <div class="card-body p-4">
        <?php if (empty($products)): ?>
            <div class="text-center py-5">
                <div class="bg-light rounded-circle p-4 mb-3 mx-auto" style="width: 100px; height: 100px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-box-open fa-3x text-muted opacity-25"></i>
                </div>
                <h5 class="text-muted">Belum ada produk</h5>
                <p class="text-muted">Tambahkan produk pertama Anda</p>
            </div>
        <?php else: ?>
            <div class="row g-3">
                <?php foreach ($products as $product): ?>
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden" style="transition: all 0.3s ease;">
                            <!-- Image -->
                            <div class="position-relative" style="height: 180px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                <?php if ($product['image']): ?>
                                    <img src="<?= View::asset('img/' . $product['image']) ?>" alt="<?= e($product['name']) ?>" class="w-100 h-100 object-fit-cover">
                                <?php else: ?>
                                    <div class="d-flex align-items-center justify-content-center h-100">
                                        <i class="fas fa-utensils fa-3x" style="color: rgba(255, 255, 255, 0.3);"></i>
                                    </div>
                                <?php endif; ?>
                                
                                <!-- Status Badge -->
                                <div class="position-absolute top-0 end-0 m-2">
                                    <?php if ($product['is_active']): ?>
                                        <span class="badge bg-success shadow-sm"><i class="fas fa-check-circle me-1"></i>Aktif</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger shadow-sm"><i class="fas fa-times-circle me-1"></i>Non-Aktif</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <!-- Content -->
                            <div class="card-body p-3">
                                <h6 class="card-title fw-bold mb-2" style="color: #1f2937;"><?= e($product['name']) ?></h6>
                                <p class="card-text fw-bold mb-3" style="color: #3b82f6; font-size: 18px;">
                                    Rp <?= number_format($product['price'], 0, ',', '.') ?>
                                </p>
                                
                                <!-- Action Buttons -->
                                <div class="d-flex gap-2">
                                    <button class="btn btn-outline-primary btn-sm flex-fill" onclick='editProduct(<?= json_encode($product) ?>)'>
                                        <i class="fas fa-edit me-1"></i>Edit
                                    </button>
                                    <button class="btn btn-outline-danger btn-sm flex-fill" onclick="confirmDelete('<?= View::url('/products/' . $product['id'] . '/delete') ?>')">
                                        <i class="fas fa-trash me-1"></i>Hapus
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-body text-center py-4">
                <div class="bg-danger bg-opacity-10 rounded-circle p-4 mb-3 mx-auto" style="width: 80px; height: 80px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-trash-alt fa-2x text-danger"></i>
                </div>
                <h5 class="fw-bold mb-2" style="color: #1f2937;">Hapus Produk?</h5>
                <p class="text-muted mb-4">Produk yang dihapus tidak dapat dikembalikan.</p>
                <form id="deleteForm" method="POST">
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-light flex-fill py-2 rounded-3" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger flex-fill py-2 rounded-3">
                            <i class="fas fa-trash-alt me-1"></i>Hapus
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15) !important;
}

.image-upload-box {
    width: 100%;
    height: 200px;
    border: 2px dashed #d1d5db;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f9fafb;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.image-upload-box:hover {
    border-color: #667eea;
    background: #f3f4f6;
}

.image-upload-box.has-image {
    border-style: solid;
    border-color: #10b981;
}
</style>

<!-- Product Modal -->
<div class="modal fade" id="productModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pb-2" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <h5 class="modal-title fw-bold text-white" id="modalTitle">Tambah Produk Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form id="productForm" action="<?= View::url('/products') ?>" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?= View::csrf() ?>">
                    
                    <div class="row">
                        <!-- Left Column -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold" style="color: #6b7280; font-size: 13px;">NAMA PRODUK</label>
                                <input type="text" name="name" id="p_name" class="form-control rounded-3" required placeholder="Contoh: Gyoza" style="border: 2px solid #e5e7eb;">
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold" style="color: #6b7280; font-size: 13px;">GAMBAR PRODUK</label>
                                <div class="image-upload-box" id="imageUploadBox" onclick="document.getElementById('imageInput').click()" style="cursor: pointer;">
                                    <input type="file" name="image" id="imageInput" class="d-none" accept="image/*" onchange="previewImage(this)">
                                    <div id="uploadPlaceholder" class="text-center">
                                        <i class="fas fa-cloud-upload-alt fa-3x mb-2" style="color: #9ca3af;"></i>
                                        <p class="mb-1 fw-semibold" style="color: #6b7280;">Upload Foto</p>
                                        <small class="text-muted">JPG, PNG (Max 2MB)</small>
                                    </div>
                                    <img id="imagePreview" class="d-none" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                                </div>
                            </div>

                            <div class="bg-light p-3 rounded-3 border">
                                <div class="form-check form-switch mb-0">
                                    <input type="checkbox" class="form-check-input" name="is_active" value="1" id="p_active" checked style="cursor: pointer;">
                                    <label class="form-check-label fw-medium" for="p_active" style="cursor: pointer;">Produk Aktif (Tampil di Kasir)</label>
                                </div>
                            </div>
                        </div>

                        <!-- Right Column -->
                        <div class="col-md-6">
                            <!-- Variant Toggle -->
                            <div class="mb-3">
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" type="checkbox" id="has_variants" onchange="toggleVariants()">
                                    <label class="form-check-label fw-semibold" for="has_variants" style="color: #6b7280; font-size: 13px;">AKTIFKAN VARIAN?</label>
                                </div>
                                
                                <!-- Single Price Input -->
                                <div id="single-price-section">
                                    <label class="form-label fw-semibold" style="color: #6b7280; font-size: 13px;">HARGA SATUAN</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-2" style="border-color: #e5e7eb;">Rp</span>
                                        <input type="text" name="price" id="p_price" class="form-control border-2" placeholder="0" onkeyup="formatPriceInput(this)" style="border-color: #e5e7eb;">
                                    </div>
                                </div>

                                <!-- Variants Section -->
                                <div id="variants-section" style="display: none;">
                                    <label class="form-label fw-semibold" style="color: #6b7280; font-size: 13px;">DAFTAR VARIAN</label>
                                    <div id="variants-container" class="mb-2" style="max-height: 200px; overflow-y: auto;">
                                        <!-- Variants will be added here -->
                                    </div>
                                    <button type="button" class="btn btn-sm btn-outline-primary w-100 rounded-pill" onclick="addVariantRow()">
                                        <i class="fas fa-plus me-1"></i> Tambah Varian
                                    </button>
                                </div>
                            </div>

                            <!-- Level Toggle -->
                            <div class="mb-3">
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" type="checkbox" id="has_level" onchange="toggleLevel()">
                                    <label class="form-check-label fw-semibold" for="has_level" style="color: #6b7280; font-size: 13px;">AKTIFKAN LEVEL?</label>
                                </div>
                                <div id="level-config" style="display: none;">
                                    <label class="form-label fw-semibold" style="color: #6b7280; font-size: 13px;">MAKSIMAL LEVEL</label>
                                    <input type="number" name="max_level" id="p_max_level" class="form-control rounded-3 border-2" placeholder="Contoh: 5" min="1" style="border-color: #e5e7eb;">
                                    <small class="text-muted d-block mt-1">User bisa memilih level 0 sampai angka ini</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-grid mt-3">
                        <button type="submit" class="btn btn-lg py-3 fw-bold text-white rounded-3" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none;">
                            <i class="fas fa-save me-2"></i>Simpan Produk
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    let productModal;
    let deleteModal;
    const form = document.getElementById('productForm');
    const modalTitle = document.getElementById('modalTitle');
    
    // Fields
    const pName = document.getElementById('p_name');
    const pActive = document.getElementById('p_active');
    const pPrice = document.getElementById('p_price');
    const hasVariants = document.getElementById('has_variants');
    const singlePriceSection = document.getElementById('single-price-section');
    const variantsSection = document.getElementById('variants-section');
    const variantsContainer = document.getElementById('variants-container');

    // Initialize after DOM and Scripts are loaded
    document.addEventListener('DOMContentLoaded', function() {
        if(typeof bootstrap !== 'undefined') {
            productModal = new bootstrap.Modal(document.getElementById('productModal'));
            deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        } else {
            console.error('Bootstrap 5 not loaded');
        }
    });

    function confirmDelete(url) {
        document.getElementById('deleteForm').action = url;
        deleteModal.show();
    }

    function previewImage(input) {
        const uploadBox = document.getElementById('imageUploadBox');
        const placeholder = document.getElementById('uploadPlaceholder');
        const preview = document.getElementById('imagePreview');
        
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.classList.remove('d-none');
                placeholder.classList.add('d-none');
                uploadBox.classList.add('has-image');
            };
            
            reader.readAsDataURL(input.files[0]);
        }
    }

    function toggleVariants() {
        if (hasVariants.checked) {
            singlePriceSection.style.display = 'none';
            variantsSection.style.display = 'block';
            pPrice.value = ''; 
            pPrice.required = false;
            pPrice.disabled = true; // Don't submit this
            
            // Enable variant inputs
            document.querySelectorAll('#variants-container input').forEach(el => el.disabled = false);

            // Auto-add row if empty for better UX
            if (variantsContainer.children.length === 0) {
                addVariantRow();
            }
        } else {
            singlePriceSection.style.display = 'block';
            variantsSection.style.display = 'none';
            pPrice.required = true;
            pPrice.disabled = false;
            
            // Disable variant inputs to prevent submission
            document.querySelectorAll('#variants-container input').forEach(el => el.disabled = true);
        }
    }

    function formatPriceInput(input) {
        // Strip non-numeric chars
        let value = input.value.replace(/\D/g, '');
        
        // Format with dots
        if (value !== '') {
            value = new Intl.NumberFormat('id-ID').format(value);
        }
        
        input.value = value;
    }

    function addVariantRow(name = '', price = '') {
        // Format initial price if exists
        if(price !== '') {
            price = new Intl.NumberFormat('id-ID').format(price);
        }

        const div = document.createElement('div');
        div.className = 'input-group mb-2 variant-row';
        div.innerHTML = `
            <input type="text" name="variant_names[]" class="form-control" placeholder="Nama (cth: Keju)" value="${name}" required>
            <span class="input-group-text bg-light">Rp</span>
            <input type="text" name="variant_prices[]" class="form-control" placeholder="0" value="${price}" required onkeyup="formatPriceInput(this)">
            <button type="button" class="btn btn-outline-danger" onclick="this.parentElement.remove()">
                <i class="fas fa-times"></i>
            </button>
        `;
        variantsContainer.appendChild(div);
    }

    const hasLevel = document.getElementById('has_level');
    const levelConfig = document.getElementById('level-config');
    const pMaxLevel = document.getElementById('p_max_level');

    function toggleLevel() {
        if (hasLevel.checked) {
            levelConfig.style.display = 'block';
            pMaxLevel.required = true;
            pMaxLevel.disabled = false;
        } else {
            levelConfig.style.display = 'none';
            pMaxLevel.required = false;
            pMaxLevel.disabled = true;
            pMaxLevel.value = '';
        }
    }

    function openModal() {
        if(!productModal) {
            if(typeof bootstrap !== 'undefined') {
                productModal = new bootstrap.Modal(document.getElementById('productModal'));
            } else {
                alert('System error: Bootstrap library not ready.');
                return;
            }
        }
        form.action = "<?= View::url('/products') ?>";
        modalTitle.innerText = "Tambah Produk Baru";
        form.reset();
        
        // Default: Single Price
        // Ensure container is empty so no hidden required inputs exist
        variantsContainer.innerHTML = '';
        hasVariants.checked = false;
        toggleVariants();

        // Default: No Level
        hasLevel.checked = false;
        toggleLevel();
        
        pActive.checked = true;
        productModal.show();
    }

    function editProduct(product) {
        if(!productModal) {
             if(typeof bootstrap !== 'undefined') {
                productModal = new bootstrap.Modal(document.getElementById('productModal'));
            } else {
                alert('System error: Bootstrap library not ready.');
                return;
            }
        }
        form.action = "<?= View::url('/products/') ?>" + product.id; 
        modalTitle.innerText = "Edit Produk";
        
        pName.value = product.name;
        pActive.checked = product.is_active == 1;

        // Level Config
        if (product.max_level !== null && product.max_level > 0) {
            hasLevel.checked = true;
            toggleLevel();
            pMaxLevel.value = product.max_level;
        } else {
            hasLevel.checked = false;
            toggleLevel();
        }

        // Clear variants container first
        variantsContainer.innerHTML = '';

        // Check availability of variants
        if (product.variants && product.variants.length > 0) {
            // Check if it's "real" variants or just migrated Standard
            const isStandard = product.variants.length === 1 && product.variants[0].name === 'Standard';
            
            if (!isStandard) {
                hasVariants.checked = true;
                // Add rows first so toggleVariants can enable them (or just call toggle after)
                product.variants.forEach(v => {
                    addVariantRow(v.name, parseInt(v.price));
                });
                toggleVariants();
            } else {
                // It is standard single price
                hasVariants.checked = false;
                toggleVariants();
                pPrice.value = new Intl.NumberFormat('id-ID').format(product.variants[0].price);
            }
        } else {
            // Fallback for old data in products table
            hasVariants.checked = false;
            toggleVariants();
            pPrice.value = new Intl.NumberFormat('id-ID').format(product.price);
        }

        productModal.show();
    }
</script>
