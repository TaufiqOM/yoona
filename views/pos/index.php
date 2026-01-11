<div class="row h-100 g-4">
    <!-- Left Side: Products -->
    <div class="col-lg-8 col-md-7 d-flex flex-column h-100">
        
        <!-- Search & Filter Header -->
        <div class="mb-4">
            <div class="position-relative">
                <i class="fas fa-search position-absolute" style="left: 20px; top: 50%; transform: translateY(-50%); color: #9ca3af;"></i>
                <input type="text" id="search-input" class="form-control border-2 ps-5 py-3 rounded-4 shadow-sm" 
                       placeholder="Cari menu..." 
                       style="border-color: #e5e7eb; font-size: 15px;">
            </div>
        </div>

        <!-- Product Grid -->
        <div class="flex-grow-1 overflow-auto pe-2">
            <div class="row g-3" id="product-grid">
                <?php foreach ($products as $product): 
                    $variants = $product['variants'] ?? [];
                    $minPrice = !empty($variants) ? min(array_column($variants, 'price')) : $product['price'];
                    $maxPrice = !empty($variants) ? max(array_column($variants, 'price')) : $product['price'];
                    
                    if ($minPrice == $maxPrice) {
                        $priceDisplay = 'Rp ' . number_format($minPrice, 0, ',', '.');
                    } else {
                        $priceDisplay = 'Rp ' . number_format($minPrice, 0, ',', '.') . '+';
                    }
                    
                    $variantsJson = htmlspecialchars(json_encode($variants), ENT_QUOTES, 'UTF-8');
                    $maxLevel = $product['max_level'] ?? 0;
                ?>
                <div class="col-xl-3 col-lg-4 col-sm-6 product-item" data-name="<?= strtolower($product['name']) ?>">
                    <div class="card product-card h-100 border-0 rounded-4 shadow-sm overflow-hidden" 
                         onclick="handleCardClick(this)"
                         data-id="<?= $product['id'] ?>"
                         data-name="<?= e($product['name']) ?>"
                         data-variants='<?= $variantsJson ?>'
                         data-max-level="<?= $maxLevel ?>"
                         style="cursor: pointer; transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);">
                        
                        <!-- Image Container with Gradient Overlay -->
                        <div class="position-relative" style="height: 160px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); overflow: hidden;">
                            <?php if (!empty($product['image'])): ?>
                                <img src="<?= View::asset('img/' . $product['image']) ?>" 
                                     alt="<?= e($product['name']) ?>" 
                                     class="w-100 h-100 object-fit-cover"
                                     style="transition: transform 0.4s ease;">
                            <?php else: ?>
                                <div class="d-flex align-items-center justify-content-center h-100">
                                    <i class="fas fa-utensils" style="font-size: 4rem; color: rgba(255, 255, 255, 0.3);"></i>
                                </div>
                            <?php endif; ?>
                            
                            <!-- Price Badge -->
                            <div class="position-absolute bottom-0 start-0 m-3">
                                <span class="badge px-3 py-2 rounded-pill shadow-sm" 
                                      style="background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px); color: #3b82f6; font-size: 13px; font-weight: 600;">
                                    <?= $priceDisplay ?>
                                </span>
                            </div>
                            
                            <?php if ($maxLevel > 0): ?>
                                <div class="position-absolute top-0 end-0 m-3">
                                    <span class="badge bg-danger px-2 py-1 rounded-pill shadow-sm" style="font-size: 10px;">
                                        <i class="fas fa-fire me-1"></i>Pedas
                                    </span>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Card Body -->
                        <div class="card-body p-3 d-flex flex-column">
                            <h6 class="card-title mb-2 fw-bold text-truncate" style="color: #1f2937; font-size: 15px; line-height: 1.4;">
                                <?= $product['name'] ?>
                            </h6>
                            
                            <?php 
                            $hasMultipleVariants = count($variants) > 1 || (count($variants) === 1 && $variants[0]['name'] !== 'Standard');
                            if ($hasMultipleVariants): 
                            ?>
                                <div class="mt-auto">
                                    <small class="text-muted d-flex align-items-center gap-1" style="font-size: 11px;">
                                        <i class="fas fa-layer-group"></i>
                                        <?= count($variants) ?> Varian
                                    </small>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div id="no-results" class="text-center text-muted py-5 d-none">
                <i class="fas fa-search fa-3x mb-3 opacity-25"></i>
                <p>Tidak ada menu yang ditemukan</p>
            </div>
        </div>
    </div>

    <!-- Right Side: Cart Panel -->
    <div class="col-lg-4 col-md-5">
        <div id="cart-panel" class="bg-white rounded-4 shadow-lg d-flex flex-column h-100">
            <!-- Cart Header -->
            <div class="p-4 border-bottom">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold m-0 d-flex align-items-center gap-2" style="color: #1f2937;">
                        <i class="fas fa-shopping-cart" style="color: #3b82f6;"></i>
                        Pesanan
                    </h5>
                    <button class="btn btn-sm text-danger p-2" onclick="clearCart()" title="Hapus Semua" style="background: none; border: none;">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </div>
            </div>
            
            <!-- Cart Items -->
            <div id="cart-items" class="p-4 overflow-auto" style="height: 400px; min-height: 400px; max-height: 400px;">
                <div class="text-center text-muted mt-5 d-flex flex-column align-items-center" id="empty-cart">
                    <div class="bg-light rounded-circle p-4 mb-3" style="width: 80px; height: 80px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-shopping-cart fa-2x opacity-25" style="color: #9ca3af;"></i>
                    </div>
                    <p class="mb-1 fw-semibold" style="color: #6b7280;">Keranjang Kosong</p>
                    <small style="color: #9ca3af;">Pilih menu untuk mulai</small>
                </div>
            </div>

            <!-- Cart Footer -->
            <div class="p-4 border-top bg-light rounded-bottom-4 mt-auto">
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-2" style="color: #6b7280; font-size: 13px;">
                        <span id="cart-summary">0 Produk, 0 Item</span>
                        <span id="subtotal-amount">Rp 0</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-bold" style="font-size: 18px; color: #1f2937;">Total</span>
                        <span class="fw-bold" id="total-amount" style="font-size: 22px; color: #3b82f6;">Rp 0</span>
                    </div>
                </div>
                <button class="btn btn-primary w-100 py-3 rounded-4 fw-bold shadow-sm d-flex align-items-center justify-content-center gap-2" 
                        onclick="showCheckoutModal()" 
                        id="btn-checkout" 
                        disabled
                        style="font-size: 15px; background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); border: none;">
                    <i class="fas fa-credit-card"></i>
                    Bayar & Cetak
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Variant Modal -->
<div class="modal fade" id="variantModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pb-2">
                <h5 class="modal-title fw-bold" id="variantModalTitle" style="color: #1f2937;"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body px-4 pb-4">
                <div id="variant-content"></div>
                <button class="btn btn-success w-100 py-3 rounded-4 fw-bold mt-4 shadow-sm" 
                        id="add-to-cart-btn"
                        style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); border: none;">
                    Tambah ke Pesanan
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Clear Cart Confirmation Modal -->
<div class="modal fade" id="clearCartModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-body text-center py-4">
                <div class="bg-danger bg-opacity-10 rounded-circle p-4 mb-3 mx-auto" style="width: 80px; height: 80px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-trash-alt fa-2x text-danger"></i>
                </div>
                <h5 class="fw-bold mb-2" style="color: #1f2937;">Hapus Semua Item?</h5>
                <p class="text-muted mb-4">Semua item di keranjang akan dihapus. Tindakan ini tidak dapat dibatalkan.</p>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-light flex-fill py-2 rounded-3" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-danger flex-fill py-2 rounded-3" onclick="confirmClearCart()">
                        <i class="fas fa-trash-alt me-1"></i>Hapus
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Success Modal -->
<div class="modal fade" id="successModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-body text-center py-5">
                <!-- Animated Checkmark -->
                <div class="success-checkmark mb-3">
                    <div class="check-icon">
                        <span class="icon-line line-tip"></span>
                        <span class="icon-line line-long"></span>
                        <div class="icon-circle"></div>
                        <div class="icon-fix"></div>
                    </div>
                </div>
                <h4 class="fw-bold mb-2 text-success">Transaksi Berhasil!</h4>
                <p class="text-muted mb-0">Pembayaran telah diproses</p>
            </div>
        </div>
    </div>
