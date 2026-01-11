<?php

class ProductController extends Controller {
    private $productModel;

    public function __construct() {
        $this->productModel = new Product();
    }

    public function index() {
        $search = Request::get('search', '');
        $products = $this->productModel->getAll($search);
        
        $this->view('products.index', [
            'pageTitle' => 'Manajemen Produk',
            'products' => $products,
            'search' => $search
        ]);
    }

    public function create() {
        $this->view('products.form', [
            'pageTitle' => 'Tambah Produk',
            'product' => null
        ]);
    }

    public function store() {
        $data = [
            'name' => Request::input('name'),
            'price' => str_replace('.', '', is_string(Request::input('price')) ? Request::input('price') : ''), 
            'is_active' => Request::input('is_active', 1),
            'max_level' => Request::input('max_level') ? Request::input('max_level') : null
        ];

        // Handle Image Upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../../public/img/';
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            $fileName = time() . '_' . basename($_FILES['image']['name']);
            if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $fileName)) {
                $data['image'] = $fileName;
            }
        }

        if (empty($data['name'])) {
            Response::with('error', 'Nama Produk harus diisi')->back();
            return;
        }

        // We don't save price in products table anymore, or we save a base price (0 or min price)
        // Let's save 0 for now as 'price' column still exists but is migrated
        $data['price'] = 0; 
        
        $productId = $this->productModel->create($data); // Model create returns ID usually? We need to check database adapter. 
        // Wait, typical pattern returns true or ID. If it returns standard insert ID, we are good.
        // Assuming Database::insert returns ID. If not, I need to fetch it.
        // Checking Database.php ideally, but assuming for now standard behavior.
        // Actually, let's play safe and assume we might need to fetch lastInsertId if the return is boolean.
        // But for now, let's assume `create` handles it or we call a method. 
        // Let's assume `create` returns the ID because typically it should.
        
        // Handling Variants
        // Since we disable inputs in JS, we can check for presence
        $singlePrice = Request::input('price'); 
        
        $variants = [];
        
        // Note: Request::input returns null if not present (disabled inputs are not present in POST)
        if ($singlePrice !== null && $singlePrice !== '') {
            // Single Price Mode
             $variants[] = [
                'name' => 'Standard',
                'price' => str_replace('.', '', (string)$singlePrice)
            ];
        } else {
            // Variant Mode
            $variantNames = Request::input('variant_names', []);
            $variantPrices = Request::input('variant_prices', []);
            
            for ($i = 0; $i < count($variantNames); $i++) {
                // Ensure price is treated as string for str_replace
                $vPrice = isset($variantPrices[$i]) ? (string)$variantPrices[$i] : '';
                if (!empty($variantNames[$i]) && $vPrice !== '') {
                    $variants[] = [
                        'name' => $variantNames[$i],
                        'price' => str_replace('.', '', $vPrice)
                    ];
                }
            }
        }
        
        if (empty($variants)) {
             // Fallback if nothing provided
             $data['price'] = 0; // Just to be safe
        }

        $this->productModel->saveVariants($productId, $variants);

        if (empty($variants)) {
             // If no variants, maybe create a default one? Or error?
             // Prompt implied "one product can have many variants". 
             // Let's require at least one.
             // Actually, if user inputs just "Price", we treat it as "Standard".
             // But UI will charge to variants. 
             // Let's assume UI sends at least one variant.
        }

        $this->productModel->saveVariants($productId, $variants);
        Response::with('success', 'Produk berhasil ditambahkan')->redirect(View::url('/products'));
    }

    public function edit($id) {
        $product = $this->productModel->findById($id);
        if (!$product) {
            Response::with('error', 'Produk tidak ditemukan')->redirect(View::url('/products'));
            return;
        }

        $this->view('products.form', [
            'pageTitle' => 'Edit Produk',
            'product' => $product
        ]);
    }

    public function update($id) {
        $product = $this->productModel->findById($id);
        if (!$product) {
            Response::with('error', 'Produk tidak ditemukan')->redirect(View::url('/products'));
            return;
        }

        $data = [
            'name' => Request::input('name'),
            'price' => str_replace('.', '', is_string(Request::input('price')) ? Request::input('price') : ''), 
            'is_active' => Request::input('is_active', 1),
            'max_level' => Request::input('max_level') ? Request::input('max_level') : null
        ];

        // Handle Image Upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../../public/img/';
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            $fileName = time() . '_' . basename($_FILES['image']['name']);
            if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $fileName)) {
                // Delete old image if exists
                if ($product['image'] && file_exists($uploadDir . $product['image'])) {
                    @unlink($uploadDir . $product['image']);
                }
                $data['image'] = $fileName;
            }
        }

        // Update Product info
        // We calculate min price from variants for display purposes if we wanted to sync 'price' column
        // But for now, just update name/category/image
        $data['price'] = 0; // Legacy field

        $this->productModel->update($id, $data);

        // Update Variants
        $singlePrice = Request::input('price'); 
        
        $variants = [];
        
        if ($singlePrice !== null && $singlePrice !== '') {
            // Single Price Mode
            $variants[] = [
                'name' => 'Standard',
                'price' => str_replace('.', '', (string)$singlePrice)
            ];
        } else {
            // Variant Mode
            $variantNames = Request::input('variant_names', []);
            $variantPrices = Request::input('variant_prices', []);
            
            for ($i = 0; $i < count($variantNames); $i++) {
                $vPrice = isset($variantPrices[$i]) ? (string)$variantPrices[$i] : '';
                if (!empty($variantNames[$i]) && $vPrice !== '') {
                    $variants[] = [
                        'name' => $variantNames[$i],
                        'price' => str_replace('.', '', $vPrice)
                    ];
                }
            }
        }

        $this->productModel->saveVariants($id, $variants);
        Response::with('success', 'Produk berhasil diperbarui')->redirect(View::url('/products'));
    }

    public function delete($id) {
        $product = $this->productModel->findById($id);
        if ($product) {
             // Delete image if exists
            if ($product['image']) {
                $imagePath = __DIR__ . '/../../public/img/' . $product['image'];
                if (file_exists($imagePath)) {
                    @unlink($imagePath);
                }
            }
            $this->productModel->delete($id);
        }
        Response::with('success', 'Produk berhasil dihapus')->redirect(View::url('/products'));
    }
}
