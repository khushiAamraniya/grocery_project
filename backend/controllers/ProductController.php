<?php
/**
 * Product Controller
 * Grocery Store Management System
 */

namespace Controllers;

use Config\Database;
use Models\Product;
use Helpers\Response;
use Helpers\Validator;
use Helpers\Upload;

class ProductController {
    private Product $productModel;

    public function __construct() {
        $db = (new Database())->getConnection();
        $this->productModel = new Product($db);
    }

    public function index(): void {
        $filters = [
            'search' => isset($_GET['search']) ? Validator::sanitize($_GET['search']) : '',
            'category_id' => isset($_GET['category_id']) ? (int)$_GET['category_id'] : 0,
            'status' => isset($_GET['status']) ? Validator::sanitize($_GET['status']) : ''
        ];
        $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
        $limit = isset($_GET['limit']) ? max(1, min(100, (int)$_GET['limit'])) : 10;
        $offset = ($page - 1) * $limit;

        $products = $this->productModel->getAll($filters, $limit, $offset);
        $total = $this->productModel->countAll($filters);

        Response::success("Products retrieved successfully", [
            'products' => $products,
            'pagination' => [
                'total' => $total,
                'page' => $page,
                'limit' => $limit,
                'pages' => ceil($total / $limit)
            ]
        ]);
    }

    public function show(int $id): void {
        $product = $this->productModel->getById($id);
        if (!$product) {
            Response::error("Product not found", null, 404);
        }
        Response::success("Product details retrieved", ['product' => $product]);
    }

    public function store(): void {
        $input = $_POST;
        if (empty($input)) {
            $input = Validator::getJsonInput();
        }

        $errors = Validator::validateRequired($input, ['sku', 'name', 'category_id', 'price']);

        if (!empty($errors)) {
            Response::error("Validation failed", $errors, 422);
        }

        $imageName = 'default_product.png';
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadResult = Upload::uploadProductImage($_FILES['image'], __DIR__ . '/../uploads/products');
            if (!$uploadResult['success']) {
                Response::error($uploadResult['message'], null, 400);
            }
            $imageName = $uploadResult['fileName'];
        }

        $id = $this->productModel->create([
            'sku' => Validator::sanitize($input['sku']),
            'barcode' => isset($input['barcode']) ? Validator::sanitize($input['barcode']) : null,
            'name' => Validator::sanitize($input['name']),
            'description' => isset($input['description']) ? Validator::sanitize($input['description']) : null,
            'category_id' => (int)$input['category_id'],
            'supplier_id' => !empty($input['supplier_id']) ? (int)$input['supplier_id'] : null,
            'price' => (float)$input['price'],
            'original_price' => !empty($input['original_price']) ? (float)$input['original_price'] : null,
            'discount' => isset($input['discount']) ? (float)$input['discount'] : 0.00,
            'quantity' => isset($input['quantity']) ? (int)$input['quantity'] : 0,
            'min_threshold' => isset($input['min_threshold']) ? (int)$input['min_threshold'] : 10,
            'unit' => isset($input['unit']) ? Validator::sanitize($input['unit']) : '1 item',
            'image' => $imageName,
            'rating' => isset($input['rating']) ? (float)$input['rating'] : 5.00,
            'status' => isset($input['status']) ? Validator::sanitize($input['status']) : 'In Stock',
            'badge' => isset($input['badge']) ? Validator::sanitize($input['badge']) : 'ORGANIC',
            'icon' => isset($input['icon']) ? Validator::sanitize($input['icon']) : '🛍️',
            'expiry_date' => !empty($input['expiry_date']) ? Validator::sanitize($input['expiry_date']) : null,
            'is_organic' => isset($input['is_organic']) ? (int)$input['is_organic'] : 1
        ]);

        Response::success("Product created successfully", ['id' => $id], 201);
    }

    public function update(int $id): void {
        $existing = $this->productModel->getById($id);
        if (!$existing) {
            Response::error("Product not found", null, 404);
        }

        $input = $_POST;
        if (empty($input)) {
            $input = Validator::getJsonInput();
        }

        $errors = Validator::validateRequired($input, ['sku', 'name', 'category_id', 'price']);

        if (!empty($errors)) {
            Response::error("Validation failed", $errors, 422);
        }

        $imageName = $existing['image'];
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadResult = Upload::uploadProductImage($_FILES['image'], __DIR__ . '/../uploads/products');
            if (!$uploadResult['success']) {
                Response::error($uploadResult['message'], null, 400);
            }
            $imageName = $uploadResult['fileName'];
        }

        $updated = $this->productModel->update($id, [
            'sku' => Validator::sanitize($input['sku']),
            'barcode' => isset($input['barcode']) ? Validator::sanitize($input['barcode']) : null,
            'name' => Validator::sanitize($input['name']),
            'description' => isset($input['description']) ? Validator::sanitize($input['description']) : null,
            'category_id' => (int)$input['category_id'],
            'supplier_id' => !empty($input['supplier_id']) ? (int)$input['supplier_id'] : null,
            'price' => (float)$input['price'],
            'original_price' => !empty($input['original_price']) ? (float)$input['original_price'] : null,
            'discount' => isset($input['discount']) ? (float)$input['discount'] : 0.00,
            'quantity' => isset($input['quantity']) ? (int)$input['quantity'] : 0,
            'min_threshold' => isset($input['min_threshold']) ? (int)$input['min_threshold'] : 10,
            'unit' => isset($input['unit']) ? Validator::sanitize($input['unit']) : '1 item',
            'image' => $imageName,
            'rating' => isset($input['rating']) ? (float)$input['rating'] : 5.00,
            'status' => isset($input['status']) ? Validator::sanitize($input['status']) : 'In Stock',
            'badge' => isset($input['badge']) ? Validator::sanitize($input['badge']) : 'ORGANIC',
            'icon' => isset($input['icon']) ? Validator::sanitize($input['icon']) : '🛍️',
            'expiry_date' => !empty($input['expiry_date']) ? Validator::sanitize($input['expiry_date']) : null,
            'is_organic' => isset($input['is_organic']) ? (int)$input['is_organic'] : 1
        ]);

        if ($updated) {
            Response::success("Product updated successfully");
        } else {
            Response::error("Failed to update product", null, 500);
        }
    }

    public function destroy(int $id): void {
        $existing = $this->productModel->getById($id);
        if (!$existing) {
            Response::error("Product not found", null, 404);
        }

        if ($this->productModel->delete($id)) {
            Response::success("Product deleted successfully");
        } else {
            Response::error("Failed to delete product", null, 500);
        }
    }
}