</div>

<!-- Insufficient Payment Warning Modal -->
<div class="modal fade" id="warningModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-body text-center py-4">
                <div class="bg-warning bg-opacity-10 rounded-circle p-4 mb-3 mx-auto" style="width: 80px; height: 80px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-exclamation-triangle fa-2x text-warning"></i>
                </div>
                <h5 class="fw-bold mb-2" style="color: #1f2937;">Uang Kurang!</h5>
                <p class="text-muted mb-4">Jumlah pembayaran kurang dari total yang harus dibayar.</p>
                <button type="button" class="btn btn-warning w-100 py-2 rounded-3" data-bs-dismiss="modal">OK</button>
            </div>
        </div>
    </div>
</div>

<!-- Checkout Modal -->
<div class="modal fade" id="checkoutModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pb-2">
                <h5 class="modal-title fw-bold" style="color: #1f2937;">Konfirmasi Pembayaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body py-3">
                <div class="bg-light rounded-circle p-3 mb-3 mx-auto" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-credit-card fa-lg" style="color: #3b82f6;"></i>
                </div>
                <div class="text-center mb-3">
                    <p class="text-muted mb-1" style="font-size: 13px;">Total Pembayaran</p>
                    <h2 class="fw-bold mb-0" id="modal-total-amount" style="color: #1f2937; font-size: 28px;">Rp 0</h2>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-semibold mb-2" style="color: #6b7280; font-size: 12px;">NAMA PELANGGAN</label>
                    <input type="text" id="customer-name" class="form-control form-control-sm rounded-3" 
                           placeholder="Nama pelanggan (opsional)" 
                           style="border: 2px solid #e5e7eb;">
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-semibold mb-2" style="color: #6b7280; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px;">Metode Pembayaran</label>
                    <div class="row g-2">
                        <div class="col-6">
                            <button class="btn btn-outline-primary w-100 py-2 rounded-3 active payment-method" data-method="cash" onclick="selectPaymentMethod('cash')" style="border-width: 2px; font-size: 14px;">
                                <i class="fas fa-money-bill-wave me-1"></i>Cash
                            </button>
                        </div>
                        <div class="col-6">
                            <button class="btn btn-outline-primary w-100 py-2 rounded-3 payment-method" data-method="qris" onclick="selectPaymentMethod('qris')" style="border-width: 2px; font-size: 14px;">
                                <i class="fas fa-qrcode me-1"></i>QRIS
                            </button>
                        </div>
                    </div>
                </div>

                <div id="cash-payment-section" class="mb-2">
                    <label class="form-label fw-semibold mb-2" style="color: #6b7280; font-size: 12px;">JUMLAH BAYAR</label>
                    
                    <!-- Quick Amount Buttons -->
                    <div class="d-flex gap-2 mb-2 flex-wrap">
                        <button class="btn btn-outline-secondary btn-sm px-2 py-1 rounded-pill" onclick="setPaymentAmount('exact')" style="font-size: 11px;">Pas</button>
                        <button class="btn btn-outline-secondary btn-sm px-2 py-1 rounded-pill" onclick="addPaymentAmount(50000)" style="font-size: 11px;">+50K</button>
                        <button class="btn btn-outline-secondary btn-sm px-2 py-1 rounded-pill" onclick="addPaymentAmount(100000)" style="font-size: 11px;">+100K</button>
                    </div>
                    
                    <!-- Input Field -->
                    <input type="text" id="payment-amount" class="form-control rounded-3 text-end fw-bold mb-2" 
                           placeholder="0" 
                           oninput="calculateChange()"
                           style="font-size: 20px; border: 2px solid #e5e7eb;">
                    
                    <!-- Reserved Space for Change Display (Fixed Height to Prevent Shifts) -->
                    <div style="height: 50px;">
                        <div id="change-display" class="d-none">
                            <div class="p-2 rounded-3 shadow-sm" style="background: #f0fdf4; border: 2px solid #10b981;">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="fw-semibold" style="color: #065f46; font-size: 13px;">Kembalian</span>
                                    <span class="fw-bold fs-5" id="change-amount" style="color: #10b981;">Rp 0</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0 gap-2">
                <button type="button" class="btn btn-light py-2 px-3 rounded-3 fw-semibold" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-success py-2 px-4 rounded-3 fw-bold shadow-sm" onclick="processCheckout()" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); border: none;">Konfirmasi</button>
            </div>
        </div>
    </div>
