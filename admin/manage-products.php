<?php
require_once '../config/database.php';
require_once '../classes/Product.php';
require_once '../includes/auth.php';

requireAdmin();

$database = new Database();
$db = $database->getConnection();
$product = new Product($db);

$products = $product->getAllProducts();
$categories = $product->getCategories();

$success = '';
$error = '';

// Handle product creation/update
if ($_POST) {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = floatval($_POST['price']);
    $sale_price = !empty($_POST['sale_price']) ? floatval($_POST['sale_price']) : null;
    $category_id = intval($_POST['category_id']);
    $stock_quantity = intval($_POST['stock_quantity']);
    $image_url = trim($_POST['image_url']);
    
    if (isset($_POST['product_id']) && !empty($_POST['product_id'])) {
        // Update existing product
        $product_id = intval($_POST['product_id']);
        if ($product->updateProduct($product_id, $name, $description, $price, $image_url, $category_id, $stock_quantity)) {
            // Update sale price separately
            $query = "UPDATE products SET sale_price = ? WHERE id = ?";
            $stmt = $db->prepare($query);
            $stmt->bindParam(1, $sale_price);
            $stmt->bindParam(2, $product_id);
            $stmt->execute();
            
            $success = 'Product updated successfully!';
        } else {
            $error = 'Failed to update product';
        }
    } else {
        // Create new product
        if ($product->createProduct($name, $description, $price, $image_url, $category_id, $stock_quantity)) {
            $success = 'Product created successfully!';
        } else {
            $error = 'Failed to create product';
        }
    }
    
    // Refresh products list
    $products = $product->getAllProducts();
}