</div>

<style>
.product-card:hover {
    transform: translateY(-8px) scale(1.02);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15) !important;
}

.product-card:hover img {
    transform: scale(1.1);
}

.product-card:active {
    transform: translateY(-4px) scale(1.01);
}

.cart-item {
    background: #f9fafb;
    border-radius: 12px;
    padding: 12px;
    margin-bottom: 10px;
    transition: all 0.2s ease;
}

.cart-item:hover {
    background: #f3f4f6;
}

.badge-variant {
    background: #dbeafe;
    color: #1e40af;
    padding: 2px 8px;
    border-radius: 9999px;
    font-size: 11px;
    font-weight: 600;
}

.badge-level {
    background: #fee2e2;
    color: #991b1b;
    padding: 2px 8px;
    border-radius: 9999px;
    font-size: 11px;
    font-weight: 600;
}

.qty-control {
    background: white;
    border-radius: 8px;
    padding: 6px 10px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    border: 1px solid #e5e7eb;
}

.qty-input {
    appearance: textfield;
    -moz-appearance: textfield;
}

.qty-input::-webkit-outer-spin-button,
.qty-input::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
}

.qty-input:focus {
    outline: none;
    background: #f9fafb !important;
}

.qty-btn {
    width: 24px;
    height: 24px;
    border-radius: 6px;
    border: none;
    background: #f3f4f6;
    color: #6b7280;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s ease;
}

.qty-btn:hover {
    background: #e5e7eb;
    color: #1f2937;
}

.variant-option {
    padding: 12px;
    border: 2px solid #e5e7eb;
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.2s ease;
    text-align: center;
}

.variant-option:hover {
    border-color: #cbd5e1;
}

.variant-option.active {
    border-color: #3b82f6;
    background: #eff6ff;
    color: #1e40af;
}

.level-btn {
    aspect-ratio: 1;
    border: none;
    border-radius: 8px;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.2s ease;
    background: #f3f4f6;
    color: #6b7280;
}

.level-btn:hover {
    background: #e5e7eb;
}

.level-btn.active {
    background: #ef4444;
    color: white;
    transform: scale(1.05);
    box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
}

.payment-method {
    font-weight: 600;
    transition: all 0.2s ease;
}

.payment-method.active {
    background: #3b82f6;
    color: white;
    border-color: #3b82f6;
}

#search-input:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

/* Success Checkmark Animation */
.success-checkmark {
    width: 80px;
    height: 80px;
    margin: 0 auto;
}

.success-checkmark .check-icon {
    width: 80px;
    height: 80px;
    position: relative;
    border-radius: 50%;
    box-sizing: content-box;
    border: 4px solid #10b981;
}

.success-checkmark .check-icon::before {
    top: 3px;
    left: -2px;
    width: 30px;
    transform-origin: 100% 50%;
    border-radius: 100px 0 0 100px;
}

.success-checkmark .check-icon::after {
    top: 0;
    left: 30px;
    width: 60px;
    transform-origin: 0 50%;
    border-radius: 0 100px 100px 0;
    animation: rotate-circle 4.25s ease-in;
}

.success-checkmark .check-icon::before,
.success-checkmark .check-icon::after {
    content: '';
    height: 100px;
    position: absolute;
    background: #FFFFFF;
    transform: rotate(-45deg);
}

.success-checkmark .icon-line {
    height: 5px;
    background-color: #10b981;
    display: block;
    border-radius: 2px;
    position: absolute;
    z-index: 10;
}

.success-checkmark .icon-line.line-tip {
    top: 46px;
    left: 14px;
    width: 25px;
    transform: rotate(45deg);
    animation: icon-line-tip 0.75s;
}

.success-checkmark .icon-line.line-long {
    top: 38px;
    right: 8px;
    width: 47px;
    transform: rotate(-45deg);
    animation: icon-line-long 0.75s;
}

.success-checkmark .icon-circle {
    top: -4px;
    left: -4px;
    z-index: 10;
    width: 80px;
    height: 80px;
    border-radius: 50%;
    position: absolute;
    box-sizing: content-box;
    border: 4px solid rgba(16, 185, 129, 0.5);
}

.success-checkmark .icon-fix {
    top: 8px;
    width: 5px;
    left: 26px;
    z-index: 1;
    height: 85px;
    position: absolute;
    transform: rotate(-45deg);
    background-color: #FFFFFF;
}

@keyframes rotate-circle {
    0% {
        transform: rotate(-45deg);
    }
    5% {
        transform: rotate(-45deg);
    }
    12% {
        transform: rotate(-405deg);
    }
    100% {
        transform: rotate(-405deg);
    }
}