// Handle product deletion
if (isset($_GET['delete'])) {
    $product_id = intval($_GET['delete']);
    if ($product->deleteProduct($product_id)) {
        $success = 'Product deleted successfully!';
    } else {
        $error = 'Failed to delete product';
    }
    $products = $product->getAllProducts();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products - FIT Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#3B82F6',
                        secondary: '#8B5CF6'
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-100">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-2">
                    <i class="fas fa-dumbbell text-primary text-2xl"></i>
                    <span class="text-2xl font-bold text-gray-800">FIT Admin</span>
                </div>
                <div class="flex items-center space-x-6">
                    <a href="../dashboard.php" class="text-gray-600 hover:text-primary transition">
                        <i class="fas fa-home mr-1"></i>Back to Site
                    </a>
                    <a href="../logout.php" class="text-red-600 hover:text-red-800 transition">
                        <i class="fas fa-sign-out-alt mr-1"></i>Logout
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 py-8">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800">Manage Products</h1>
            <button onclick="openProductModal()" class="bg-primary text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                <i class="fas fa-plus mr-2"></i>Add Product
            </button>
        </div>

        <?php if ($success): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                <i class="fas fa-check-circle mr-2"></i><?php echo $success; ?>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                <i class="fas fa-exclamation-circle mr-2"></i><?php echo $error; ?>
            </div>
        <?php endif; ?>

        <!-- Products Table -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stock</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php foreach ($products as $prod): ?>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <img src="<?php echo $prod['image_url'] ?: 'https://via.placeholder.com/60x60?text=No+Image'; ?>" 
                                         alt="<?php echo htmlspecialchars($prod['name']); ?>" 
                                         class="w-12 h-12 object-cover rounded-lg mr-4">
                                    <div>
                                        <div class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($prod['name']); ?></div>
                                        <div class="text-sm text-gray-500"><?php echo htmlspecialchars(substr($prod['description'], 0, 50)) . '...'; ?></div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                <?php echo htmlspecialchars($prod['category_name']); ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                <?php if ($prod['sale_price']): ?>
                                    <span class="text-green-600 font-semibold">$<?php echo number_format($prod['sale_price'], 2); ?></span>
                                    <span class="text-gray-500 line-through ml-2">$<?php echo number_format($prod['price'], 2); ?></span>
                                <?php else: ?>
                                    $<?php echo number_format($prod['price'], 2); ?>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?php echo $prod['stock_quantity'] > 10 ? 'bg-green-100 text-green-800' : ($prod['stock_quantity'] > 0 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800'); ?>">
                                    <?php echo $prod['stock_quantity']; ?> in stock
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <button onclick="editProduct(<?php echo htmlspecialchars(json_encode($prod)); ?>)" 
                                        class="text-primary hover:text-blue-700 mr-3">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <a href="?delete=<?php echo $prod['id']; ?>" 
                                   onclick="return confirm('Are you sure you want to delete this product?')"
                                   class="text-red-600 hover:text-red-800">
                                    <i class="fas fa-trash"></i> Delete
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Product Modal -->
    <div id="productModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-lg max-w-2xl w-full max-h-[90vh] overflow-y-auto">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 id="modalTitle" class="text-2xl font-bold text-gray-800">Add Product</h2>
                    <button onclick="closeModal()" class="text-gray-500 hover:text-gray-700">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>

                <form id="productForm" method="POST" class="space-y-6">
                    <input type="hidden" id="product_id" name="product_id">
                    
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Product Name *</label>
                            <input type="text" id="name" name="name" required 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-primary">
                        </div>
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Category *</label>
                            <select id="category_id" name="category_id" required 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-primary">
                                <option value="">Select Category</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Description *</label>
                        <textarea id="description" name="description" required rows="4"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-primary"></textarea>
                    </div>

                    <div class="grid md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Regular Price *</label>
                            <input type="number" id="price" name="price" step="0.01" required 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-primary">
                        </div>
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Sale Price</label>
                            <input type="number" id="sale_price" name="sale_price" step="0.01" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-primary">
                        </div>
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Stock Quantity *</label>
                            <input type="number" id="stock_quantity" name="stock_quantity" required 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-primary">
                        </div>
                    </div>

                    <!-- Image Upload Section -->
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Product Image</label>
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center">
                            <div id="imagePreview" class="mb-4 hidden">
                                <img id="assets/images/products/premium-whey-protein.jpg"   class="max-w-xs mx-auto rounded-lg">
                            </div>
                            
                            <div id="uploadArea">
                                <i class="fas fa-cloud-upload-alt text-gray-400 text-4xl mb-4"></i>
                                <p class="text-gray-600 mb-4">Click to upload or drag and drop</p>
                                <p class="text-sm text-gray-500">PNG, JPG, GIF up to 5MB</p>
                            </div>
                            
                            <input type="file" id="imageFile" accept="image/*" class="hidden">
                            <input type="hidden" id="image_url" name="image_url">
                            
                            <button type="button" onclick="document.getElementById('imageFile').click()" 
                                    class="mt-4 bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition">
                                Choose File
                            </button>
                        </div>
                    </div>

                    <div class="flex justify-end space-x-4">
                        <button type="button" onclick="closeModal()" 
                                class="bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600 transition">
                            Cancel
                        </button>
                        <button type="submit" 
                                class="bg-primary text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                            <i class="fas fa-save mr-2"></i>Save Product
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openProductModal() {
            document.getElementById('modalTitle').textContent = 'Add Product';
            document.getElementById('productForm').reset();
            document.getElementById('product_id').value = '';
            document.getElementById('imagePreview').classList.add('hidden');
            document.getElementById('productModal').classList.remove('hidden');
        }

        function editProduct(product) {
            document.getElementById('modalTitle').textContent = 'Edit Product';
            document.getElementById('product_id').value = product.id;
            document.getElementById('name').value = product.name;
            document.getElementById('description').value = product.description;
            document.getElementById('price').value = product.price;
            document.getElementById('sale_price').value = product.sale_price || '';
            document.getElementById('category_id').value = product.category_id;
            document.getElementById('stock_quantity').value = product.stock_quantity;
            document.getElementById('image_url').value = product.image_url || '';
            
            if (product.image_url) {
                document.getElementById('previewImg').src = product.image_url;
                document.getElementById('imagePreview').classList.remove('hidden');
            }
            
            document.getElementById('productModal').classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('productModal').classList.add('hidden');
        }

        // Image upload handling
        document.getElementById('imageFile').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const formData = new FormData();
                formData.append('image', file);
                
                // Show loading
                document.getElementById('uploadArea').innerHTML = '<i class="fas fa-spinner fa-spin text-primary text-4xl"></i><p class="text-primary mt-2">Uploading...</p>';
                
                fetch('upload-image.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('image_url').value = data.image_url;
                        document.getElementById('previewImg').src = data.image_url;
                        document.getElementById('imagePreview').classList.remove('hidden');
                        document.getElementById('uploadArea').innerHTML = '<i class="fas fa-check text-green-500 text-4xl mb-4"></i><p class="text-green-600">Image uploaded successfully!</p>';
                    } else {
                        alert('Upload failed: ' + data.message);
                        document.getElementById('uploadArea').innerHTML = '<i class="fas fa-cloud-upload-alt text-gray-400 text-4xl mb-4"></i><p class="text-gray-600 mb-4">Click to upload or drag and drop</p><p class="text-sm text-gray-500">PNG, JPG, GIF up to 5MB</p>';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Upload failed');
                    document.getElementById('uploadArea').innerHTML = '<i class="fas fa-cloud-upload-alt text-gray-400 text-4xl mb-4"></i><p class="text-gray-600 mb-4">Click to upload or drag and drop</p><p class="text-sm text-gray-500">PNG, JPG, GIF up to 5MB</p>';
                });
            }
        });

        // Close modal when clicking outside
        document.getElementById('productModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });
    </script>
</body>
</html>