@keyframes icon-line-tip {
    0% {
        width: 0;
        left: 1px;
        top: 19px;
    }
    54% {
        width: 0;
        left: 1px;
        top: 19px;
    }
    70% {
        width: 50px;
        left: -8px;
        top: 37px;
    }
    84% {
        width: 17px;
        left: 21px;
        top: 48px;
    }
    100% {
        width: 25px;
        left: 14px;
        top: 45px;
    }
}

@keyframes icon-line-long {
    0% {
        width: 0;
        right: 46px;
        top: 54px;
    }
    65% {
        width: 0;
        right: 46px;
        top: 54px;
    }
    84% {
        width: 55px;
        right: 0px;
        top: 35px;
    }
    100% {
        width: 47px;
        right: 8px;
        top: 38px;
    }
}

</style>

<script>
let cart = [];
let variantModal;
let checkoutModal;
let clearCartModal;
let successModal;
let warningModal;
let selectedVariant = null;
let selectedLevel = 0;
let currentProduct = null;

document.addEventListener('DOMContentLoaded', function() {
    if(typeof bootstrap !== 'undefined') {
        variantModal = new bootstrap.Modal(document.getElementById('variantModal'));
        checkoutModal = new bootstrap.Modal(document.getElementById('checkoutModal'));
        clearCartModal = new bootstrap.Modal(document.getElementById('clearCartModal'));
        successModal = new bootstrap.Modal(document.getElementById('successModal'));
        warningModal = new bootstrap.Modal(document.getElementById('warningModal'));
    }

    // Payment method selection
    document.querySelectorAll('.payment-method').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.payment-method').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
        });
    });
    
    // Load cart from localStorage
    const savedCart = localStorage.getItem('pos_cart');
    if (savedCart) {
        try {
            cart = JSON.parse(savedCart);
            renderCart();
        } catch (e) {
            console.error('Failed to load cart from localStorage', e);
        }
    }
});

// Search Functionality
document.getElementById('search-input')?.addEventListener('keyup', function(e) {
    const term = e.target.value.toLowerCase();
    const items = document.querySelectorAll('.product-item');
    let hasResults = false;

    items.forEach(item => {
        const name = item.dataset.name;
        if (name.includes(term)) {
            item.classList.remove('d-none');
            hasResults = true;
        } else {
            item.classList.add('d-none');
        }
    });

    document.getElementById('no-results').classList.toggle('d-none', hasResults);
});

function handleCardClick(element) {
    const id = element.dataset.id;
    const name = element.dataset.name;
    let variants = [];
    try {
        variants = JSON.parse(element.dataset.variants);
    } catch (e) {
        console.error("Invalid variants JSON", e);
        return;
    }
    const maxLevel = parseInt(element.dataset.maxLevel || 0);

    handleProductClick(id, name, variants, maxLevel);
}

function handleProductClick(id, name, variants, maxLevel) {
    const hasTrueVariants = variants.length > 1 || (variants.length === 1 && variants[0].name !== 'Standard');
    
    if (hasTrueVariants || maxLevel > 0) {
        showVariantSelection(id, name, variants, maxLevel);
    } else {
        addToCart(id, name, variants[0].id, variants[0].name, variants[0].price, 0);
    }
}

function showVariantSelection(id, name, variants, maxLevel) {
    currentProduct = { id, name };
    selectedVariant = variants[0];
    selectedLevel = 0;
    
    document.getElementById('variantModalTitle').innerText = name;
    
    const hasTrueVariants = variants.length > 1 || (variants.length === 1 && variants[0].name !== 'Standard');
    
    let html = '';
    
    // Variants Section
    if (hasTrueVariants) {
        html += '<div class="mb-4">';
        html += '<label class="form-label fw-semibold mb-3" style="color: #6b7280; font-size: 13px;">Pilih Varian</label>';
        html += '<div class="row g-2">';
        
        variants.forEach((v, index) => {
            html += `
                <div class="col-6">
                    <div class="variant-option ${index === 0 ? 'active' : ''}" onclick="selectVariant(this, ${v.id}, '${v.name}', ${v.price})">
                        <div class="fw-semibold" style="font-size: 14px;">${v.name}</div>
                        <div class="text-muted" style="font-size: 12px;">Rp ${v.price.toLocaleString('id-ID')}</div>
                    </div>
                </div>
            `;
        });
        
        html += '</div></div>';
    }
    
    // Level Section
    if (maxLevel > 0) {
        html += '<div>';
        html += '<label class="form-label fw-semibold mb-3" style="color: #6b7280; font-size: 13px;">Level Pedas/Manis</label>';
        html += '<div class="row g-2">';
        
        for (let i = 0; i <= maxLevel; i++) {
            const colClass = maxLevel <= 5 ? 'col-2' : 'col-2';
            html += `
                <div class="${colClass}">
                    <button class="level-btn w-100 ${i === 0 ? 'active' : ''}" onclick="selectLevel(this, ${i})">${i}</button>
                </div>
            `;
        }
        
        html += '</div></div>';
    }
    
    document.getElementById('variant-content').innerHTML = html;
    
    document.getElementById('add-to-cart-btn').onclick = function() {
        addToCart(currentProduct.id, currentProduct.name, selectedVariant.id, selectedVariant.name, selectedVariant.price, selectedLevel);
        variantModal.hide();
    };
    
    variantModal.show();
}

function selectVariant(element, id, name, price) {
    document.querySelectorAll('.variant-option').forEach(el => el.classList.remove('active'));
    element.classList.add('active');
    selectedVariant = { id, name, price };
}

function selectLevel(element, level) {
    document.querySelectorAll('.level-btn').forEach(el => el.classList.remove('active'));
    element.classList.add('active');
    selectedLevel = level;
}

function editCartItem(uniqueId) {
    const item = cart.find(i => i.uniqueId === uniqueId);
    if (!item) return;
    
    // Get all variants for this product
    const productCard = document.querySelector(`[data-id="${item.id}"]`);
    if (!productCard) return;
    
    let variants = [];
    try {
        variants = JSON.parse(productCard.dataset.variants);
    } catch (e) {
        console.error("Invalid variants JSON", e);
        return;
    }
    const maxLevel = parseInt(productCard.dataset.maxLevel || 0);
    
    // Store the item being edited
    window.editingCartItem = uniqueId;
    
    // Set current selections
    selectedVariant = variants.find(v => v.id == item.variant_id) || variants[0];
    selectedLevel = item.level;
    
    // Show selection modal
    currentProduct = { id: item.id, name: item.name };
    document.getElementById('variantModalTitle').innerText = item.name + ' (Edit)';
    
    const hasTrueVariants = variants.length > 1 || (variants.length === 1 && variants[0].name !== 'Standard');
    
    let html = '';
    
    // Variants Section
    if (hasTrueVariants) {
        html += '<div class="mb-4">';
        html += '<label class="form-label fw-semibold mb-3" style="color: #6b7280; font-size: 13px;">Pilih Varian</label>';
        html += '<div class="row g-2">';
        
        variants.forEach((v) => {
            const isActive = v.id == item.variant_id;
            html += `
                <div class="col-6">
                    <div class="variant-option ${isActive ? 'active' : ''}" onclick="selectVariant(this, ${v.id}, '${v.name}', ${v.price})">
                        <div class="fw-semibold" style="font-size: 14px;">${v.name}</div>
                        <div class="text-muted" style="font-size: 12px;">Rp ${v.price.toLocaleString('id-ID')}</div>
                    </div>
                </div>
            `;
        });
        
        html += '</div></div>';
    }
    
    // Level Section
    if (maxLevel > 0) {
        html += '<div>';
        html += '<label class="form-label fw-semibold mb-3" style="color: #6b7280; font-size: 13px;">Level Pedas/Manis</label>';
        html += '<div class="row g-2">';
        
        for (let i = 0; i <= maxLevel; i++) {
            const isActive = i === item.level;
            html += `
                <div class="col-2">
                    <button class="level-btn w-100 ${isActive ? 'active' : ''}" onclick="selectLevel(this, ${i})">${i}</button>
                </div>
            `;
        }
        
        html += '</div></div>';
    }
    
    document.getElementById('variant-content').innerHTML = html;
    
    document.getElementById('add-to-cart-btn').onclick = function() {
        // Update the existing cart item
        const editItem = cart.find(i => i.uniqueId === uniqueId);
        if (editItem) {
            // Remove old item
            removeFromCart(uniqueId);
            // Add with new settings
            addToCart(currentProduct.id, currentProduct.name, selectedVariant.id, selectedVariant.name, selectedVariant.price, selectedLevel);
        }
        window.editingCartItem = null;
        variantModal.hide();
    };
    
    variantModal.show();
}

function addToCart(productId, productName, variantId, variantName, price, level = 0) {
    const uniqueId = `${productId}-${variantId}-${level}`;
    const existingItem = cart.find(item => item.uniqueId === uniqueId);
    
    if (existingItem) {
        existingItem.qty++;
    } else {
        cart.push({
            uniqueId: uniqueId,
            id: productId,
            name: productName,
            variant_id: variantId,
            variant_name: variantName,
            level: level,
            price: parseFloat(price),
            qty: 1
        });
    }
    renderCart();
}

function removeFromCart(uniqueId) {
    cart = cart.filter(item => item.uniqueId !== uniqueId);
    renderCart();
}

function clearCart() {
    if(cart.length > 0) {
        clearCartModal.show();
    }
}

function confirmClearCart() {
    cart = [];
    localStorage.removeItem('pos_cart');
    renderCart();
    clearCartModal.hide();
}

function setQty(uniqueId, newQty) {
    const item = cart.find(item => item.uniqueId === uniqueId);
    if (item) {
        const qty = parseInt(newQty);
        if (qty > 0) {
            item.qty = qty;
            renderCart();
        } else if (qty === 0) {
            removeFromCart(uniqueId);
        }
    }
}

function updateQty(uniqueId, change) {
    const item = cart.find(item => item.uniqueId === uniqueId);
    if (item) {
        item.qty += change;
        if (item.qty <= 0) removeFromCart(uniqueId);
        else renderCart();
    }
}

function renderCart() {
    const container = document.getElementById('cart-items');
    const totalEl = document.getElementById('total-amount');
    const subtotalEl = document.getElementById('subtotal-amount');
    const btnCheckout = document.getElementById('btn-checkout');
    
    if (cart.length === 0) {
        container.innerHTML = `
            <div class="text-center text-muted mt-5 d-flex flex-column align-items-center">
                <div class="bg-light rounded-circle p-4 mb-3" style="width: 80px; height: 80px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-shopping-cart fa-2x opacity-25" style="color: #9ca3af;"></i>
                </div>
                <p class="mb-1 fw-semibold" style="color: #6b7280;">Keranjang Kosong</p>
                <small style="color: #9ca3af;">Pilih menu untuk mulai</small>
            </div>
        `;
        totalEl.innerText = 'Rp 0';
        subtotalEl.innerText = 'Rp 0';
        btnCheckout.disabled = true;
        return;
    }

    let html = '';
    let total = 0;

    cart.forEach(item => {
        const subtotal = item.price * item.qty;
        total += subtotal;
        
        let badges = '';
        if (item.variant_name !== 'Standard') {
            badges += `<span class="badge-variant me-1">${item.variant_name}</span>`;
        }
        if (item.level > 0) {
            badges += `<span class="badge-level">Level ${item.level}</span>`;
        }
        
        html += `
            <div class="cart-item">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="flex-grow-1">
                        <div class="fw-bold mb-1" style="color: #1f2937; font-size: 14px;">${item.name}</div>
                        <div class="mb-1">${badges}</div>
                        <small style="color: #6b7280;">Rp ${item.price.toLocaleString('id-ID')}</small>
                    </div>
                    <div class="d-flex gap-2">
                        <button onclick="editCartItem('${item.uniqueId}')" class="btn btn-sm p-1" style="color: #3b82f6; background: none; border: none;" title="Edit">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button onclick="removeFromCart('${item.uniqueId}')" class="btn btn-sm p-1" style="color: #ef4444; background: none; border: none;" title="Hapus">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <div class="qty-control">
                        <button class="qty-btn" onclick="updateQty('${item.uniqueId}', -1)">
                            <i class="fas fa-minus fa-xs"></i>
                        </button>
                        <input type="number" 
                               value="${item.qty}" 
                               min="1" 
                               class="qty-input fw-bold text-center border-0" 
                               style="width: 50px; color: #1f2937; background: transparent;"
                               onchange="setQty('${item.uniqueId}', this.value)"
                               onclick="this.select()">
                        <button class="qty-btn" onclick="updateQty('${item.uniqueId}', 1)">
                            <i class="fas fa-plus fa-xs"></i>
                        </button>
                    </div>
                    <div class="fw-bold" style="color: #1f2937; font-size: 15px;">Rp ${subtotal.toLocaleString('id-ID')}</div>
                </div>
            </div>
        `;
    });

    container.innerHTML = html;
    const formattedTotal = 'Rp ' + total.toLocaleString('id-ID');
    totalEl.innerText = formattedTotal;
    subtotalEl.innerText = formattedTotal;
    
    // Update cart summary
    const totalProducts = cart.length;
    const totalQty = cart.reduce((sum, item) => sum + item.qty, 0);
    document.getElementById('cart-summary').innerText = `${totalProducts} Produk, ${totalQty} Item`;
    
    btnCheckout.disabled = false;
    
    // Save cart to localStorage
    localStorage.setItem('pos_cart', JSON.stringify(cart));
}

let currentPaymentMethod = 'cash';
let currentTotal = 0;

function selectPaymentMethod(method) {
    currentPaymentMethod = method;
    document.querySelectorAll('.payment-method').forEach(btn => btn.classList.remove('active'));
    document.querySelector(`[data-method="${method}"]`).classList.add('active');
    
    // Show/hide cash payment section
    const cashSection = document.getElementById('cash-payment-section');
    if (method === 'cash') {
        cashSection.style.display = 'block';
    } else {
        cashSection.style.display = 'none';
    }
}

function setPaymentAmount(type) {
    const input = document.getElementById('payment-amount');
    if (type === 'exact') {
        input.value = currentTotal.toLocaleString('id-ID');
    }
    calculateChange();
}

function addPaymentAmount(amount) {
    const input = document.getElementById('payment-amount');
    const currentValue = parseInt(input.value.replace(/\./g, '') || 0);
    input.value = (currentValue + amount).toLocaleString('id-ID');
    calculateChange();
}

function calculateChange() {
    const input = document.getElementById('payment-amount');
    const paymentValue = parseInt(input.value.replace(/\./g, '') || 0);
    
    // Format input with thousands separator
    if (input.value) {
        const numericValue = input.value.replace(/\./g, '');
        if (numericValue && !isNaN(numericValue)) {
            input.value = parseInt(numericValue).toLocaleString('id-ID');
        }
    }
    
    const change = paymentValue - currentTotal;
    const changeDisplay = document.getElementById('change-display');
    const changeAmount = document.getElementById('change-amount');
    
    if (change >= 0 && paymentValue > 0) {
        changeDisplay.classList.remove('d-none');
        changeAmount.textContent = 'Rp ' + change.toLocaleString('id-ID');
        
        if (change === 0) {
            changeDisplay.style.background = '#f0fdf4';
            changeDisplay.style.borderColor = '#10b981';
        } else {
            changeDisplay.style.background = '#eff6ff';
            changeDisplay.style.borderColor = '#3b82f6';
        }
    } else {
        changeDisplay.classList.add('d-none');
    }
}

function showCheckoutModal() {
    if (cart.length === 0) return;
    currentTotal = cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
    document.getElementById('modal-total-amount').innerText = 'Rp ' + currentTotal.toLocaleString('id-ID');
    
    // Reset payment fields
    document.getElementById('payment-amount').value = '';
    document.getElementById('customer-name').value = '';
    document.getElementById('change-display').classList.add('d-none');
    selectPaymentMethod('cash');
    
    checkoutModal.show();
}

function processCheckout() {
    const total = cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
    
    // Capture customer name FIRST before any modal operations
    const customerName = document.getElementById('customer-name').value.trim() || 'Guest';
    
    // Validate payment amount for cash method
    if (currentPaymentMethod === 'cash') {
        const paymentInput = document.getElementById('payment-amount');
        const paymentAmount = parseInt(paymentInput.value.replace(/\./g, '') || 0);
        
        if (paymentAmount < total) {
            checkoutModal.hide();
            setTimeout(() => {
                warningModal.show();
            }, 300);
            return;
        }
    }
    
    const data = {
        items: cart,
        total: total,
        customer_name: customerName
    };
    
    console.log('Sending checkout data:', data); // Debug log

    const confirmBtn = document.querySelector('#checkoutModal .btn-success');
    const originalText = confirmBtn.innerHTML;
    confirmBtn.disabled = true;
    confirmBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Memproses...';

    fetch('<?= View::url('/pos') ?>', { 
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            checkoutModal.hide();
            
            // Show success modal with animation
            setTimeout(() => {
                successModal.show();
                
                // Auto close after 2 seconds
                setTimeout(() => {
                    successModal.hide();
                }, 2000);
            }, 300);
            
            cart = [];
            localStorage.removeItem('pos_cart');
            renderCart();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Transaksi gagal');
    })
    .finally(() => {
        confirmBtn.disabled = false;
        confirmBtn.innerHTML = originalText;
    });
}
</script>